<?php
require_once __DIR__ . '/auth.php';
requireAnalyticsApi();
// 認証済みの画面へ計測値を返す。cached=1 は外部通信なし、page=N は1件だけ更新。
ob_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

/* ===================== 設定 ===================== */
$TARGETS = [
    ['url' => 'https://d-neko.com/',                   'label' => 'トップページ'],
    ['url' => 'https://d-neko.com/entry_list.php?type=works', 'label' => '制作実績'],
    ['url' => 'https://d-neko.com/service_blog.php', 'label' => 'ホームページ制作'],
    ['url' => 'https://d-neko.com/flyer-design.php',   'label' => '印刷デザイン・料金'],
];
$STRATEGY    = 'mobile';   // 'mobile' または 'desktop'（Googleの評価はモバイル基準）
$PSI_API_KEY = getenv('PAGESPEED_API_KEY') ?: '';
$CACHE_FILE = __DIR__ . '/data/ga4/cwv_cache.json';
$baseline = json_decode(file_get_contents(__DIR__ . '/data/ga4/lighthouse.json'), true) ?: [];
$cachedOnly = isset($_GET['cached']);
$force = isset($_GET['refresh']);
$page = isset($_GET['page']) ? (int)$_GET['page'] : null;
$cache = is_file($CACHE_FILE) ? json_decode(file_get_contents($CACHE_FILE), true) : [];
if (!is_array($cache)) $cache = [];
$now = time();
$results = [];
$quotaUntil = (int)($cache['quota_until'] ?? 0);

foreach ($TARGETS as $i => $t) {
    $key = $STRATEGY . ' ' . $t['url'];
    $entry = $cache[$key] ?? [];
    $last = $entry['result'] ?? [];
    $measured = cwv_valid($last) ? (int)($entry['fetched_at'] ?? 0) : 0;
    $retry = (int)($entry['retry_at'] ?? 0);
    $backup = $baseline[$key] ?? [];
    $backupTime = cwv_valid($backup) ? (int)$backup['measured_at'] : 0;
    $due = max($measured, $backupTime) < $now - 86400 && $retry <= $now;
    if (!$cachedOnly && ($page === null || $page === $i) && ($due || $force) && $quotaUntil <= $now) {
        $r = cwv_fetch_psi($t['url'], $t['label'], $STRATEGY, $PSI_API_KEY);
        if (cwv_valid($r)) {
            $last = $r;
            $measured = time();
            $entry = ['result' => $r, 'fetched_at' => $measured];
        } else {
            // 計測エラーで最後の正常値を上書きしない。上限到達時は全URLの連続呼び出しを止める。
            if (!empty($r['quota'])) {
                $cache['quota_until'] = $quotaUntil = time() + 3600;
            } else {
                $entry['retry_at'] = time() + 900;
            }
        }
        $cache[$key] = $entry;
        file_put_contents($CACHE_FILE, json_encode($cache, JSON_UNESCAPED_UNICODE), LOCK_EX);
        $due = false;
    }
    $source = 'PageSpeed Insights';
    if ($backupTime > $measured) {
        $last = $backup;
        $measured = $backup['measured_at'];
        $source = 'Lighthouse';
    }
    $meta = $t + [
        'pending' => $due && $quotaUntil <= $now,
        'retry_at' => $entry['retry_at'] ?? null,
        'measured_at' => $measured,
        'source' => $source,
    ];
    $results[] = $meta + ($measured ? $last : ['error' => '有効な計測結果がありません。']);
}

echo json_encode([
    'strategy' => $STRATEGY,
    'quota_until' => $quotaUntil > $now ? $quotaUntil : null,
    'results' => $results,
], JSON_UNESCAPED_UNICODE);
exit;

function cwv_valid($row) {
    if (!is_array($row) || isset($row['error'])) return false;
    foreach (['score', 'lcp', 'cls', 'tbt'] as $metric) {
        if (!is_numeric($row[$metric] ?? null) || $row[$metric] < 0) return false;
    }
    return $row['score'] <= 100 && $row['lcp'] > 0;
}

/* ==================================================================
 * PageSpeed Insights API 呼び出し
 * ================================================================== */
function cwv_fetch_psi($url, $label, $strategy, $api_key)
{
    $endpoint = 'https://www.googleapis.com/pagespeedonline/v5/runPagespeed'
        . '?url=' . urlencode($url)
        . '&strategy=' . urlencode($strategy)
        . '&category=performance'
        . '&locale=ja';
    if ($api_key !== '') {
        $endpoint .= '&key=' . urlencode($api_key);
    }

    $base = ['url' => $url, 'label' => $label, 'strategy' => $strategy];

    $ch = curl_init($endpoint);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 90,
        CURLOPT_CONNECTTIMEOUT => 10,
    ]);
    $res  = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($status === 429) return ['quota' => true];
    if ($res === false) {
        $err = curl_error($ch);
        curl_close($ch);
        return $base + ['error' => '通信エラー: ' . $err];
    }
    curl_close($ch);

    $j = json_decode($res, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($j)) {
        return $base + ['error' => 'JSON解析失敗'];
    }
    if (isset($j['error'])) {
        return ['quota' => ($j['error']['status'] ?? '') === 'RESOURCE_EXHAUSTED'
            || stripos($j['error']['message'] ?? '', 'quota') !== false];
    }

    $lh     = $j['lighthouseResult'] ?? [];
    $audits = $lh['audits'] ?? [];
    $score = $lh['categories']['performance']['score'] ?? null;
    if (!is_numeric($score) || !empty($lh['runtimeError'])) return [];
    $result = $base + ['score' => (int)round($score * 100)];
    foreach (['lcp'=>'largest-contentful-paint', 'cls'=>'cumulative-layout-shift',
              'tbt'=>'total-blocking-time', 'fcp'=>'first-contentful-paint'] as $field => $audit) {
        $value = $audits[$audit]['numericValue'] ?? null;
        if (!is_numeric($value)) return [];
        $result[$field] = round($value, 3);
    }

    // CrUX フィールドデータ（実ユーザー計測）があれば付与。少トラフィックのサイトでは通常 null
    if (!empty($j['loadingExperience']['metrics'])) {
        $m = $j['loadingExperience']['metrics'];
        $result['field'] = [
            'lcp_category' => $m['LARGEST_CONTENTFUL_PAINT_MS']['category'] ?? null,
            'inp_category' => $m['INTERACTION_TO_NEXT_PAINT']['category'] ?? null,
            'cls_category' => $m['CUMULATIVE_LAYOUT_SHIFT_SCORE']['category'] ?? null,
        ];
    }

    return $result;
}
