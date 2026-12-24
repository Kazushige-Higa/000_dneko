<?php
require_once __DIR__ . '/auth.php';
requireAnalyticsApi();
ob_start(); // 意図しない出力をバッファして headers already sent を防ぐ
/**
 * GA4 ダッシュボード用 データ取得 API (ga4_api.php)
 *
 * Google Analytics 4 Data API (REST) からレポートデータを取得して JSON で返します。
 * Composer / gRPC 不要。PHP の openssl + cURL のみで動作するため、
 * ロリポップ等の共有レンタルサーバーでも利用できます。
 *
 * 仕組み:
 *   1. サービスアカウントの秘密鍵(JSON)で JWT を作成し RS256 署名
 *   2. JWT を Google のトークンendpointに送り、アクセストークンを取得(キャッシュ)
 *   3. GA4 Data API (batchRunReports) を呼び出してレポートを取得
 *   4. 整形した結果を data/ga4/cache.json にキャッシュして JSON 返却
 *
 * 使い方:
 *   GET ga4_api.php            … キャッシュがあればキャッシュ、無ければAPI取得
 *   GET ga4_api.php?refresh=1  … キャッシュを無視して強制再取得
 *
 * 事前準備:
 *   - data/ga4/service_account.json にサービスアカウント鍵を配置
 *   - 下の $GA4_PROPERTY_ID を自分のプロパティIDに設定
 */

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

/* ===================== 設定 ===================== */
$GA4_PROPERTY_ID = '415494708';                                   // GA4 プロパティ ID
$GA4_KEY_FILE    = __DIR__ . '/data/ga4/service_account.json';    // サービスアカウント鍵
$GA4_CACHE_DIR   = __DIR__ . '/data/ga4';                         // キャッシュ保存先
$CACHE_TTL       = 3600;                                          // キャッシュ有効秒数(1時間)
$SC_SITE_URL     = 'https://d-neko.com/';                         // Search Console サイトURL

// コンバージョン(CV)として数えるイベント名。
// GA4管理画面のキーイベント設定に依存せず、ここで定義したイベントの
// 発生数をCV・CVRとして集計する（GA4側でもキーイベント登録を推奨）。
// CV = 実際の申込み導線（thanks.php到達時のフォーム送信＋LINE相談クリック）。
// ※ contact_page_view（ページ到達のみ）はCVから除外し、送信率を正しく反映する。
$KEY_EVENTS = ['form_submit', 'line_click'];
// form_submit は、GA4の自動計測（拡張計測）でも「閉じる」ボタン等から記録される。
// そのため、送信完了ページで発生したものだけを本物の問い合わせとして数える。
$FORM_COMPLETE_PATH = '/thanks.php';

// 目標キーワード（順位トラッキング対象）。target_keywords.php で編集する。
$TARGET_KEYWORDS = [];
$_target_file = __DIR__ . '/target_keywords.php';
if (file_exists($_target_file)) {
    $TARGET_KEYWORDS = array_values(array_filter((array)require $_target_file, 'strlen'));
}

// 順位取得API（将来の拡張ポイント）。
// Search Console は「自サイトが検索結果に表示された」キーワードしか順位を返さないため、
// 圏外キーワードの実順位は取得できない。ここに外部の順位取得API(SerpApi/DataForSEO等)を
// 設定すると、圏外キーワードも実順位を出せるようになる。空なら Search Console のみで動作する。
$RANK_API = [
    'provider' => '',   // 例: 'serpapi' / 'dataforseo'
    'api_key'  => '',
];

// レポートから除外するページパスの接頭辞（自社ツール・プロトタイプ・テスト階層）
$EXCLUDE_PATH_PREFIXES = ['/analytics', '/ga4_dashboard_prototype', '/000_dneko'];
/* ================================================ */

$cache_file = $GA4_CACHE_DIR . '/cache.json';
$token_file = $GA4_CACHE_DIR . '/token.json';

// data/ga4 ディレクトリが無ければ作成
if (!is_dir($GA4_CACHE_DIR)) {
    @mkdir($GA4_CACHE_DIR, 0755, true);
}

/* ---------- キャッシュ応答 ---------- */
$force = isset($_GET['refresh']) && $_GET['refresh'] == '1';
if (!$force && file_exists($cache_file) && filemtime($cache_file) >= max(filemtime(__FILE__), is_file($_target_file) ? filemtime($_target_file) : 0)
    && time() - filemtime($cache_file) < $CACHE_TTL) {
    echo file_get_contents($cache_file);
    exit;
}

/* ---------- メイン処理 ---------- */
try {
    $token    = ga4_get_access_token($GA4_KEY_FILE, $token_file);
    $sc_token = ga4_get_access_token(
        $GA4_KEY_FILE,
        $GA4_CACHE_DIR . '/sc_token.json',
        'https://www.googleapis.com/auth/webmasters.readonly'
    );
    $data = ga4_build_dashboard($GA4_PROPERTY_ID, $token, $KEY_EVENTS, $EXCLUDE_PATH_PREFIXES, $FORM_COMPLETE_PATH);

    // URL→タイトル対応表（Search Console 各種のページ名解決に使う）
    $title_map = $data['_title_map'] ?? [];

    // Search Console キーワード・ページ別・機会分析取得（失敗してもダッシュボードは返す）
    try {
        $data['sc_keywords'] = sc_get_keywords($SC_SITE_URL, $sc_token);
        $data['sc_pages']    = sc_get_pages($SC_SITE_URL, $sc_token);
        $data['sc_kw']       = sc_keyword_analysis($SC_SITE_URL, $sc_token, $title_map);
        // 目標キーワード照合用の検索クエリ索引（画面から追加したキーワードもこれで判定する）
        $data['sc_query_index'] = sc_query_index($SC_SITE_URL, $sc_token, $title_map);
    } catch (Exception $e) {
        $data['sc_keywords'] = $data['sc_keywords'] ?? [];
        $data['sc_pages']    = $data['sc_pages'] ?? [];
        $data['sc_kw']       = $data['sc_kw'] ?? null;
        $data['sc_query_index'] = $data['sc_query_index'] ?? null;
        $data['sc_error']    = $e->getMessage();
    }
    $data['sc_targets']  = $TARGET_KEYWORDS;
    $data['rank_api_on'] = ($RANK_API['provider'] ?? '') !== '' && ($RANK_API['api_key'] ?? '') !== '';

    // Search Console のURLに、GA4のページタイトルを付与（ぱっと見で識別しやすく）
    foreach ($data['sc_pages'] as &$sp) {
        $sp['title'] = sc_resolve_title($sp['path'] ?? '', $title_map);
    }
    unset($sp);
    unset($data['_title_map']);   // 内部用のため出力しない

    $data['generated_at'] = date('c');
    $json = json_encode($data, JSON_UNESCAPED_UNICODE);

    // キャッシュ書き込み(失敗してもレスポンスは返す)
    @file_put_contents($cache_file, $json, LOCK_EX);

    echo $json;
} catch (\Throwable $e) {
    ob_clean();
    http_response_code(500);
    // エラー時、古いキャッシュがあればそれを返す(フォールバック)
    if (!empty($cache_file) && file_exists($cache_file)) {
        $stale = json_decode(file_get_contents($cache_file), true);
        if (is_array($stale)) {
            $stale['stale'] = true;
            $stale['error'] = $e->getMessage();
            ob_end_clean();
            echo json_encode($stale, JSON_UNESCAPED_UNICODE);
            exit;
        }
    }
    ob_end_clean();
    echo json_encode([
        'error' => $e->getMessage(),
        'type'  => get_class($e),
        'file'  => basename($e->getFile()),
        'line'  => $e->getLine(),
    ], JSON_UNESCAPED_UNICODE);
}
exit;


/* ==================================================================
 * 認証: サービスアカウント鍵 → アクセストークン
 * ================================================================== */
function ga4_get_access_token($key_file, $token_file, $scope = 'https://www.googleapis.com/auth/analytics.readonly')
{
    // 有効なキャッシュ済みトークンがあれば使う
    if (file_exists($token_file)) {
        $t = json_decode(file_get_contents($token_file), true);
        if (is_array($t) && isset($t['access_token'], $t['expires_at']) && $t['expires_at'] > time() + 60) {
            return $t['access_token'];
        }
    }

    if (!file_exists($key_file)) {
        throw new Exception('サービスアカウント鍵が見つかりません: ' . $key_file);
    }
    $key = json_decode(file_get_contents($key_file), true);
    if (!is_array($key) || empty($key['client_email']) || empty($key['private_key'])) {
        throw new Exception('サービスアカウント鍵の形式が不正です');
    }

    $now = time();
    $header = ['alg' => 'RS256', 'typ' => 'JWT'];
    $claim  = [
        'iss'   => $key['client_email'],
        'scope' => $scope,
        'aud'   => 'https://oauth2.googleapis.com/token',
        'iat'   => $now,
        'exp'   => $now + 3600,
    ];

    $segments = [
        ga4_b64url(json_encode($header)),
        ga4_b64url(json_encode($claim)),
    ];
    $signing_input = implode('.', $segments);

    $signature = '';
    if (!openssl_sign($signing_input, $signature, $key['private_key'], OPENSSL_ALGO_SHA256)) {
        $ssl_err = openssl_error_string() ?: 'unknown';
        throw new Exception('JWTの署名に失敗しました(openssl): ' . $ssl_err);
    }
    $jwt = $signing_input . '.' . ga4_b64url($signature);

    // トークン交換
    $res = ga4_http_post(
        'https://oauth2.googleapis.com/token',
        http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion'  => $jwt,
        ]),
        ['Content-Type: application/x-www-form-urlencoded']
    );
    $tok = json_decode($res, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('トークンレスポンスのJSON解析失敗: ' . $res);
    }
    if (!is_array($tok) || empty($tok['access_token'])) {
        $detail = isset($tok['error_description']) ? $tok['error_description'] : $res;
        throw new Exception('アクセストークンの取得に失敗しました: ' . $detail);
    }

    // トークンをキャッシュ
    @file_put_contents($token_file, json_encode([
        'access_token' => $tok['access_token'],
        'expires_at'   => $now + (int)($tok['expires_in'] ?? 3600),
    ]), LOCK_EX);

    return $tok['access_token'];
}


/* ==================================================================
 * GA4 Data API を呼び出してダッシュボード用データを組み立てる
 * ================================================================== */
function ga4_build_dashboard($property_id, $token, $key_events = [], $exclude_prefixes = ['/analytics'], $form_complete_path = '/thanks.php')
{
    $base = 'https://analyticsdata.googleapis.com/v1beta/properties/' . $property_id;
    $auth = ['Authorization: Bearer ' . $token, 'Content-Type: application/json'];

    $cur  = [['startDate' => '30daysAgo', 'endDate' => 'yesterday']];
    // 年齢・性別は Google シグナル由来の同意済みユーザーのみが対象になり、
    // 少数データにはプライバシーしきい値が適用されるため、集計期間を広げる。
    $demographics_range = [['startDate' => '364daysAgo', 'endDate' => 'yesterday']];
    $comp = [
        ['startDate' => '30daysAgo', 'endDate' => 'yesterday', 'name' => 'current'],
        ['startDate' => '60daysAgo', 'endDate' => '31daysAgo', 'name' => 'previous'],
    ];
    // ダッシュボード・プロトタイプ・テスト階層のPVをレポートに混入させない。
    $exclude_analytics_pages = ga4_not_prefix_filters('pagePath', $exclude_prefixes);
    $exclude_landing_pages   = ga4_not_prefix_filters('landingPage', $exclude_prefixes);
    // 送信完了ページ以外で記録された form_submit（GA4の自動計測）を除く条件。
    $exclude_auto_form_submit = ['notExpression' => ['andGroup' => ['expressions' => [
        ['filter' => ['fieldName' => 'eventName', 'stringFilter' => ['value' => 'form_submit', 'matchType' => 'EXACT']]],
        ['notExpression' => ['filter' => ['fieldName' => 'pagePath', 'stringFilter' => ['value' => $form_complete_path, 'matchType' => 'EXACT']]]],
    ]]]];
    // コンバージョン対象イベントの絞り込み（除外パス上のイベントは数えない）
    $key_event_filter = ['andGroup' => ['expressions' => [
        ['filter' => ['fieldName' => 'eventName', 'inListFilter' => ['values' => $key_events]]],
        $exclude_auto_form_submit,
        $exclude_analytics_pages,
    ]]];
    // Referral の参照元ドメインを取得するための絞り込み。
    $referral_channel_expression = ['filter' => [
        'fieldName'    => 'sessionDefaultChannelGroup',
        'stringFilter' => ['value' => 'Referral', 'matchType' => 'EXACT'],
    ]];
    $referral_channel_filter = ['andGroup' => ['expressions' => [
        $referral_channel_expression,
        $exclude_analytics_pages,
    ]]];
    $referral_key_event_filter = ['andGroup' => ['expressions' => [
        ['filter' => ['fieldName' => 'eventName', 'inListFilter' => ['values' => $key_events]]],
        $exclude_auto_form_submit,
        $referral_channel_expression,
        $exclude_analytics_pages,
    ]]];

    /* ---- バッチ1: KPI合計(当月/前月), PV推移, 流入元, デバイス, 人気ページ ---- */
    $batch1 = ['requests' => [
        // 0: KPI(2期間)
        [
            'dateRanges' => $comp,
            'metrics' => [
                ['name' => 'screenPageViews'],
                ['name' => 'totalUsers'],
                ['name' => 'sessions'],
                ['name' => 'averageSessionDuration'],
                ['name' => 'conversions'],
            ],
            'dimensionFilter' => $exclude_analytics_pages,
        ],
        // 1: PV推移(日別)
        [
            'dateRanges' => $cur,
            'dimensions' => [['name' => 'date']],
            'metrics' => [['name' => 'screenPageViews']],
            'dimensionFilter' => $exclude_analytics_pages,
            'orderBys' => [['dimension' => ['dimensionName' => 'date']]],
        ],
        // 2: 流入元
        [
            'dateRanges' => $cur,
            'dimensions' => [['name' => 'sessionDefaultChannelGroup']],
            'metrics' => [['name' => 'sessions']],
            'dimensionFilter' => $exclude_analytics_pages,
            'orderBys' => [['metric' => ['metricName' => 'sessions'], 'desc' => true]],
            'limit' => 6,
        ],
        // 3: デバイス
        [
            'dateRanges' => $cur,
            'dimensions' => [['name' => 'deviceCategory']],
            'metrics' => [['name' => 'totalUsers']],
            'dimensionFilter' => $exclude_analytics_pages,
            'orderBys' => [['metric' => ['metricName' => 'totalUsers'], 'desc' => true]],
        ],
        // 4: 人気ページ
        [
            'dateRanges' => $cur,
            'dimensions' => [['name' => 'pagePath'], ['name' => 'pageTitle']],
            'metrics' => [['name' => 'screenPageViews']],
            'dimensionFilter' => $exclude_analytics_pages,
            'orderBys' => [['metric' => ['metricName' => 'screenPageViews'], 'desc' => true]],
            'limit' => 10,
        ],
    ]];

    /* ---- バッチ2: 男女比, 年齢, 地域, 検索キーワード, 新規vs継続 ---- */
    $batch2 = ['requests' => [
        // 0: 男女比
        [
            'dateRanges' => $demographics_range,
            'dimensions' => [['name' => 'userGender']],
            'metrics' => [['name' => 'activeUsers']],
        ],
        // 1: 年齢層
        [
            'dateRanges' => $demographics_range,
            'dimensions' => [['name' => 'userAgeBracket']],
            'metrics' => [['name' => 'activeUsers']],
            'orderBys' => [['dimension' => ['dimensionName' => 'userAgeBracket']]],
        ],
        // 2: 地域(日本の都道府県 TOP10)
        [
            'dateRanges' => $cur,
            'dimensions' => [['name' => 'region']],
            'metrics' => [['name' => 'totalUsers']],
            'dimensionFilter' => ['andGroup' => ['expressions' => [
                ['filter' => [
                    'fieldName' => 'country',
                    'stringFilter' => ['value' => 'Japan'],
                ]],
                $exclude_analytics_pages,
            ]]],
            'orderBys' => [['metric' => ['metricName' => 'totalUsers'], 'desc' => true]],
            'limit' => 10,
        ],
        // 3: 検索キーワード（サイト内検索）
        [
            'dateRanges' => $cur,
            'dimensions' => [['name' => 'searchTerm']],
            'metrics'    => [['name' => 'sessions']],
            'orderBys'   => [['metric' => ['metricName' => 'sessions'], 'desc' => true]],
            'limit'      => 10,
        ],
        // 4: 新規vs継続ユーザー
        [
            'dateRanges' => $cur,
            'dimensions' => [['name' => 'newVsReturning']],
            'metrics'    => [['name' => 'totalUsers']],
            'dimensionFilter' => $exclude_analytics_pages,
        ],
    ]];

    /* ---- バッチ3: ページ指標, 流入元×CV, イベント, 週別推移, 月別推移 ---- */
    $batch3 = ['requests' => [
        // 0: ページ別エンゲージメント指標
        [
            'dateRanges' => $cur,
            'dimensions' => [['name' => 'pagePath'], ['name' => 'pageTitle']],
            'metrics'    => [
                ['name' => 'screenPageViews'],
                ['name' => 'engagementRate'],
                ['name' => 'bounceRate'],
                ['name' => 'userEngagementDuration'],
            ],
            'dimensionFilter' => $exclude_analytics_pages,
            'orderBys' => [['metric' => ['metricName' => 'screenPageViews'], 'desc' => true]],
            'limit' => 10,
        ],
        // 1: 流入元×コンバージョン（CV数はバッチ5のキーイベント集計で上書きする）
        [
            'dateRanges' => $cur,
            'dimensions' => [['name' => 'sessionDefaultChannelGroup']],
            'metrics'    => [['name' => 'sessions'], ['name' => 'conversions']],
            'dimensionFilter' => $exclude_analytics_pages,
            'orderBys'   => [['metric' => ['metricName' => 'sessions'], 'desc' => true]],
            'limit' => 8,
        ],
        // 2: イベント別集計
        [
            'dateRanges' => $cur,
            'dimensions' => [['name' => 'eventName']],
            'metrics'    => [['name' => 'eventCount']],
            'dimensionFilter' => ['andGroup' => ['expressions' => [$exclude_auto_form_submit, $exclude_analytics_pages]]],
            'orderBys'   => [['metric' => ['metricName' => 'eventCount'], 'desc' => true]],
            'limit' => 15,
        ],
        // 3: 週別PV推移(過去12週)
        [
            'dateRanges' => [['startDate' => '83daysAgo', 'endDate' => 'yesterday']],
            'dimensions' => [['name' => 'year'], ['name' => 'week']],
            'metrics'    => [['name' => 'screenPageViews']],
            'dimensionFilter' => $exclude_analytics_pages,
            'orderBys'   => [
                ['dimension' => ['dimensionName' => 'year']],
                ['dimension' => ['dimensionName' => 'week']],
            ],
        ],
        // 4: 月別PV推移(過去12ヶ月)
        [
            'dateRanges' => [['startDate' => '364daysAgo', 'endDate' => 'yesterday']],
            'dimensions' => [['name' => 'yearMonth']],
            'metrics'    => [['name' => 'screenPageViews']],
            'dimensionFilter' => $exclude_analytics_pages,
            'orderBys'   => [['dimension' => ['dimensionName' => 'yearMonth']]],
        ],
    ]];

    /* ---- バッチ4: オーガニックランディング + ユーザー熱量ファネル ---- */
    $batch4 = ['requests' => [
        // 0: オーガニック検索のランディングページ TOP10（batch1が5件上限のため移動）
        [
            'dateRanges' => $cur,
            'dimensions' => [['name' => 'landingPage']],
            'metrics'    => [['name' => 'sessions']],
            'dimensionFilter' => ['andGroup' => ['expressions' => [
                ['filter' => [
                    'fieldName'    => 'sessionDefaultChannelGroup',
                    'stringFilter' => ['value' => 'Organic Search', 'matchType' => 'EXACT'],
                ]],
                $exclude_landing_pages,
            ]]],
            'orderBys' => [['metric' => ['metricName' => 'sessions'], 'desc' => true]],
            'limit' => 10,
        ],
        // 1: Stage2 - サービスページ閲覧ユーザー
        [
            'dateRanges' => $cur,
            'metrics'    => [['name' => 'totalUsers']],
            'dimensionFilter' => [
                'orGroup' => [
                    'expressions' => [
                        ['filter' => ['fieldName' => 'pagePath', 'stringFilter' => ['value' => '/flyer-design.php',  'matchType' => 'EXACT']]],
                        ['filter' => ['fieldName' => 'pagePath', 'stringFilter' => ['value' => '/service_blog.php',   'matchType' => 'EXACT']]],
                    ],
                ],
            ],
        ],
        // 2: Stage3 - お客様の声閲覧ユーザー
        [
            'dateRanges' => $cur,
            'metrics'    => [['name' => 'totalUsers']],
            'dimensionFilter' => [
                'filter' => ['fieldName' => 'pagePath', 'stringFilter' => ['value' => '/voice.php', 'matchType' => 'EXACT']],
            ],
        ],
        // 3: Stage4 - 特商法ページ閲覧ユーザー（購買直前の確認行動）
        [
            'dateRanges' => $cur,
            'metrics'    => [['name' => 'totalUsers']],
            'dimensionFilter' => [
                'filter' => ['fieldName' => 'pagePath', 'stringFilter' => ['value' => '/law.php', 'matchType' => 'EXACT']],
            ],
        ],
        // 4: Stage5 - 問い合わせページ到達またはLINE相談ボタンクリックユーザー（転換）
        [
            'dateRanges' => $cur,
            'metrics'    => [['name' => 'totalUsers']],
            'dimensionFilter' => [
                'orGroup' => [
                    'expressions' => [
                        ['filter' => ['fieldName' => 'pagePath', 'stringFilter' => ['value' => '/contact.php', 'matchType' => 'EXACT']]],
                        ['filter' => ['fieldName' => 'eventName', 'stringFilter' => ['value' => 'line_click', 'matchType' => 'EXACT']]],
                    ],
                ],
            ],
        ],
    ]];

    /* ---- バッチ5: 沖縄市区町村別 + キーイベント(CV)集計 ---- */
    $batch5 = ['requests' => [
        // 0: 沖縄県内 市区町村別（180日間／プライバシーしきい値対策）
        [
            'dateRanges' => [['startDate' => '179daysAgo', 'endDate' => 'yesterday']],
            'dimensions' => [['name' => 'city']],
            'metrics'    => [['name' => 'totalUsers']],
            'dimensionFilter' => ['andGroup' => ['expressions' => [
                ['filter' => [
                    'fieldName'    => 'region',
                    'stringFilter' => ['value' => 'Okinawa', 'matchType' => 'EXACT'],
                ]],
                $exclude_analytics_pages,
            ]]],
            'orderBys' => [['metric' => ['metricName' => 'totalUsers'], 'desc' => true]],
            'limit' => 15,
        ],
        // 1: キーイベント合計(当月/前月) — GA4のキーイベント設定に依存しないCV集計
        [
            'dateRanges' => $comp,
            'metrics'    => [['name' => 'eventCount']],
            'dimensionFilter' => $key_event_filter,
        ],
        // 2: 流入元×キーイベント
        [
            'dateRanges' => $cur,
            'dimensions' => [['name' => 'sessionDefaultChannelGroup']],
            'metrics'    => [['name' => 'eventCount']],
            'dimensionFilter' => $key_event_filter,
        ],
        // 3: 参照サイトの詳細（セッション参照元ドメイン）
        [
            'dateRanges' => $cur,
            'dimensions' => [['name' => 'sessionSource']],
            'metrics'    => [['name' => 'sessions'], ['name' => 'totalUsers']],
            'dimensionFilter' => $referral_channel_filter,
            'orderBys' => [['metric' => ['metricName' => 'sessions'], 'desc' => true]],
            'limit' => 20,
        ],
        // 4: 参照元ドメイン×キーイベント（CVR算出用）
        [
            'dateRanges' => $cur,
            'dimensions' => [['name' => 'sessionSource']],
            'metrics'    => [['name' => 'eventCount']],
            'dimensionFilter' => $referral_key_event_filter,
            'orderBys' => [['metric' => ['metricName' => 'eventCount'], 'desc' => true]],
            // Data APIの1リクエスト上限まで取得し、セッション上位20件との突合漏れを防ぐ。
            'limit' => 250000,
        ],
    ]];

    /* ---- バッチ6: URL→ページタイトル対応表（Search Consoleのページ名解決用） ---- */
    // pagePathPlusQueryString で ?eid=... 等のクエリ付きURLもタイトル判別できるようにする。
    $batch6 = ['requests' => [
        [
            'dateRanges' => [['startDate' => '90daysAgo', 'endDate' => 'today']],
            'dimensions' => [['name' => 'pagePathPlusQueryString'], ['name' => 'pageTitle']],
            'metrics'    => [['name' => 'screenPageViews']],
            'orderBys'   => [['metric' => ['metricName' => 'screenPageViews'], 'desc' => true]],
            'limit'      => 1000,
        ],
        // 既存のTOP15に入らない少数のクリックも、専用レポートで取得する。
        [
            'dateRanges' => $comp,
            'dimensions' => [['name' => 'eventName']],
            'metrics' => [['name' => 'eventCount']],
            'dimensionFilter' => ['filter' => [
                'fieldName' => 'eventName', 'inListFilter' => ['values' => [
                    'column_work_click', 'column_contact_click', 'service_case_click', 'work_service_click',
                    'web_price_click', 'print_price_click', 'free_diagnosis_click',
                ]],
            ]],
        ],
    ]];

    $res1 = ga4_http_post($base . ':batchRunReports', json_encode($batch1), $auth);
    $res2 = ga4_http_post($base . ':batchRunReports', json_encode($batch2), $auth);
    $res3 = ga4_http_post($base . ':batchRunReports', json_encode($batch3), $auth);
    $res4 = ga4_http_post($base . ':batchRunReports', json_encode($batch4), $auth);
    $res5 = ga4_http_post($base . ':batchRunReports', json_encode($batch5), $auth);
    $res6 = ga4_http_post($base . ':batchRunReports', json_encode($batch6), $auth);

    $r1 = json_decode($res1, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($r1)) {
        throw new Exception('GA4 バッチ1 JSON解析失敗: ' . substr($res1, 0, 500));
    }
    $r2 = json_decode($res2, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($r2)) {
        throw new Exception('GA4 バッチ2 JSON解析失敗: ' . substr($res2, 0, 500));
    }

    if (isset($r1['error'])) {
        $msg = $r1['error']['message'] ?? json_encode($r1['error'], JSON_UNESCAPED_UNICODE);
        throw new Exception('GA4 APIエラー(バッチ1): ' . $msg);
    }
    if (isset($r2['error'])) {
        $msg = $r2['error']['message'] ?? json_encode($r2['error'], JSON_UNESCAPED_UNICODE);
        throw new Exception('GA4 APIエラー(バッチ2): ' . $msg);
    }
    $r3 = json_decode($res3, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($r3)) {
        throw new Exception('GA4 バッチ3 JSON解析失敗: ' . substr($res3, 0, 500));
    }
    if (isset($r3['error'])) {
        $msg = $r3['error']['message'] ?? json_encode($r3['error'], JSON_UNESCAPED_UNICODE);
        throw new Exception('GA4 APIエラー(バッチ3): ' . $msg);
    }

    $r4 = json_decode($res4, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($r4)) {
        throw new Exception('GA4 バッチ4 JSON解析失敗: ' . substr($res4, 0, 500));
    }
    if (isset($r4['error'])) {
        $msg = $r4['error']['message'] ?? json_encode($r4['error'], JSON_UNESCAPED_UNICODE);
        throw new Exception('GA4 APIエラー(バッチ4): ' . $msg);
    }

    $r5 = json_decode($res5, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($r5)) {
        throw new Exception('GA4 バッチ5 JSON解析失敗: ' . substr($res5, 0, 500));
    }
    if (isset($r5['error'])) {
        $msg = $r5['error']['message'] ?? json_encode($r5['error'], JSON_UNESCAPED_UNICODE);
        throw new Exception('GA4 APIエラー(バッチ5): ' . $msg);
    }

    $rep1 = $r1['reports'] ?? [];
    $rep2 = $r2['reports'] ?? [];
    $rep3 = $r3['reports'] ?? [];
    $rep4 = $r4['reports'] ?? [];
    $rep5 = $r5['reports'] ?? [];

    /* ---- KPI 合計の組み立て ---- */
    $kpi_rows = $rep1[0]['rows'] ?? [];
    // dateRange ごとに metricValues が並ぶ。dateRanges_name で判別する。
    $cur_m = ['pv' => 0, 'users' => 0, 'sessions' => 0, 'dur' => 0, 'key' => 0];
    $prev_m = $cur_m;
    foreach ($kpi_rows as $row) {
        // 比較レポートでは dimensionValues に dateRange 名が入る
        $rangeName = $row['dimensionValues'][0]['value'] ?? 'date_range_0';
        $mv = $row['metricValues'];
        $vals = [
            'pv'       => (float)($mv[0]['value'] ?? 0),
            'users'    => (float)($mv[1]['value'] ?? 0),
            'sessions' => (float)($mv[2]['value'] ?? 0),
            'dur'      => (float)($mv[3]['value'] ?? 0),
            'key'      => (float)($mv[4]['value'] ?? 0),
        ];
        if ($rangeName === 'previous' || $rangeName === 'date_range_1') {
            $prev_m = $vals;
        } else {
            $cur_m = $vals;
        }
    }

    // CVはGA4のキーイベント設定に依存せず、$KEY_EVENTS の発生数で集計する(rep5[1])
    $cur_m['key'] = 0;
    $prev_m['key'] = 0;
    foreach (($rep5[1]['rows'] ?? []) as $row) {
        $rangeName = $row['dimensionValues'][0]['value'] ?? 'date_range_0';
        $v = (float)($row['metricValues'][0]['value'] ?? 0);
        if ($rangeName === 'previous' || $rangeName === 'date_range_1') {
            $prev_m['key'] = $v;
        } else {
            $cur_m['key'] = $v;
        }
    }

    $cvr_cur  = $cur_m['sessions']  > 0 ? $cur_m['key']  / $cur_m['sessions']  * 100 : 0;
    $cvr_prev = $prev_m['sessions'] > 0 ? $prev_m['key'] / $prev_m['sessions'] * 100 : 0;

    $kpi = [
        'pv' => [
            'value'  => (int)$cur_m['pv'],
            'change' => ga4_pct_change($cur_m['pv'], $prev_m['pv']),
        ],
        'users' => [
            'value'  => (int)$cur_m['users'],
            'change' => ga4_pct_change($cur_m['users'], $prev_m['users']),
        ],
        'cvr' => [
            'value'  => round($cvr_cur, 2),
            'change' => round($cvr_cur - $cvr_prev, 2), // ポイント差
        ],
        'cv' => [
            'value'  => (int)$cur_m['key'],
            'prev'   => (int)$prev_m['key'],
        ],
        'engagement' => [
            'seconds' => $cur_m['users'] > 0 ? $cur_m['dur'] : 0, // 平均セッション時間(秒)
            'change'  => ga4_pct_change($cur_m['dur'], $prev_m['dur']),
        ],
    ];

    /* ---- PV推移 ---- */
    $trend = ['labels' => [], 'data' => []];
    foreach (($rep1[1]['rows'] ?? []) as $row) {
        $d = $row['dimensionValues'][0]['value']; // yyyymmdd
        $trend['labels'][] = (int)substr($d, 4, 2) . '/' . (int)substr($d, 6, 2);
        $trend['data'][]   = (int)($row['metricValues'][0]['value'] ?? 0);
    }

    /* ---- 流入元 (日本語変換) ---- */
    $channel_map = [
        'Direct'           => 'ダイレクト',
        'Organic Search'   => 'オーガニック検索',
        'Referral'         => '参照サイト',
        'Organic Social'   => 'SNS（自然流入）',
        'Paid Search'      => '有料検索',
        'Email'            => 'メール',
        'Affiliates'       => 'アフィリエイト',
        'Display'          => 'ディスプレイ広告',
        'Paid Social'      => 'SNS（有料）',
        'Paid Video'       => '動画広告',
        'Paid Shopping'    => 'ショッピング広告',
        'Organic Video'    => '動画（自然流入）',
        'Organic Shopping' => 'ショッピング（自然流入）',
        'Unassigned'       => '未割り当て',
        '(other)'          => 'その他',
    ];
    $source = ['labels' => [], 'data' => []];
    foreach (($rep1[2]['rows'] ?? []) as $row) {
        $raw = $row['dimensionValues'][0]['value'];
        $source['labels'][] = $channel_map[$raw] ?? $raw;
        $source['data'][]   = (int)($row['metricValues'][0]['value'] ?? 0);
    }

    /* ---- 参照サイトの詳細（ドメイン別） ---- */
    $referral_cv_by_source = [];
    foreach (($rep5[4]['rows'] ?? []) as $row) {
        $referral_source = $row['dimensionValues'][0]['value'] ?? '';
        $referral_cv_by_source[$referral_source] = (int)($row['metricValues'][0]['value'] ?? 0);
    }
    $referral_domains = [];
    foreach (($rep5[3]['rows'] ?? []) as $row) {
        $raw_source = $row['dimensionValues'][0]['value'] ?? '';
        $sessions   = (int)($row['metricValues'][0]['value'] ?? 0);
        $users      = (int)($row['metricValues'][1]['value'] ?? 0);
        $conv       = $referral_cv_by_source[$raw_source] ?? 0;
        $referral_domains[] = [
            'source'      => ($raw_source === '' || $raw_source === '(not set)') ? '参照元不明' : $raw_source,
            'sessions'    => $sessions,
            'users'       => $users,
            'conversions' => $conv,
            'cvr'         => $sessions > 0 ? round($conv / $sessions * 100, 2) : 0,
        ];
    }

    /* ---- デバイス ---- */
    $device = ['labels' => [], 'data' => []];
    foreach (($rep1[3]['rows'] ?? []) as $row) {
        $device['labels'][] = ucfirst($row['dimensionValues'][0]['value']);
        $device['data'][]   = (int)($row['metricValues'][0]['value'] ?? 0);
    }

    /* ---- 人気ページ (/index.php と / を統合) ---- */
    $pages_map = [];
    foreach (($rep1[4]['rows'] ?? []) as $row) {
        $path  = ga4_normalize_path($row['dimensionValues'][0]['value']);
        $title = $row['dimensionValues'][1]['value'] ?: $path;
        $pv    = (int)($row['metricValues'][0]['value'] ?? 0);
        if (isset($pages_map[$path])) {
            $pages_map[$path]['pv'] += $pv;
        } else {
            $pages_map[$path] = ['path' => $path, 'title' => $title, 'pv' => $pv];
        }
    }
    $pages = array_values($pages_map);
    usort($pages, function ($a, $b) { return $b['pv'] - $a['pv']; });

    /* ---- オーガニック検索ランディングページ (rep4[0]) ---- */
    $organic_landing = [];
    foreach (($rep4[0]['rows'] ?? []) as $row) {
        $organic_landing[] = [
            'path'     => $row['dimensionValues'][0]['value'],
            'sessions' => (int)($row['metricValues'][0]['value'] ?? 0),
        ];
    }

    /* ---- 男女比 ---- */
    $gender_map = ['female' => '女性', 'male' => '男性', 'unknown' => '不明'];
    $gender = ['labels' => [], 'data' => []];
    $gender_unknown = 0;
    foreach (($rep2[0]['rows'] ?? []) as $row) {
        $g = $row['dimensionValues'][0]['value'];
        $label = $gender_map[$g] ?? $g;
        if ($g === 'unknown') {
            $gender_unknown += (int)($row['metricValues'][0]['value'] ?? 0);
            continue; // 不明はグラフから除外し、ステータスには件数を残す
        }
        $gender['labels'][] = $label;
        $gender['data'][]   = (int)($row['metricValues'][0]['value'] ?? 0);
    }

    /* ---- 年齢層 ---- */
    $age = ['labels' => [], 'data' => []];
    $age_unknown = 0;
    foreach (($rep2[1]['rows'] ?? []) as $row) {
        $a = $row['dimensionValues'][0]['value'];
        if ($a === 'unknown') {
            $age_unknown += (int)($row['metricValues'][0]['value'] ?? 0);
            continue;
        }
        $age['labels'][] = $a;
        $age['data'][]   = (int)($row['metricValues'][0]['value'] ?? 0);
    }

    // subjectToThresholding=true は、レポートがプライバシーしきい値の対象で、
    // 基準未満の行が返されない可能性があることを示す。
    $demographics = [
        'period' => '過去365日間',
        'gender' => [
            'available'   => count($gender['data']) > 0,
            'thresholded' => !empty($rep2[0]['metadata']['subjectToThresholding']),
            'known_users' => array_sum($gender['data']),
            'unknown_users' => $gender_unknown,
        ],
        'age' => [
            'available'   => count($age['data']) > 0,
            'thresholded' => !empty($rep2[1]['metadata']['subjectToThresholding']),
            'known_users' => array_sum($age['data']),
            'unknown_users' => $age_unknown,
        ],
    ];

    /* ---- 地域 ---- */
    $region = [];
    foreach (($rep2[2]['rows'] ?? []) as $row) {
        $region[] = [
            'name'  => $row['dimensionValues'][0]['value'],
            'count' => (int)($row['metricValues'][0]['value'] ?? 0),
        ];
    }

    /* ---- 検索キーワード（サイト内検索） ---- */
    $keywords = [];
    foreach (($rep2[3]['rows'] ?? []) as $row) {
        $term = $row['dimensionValues'][0]['value'];
        if ($term === '(not set)' || $term === '') continue;
        $keywords[] = [
            'term'     => $term,
            'sessions' => (int)($row['metricValues'][0]['value'] ?? 0),
        ];
    }

    /* ---- 新規vs継続ユーザー ---- */
    $nvr_map = ['new' => '新規ユーザー', 'returning' => 'リピーター'];
    $new_vs_returning = ['labels' => [], 'data' => []];
    foreach (($rep2[4]['rows'] ?? []) as $row) {
        $key = $row['dimensionValues'][0]['value'];
        $new_vs_returning['labels'][] = $nvr_map[$key] ?? $key;
        $new_vs_returning['data'][]   = (int)($row['metricValues'][0]['value'] ?? 0);
    }

    /* ---- ページ別エンゲージメント指標 (/index.php と / をPV加重で統合) ---- */
    $pm_map = [];
    foreach (($rep3[0]['rows'] ?? []) as $row) {
        $path    = ga4_normalize_path($row['dimensionValues'][0]['value']);
        $title   = $row['dimensionValues'][1]['value'] ?: $path;
        $pv      = (int)($row['metricValues'][0]['value'] ?? 0);
        $eng     = (float)($row['metricValues'][1]['value'] ?? 0) * 100;
        $bounce  = (float)($row['metricValues'][2]['value'] ?? 0) * 100;
        $eng_dur = (float)($row['metricValues'][3]['value'] ?? 0);
        if (isset($pm_map[$path])) {
            $m = &$pm_map[$path];
            $total_pv = $m['pv'] + $pv;
            if ($total_pv > 0) {
                $m['engagement'] = ($m['engagement'] * $m['pv'] + $eng * $pv) / $total_pv;
                $m['bounce']     = ($m['bounce'] * $m['pv'] + $bounce * $pv) / $total_pv;
            }
            $m['pv']      = $total_pv;
            $m['eng_dur'] += $eng_dur;
            unset($m);
        } else {
            $pm_map[$path] = [
                'path' => $path, 'title' => $title, 'pv' => $pv,
                'engagement' => $eng, 'bounce' => $bounce, 'eng_dur' => $eng_dur,
            ];
        }
    }
    $page_metrics = [];
    foreach ($pm_map as $m) {
        $page_metrics[] = [
            'path'        => $m['path'],
            'title'       => $m['title'],
            'pv'          => $m['pv'],
            'engagement'  => round($m['engagement'], 1),
            'bounce'      => round($m['bounce'], 1),
            'avg_time'    => $m['pv'] > 0 ? round($m['eng_dur'] / $m['pv']) : 0,
        ];
    }
    usort($page_metrics, function ($a, $b) { return $b['pv'] - $a['pv']; });

    /* ---- 流入元×コンバージョン（CV数はキーイベント集計 rep5[2] を使用） ---- */
    $cv_by_channel = [];
    foreach (($rep5[2]['rows'] ?? []) as $row) {
        $ch = $row['dimensionValues'][0]['value'];
        $cv_by_channel[$ch] = (int)($row['metricValues'][0]['value'] ?? 0);
    }
    $source_conv = [];
    foreach (($rep3[1]['rows'] ?? []) as $row) {
        $raw      = $row['dimensionValues'][0]['value'];
        $sessions = (int)($row['metricValues'][0]['value'] ?? 0);
        $conv     = $cv_by_channel[$raw] ?? 0;
        $source_conv[] = [
            'channel'     => $channel_map[$raw] ?? $raw,
            'sessions'    => $sessions,
            'conversions' => $conv,
            'cvr'         => $sessions > 0 ? round($conv / $sessions * 100, 2) : 0,
        ];
    }

    /* ---- イベント別集計 ---- */
    $events = [];
    foreach (($rep3[2]['rows'] ?? []) as $row) {
        $events[] = [
            'name'  => $row['dimensionValues'][0]['value'],
            'count' => (int)($row['metricValues'][0]['value'] ?? 0),
        ];
    }

    /* ---- 週別PV推移 ---- */
    $weekly = ['labels' => [], 'data' => []];
    foreach (($rep3[3]['rows'] ?? []) as $row) {
        $year = $row['dimensionValues'][0]['value'];
        $week = str_pad($row['dimensionValues'][1]['value'], 2, '0', STR_PAD_LEFT);
        $weekly['labels'][] = $year . '/W' . $week;
        $weekly['data'][]   = (int)($row['metricValues'][0]['value'] ?? 0);
    }

    /* ---- 月別PV推移 ---- */
    $monthly = ['labels' => [], 'data' => []];
    foreach (($rep3[4]['rows'] ?? []) as $row) {
        $ym = $row['dimensionValues'][0]['value']; // YYYYMM
        $monthly['labels'][] = (int)substr($ym, 0, 4) . '/' . (int)substr($ym, 4, 2) . '月';
        $monthly['data'][]   = (int)($row['metricValues'][0]['value'] ?? 0);
    }

    /* ---- 沖縄県内 市区町村別 ---- */
    $okinawa_city_map = [
        'Naha'             => '那覇市',
        'Urasoe'           => '浦添市',
        'Ginowan'          => '宜野湾市',
        'Okinawa'          => '沖縄市',
        'Uruma'            => 'うるま市',
        'Tomigusuku'       => '豊見城市',
        'Itoman'           => '糸満市',
        'Nanjo'            => '南城市',
        'Nago'             => '名護市',
        'Ishigaki'         => '石垣市',
        'Miyakojima'       => '宮古島市',
        'Chatan'           => '北谷町',
        'Kadena'           => '嘉手納町',
        'Yomitan'          => '読谷村',
        'Nishihara'        => '西原町',
        'Haebaru'          => '南風原町',
        'Yaese'            => '八重瀬町',
        'Yonabaru'         => '与那原町',
        'Kitanakagusuku'   => '北中城村',
        'Nakagusuku'       => '中城村',
        'Kin'              => '金武町',
        'Ginoza'           => '宜野座村',
        'Motobu'           => '本部町',
        'Nakijin'          => '今帰仁村',
        'Ogimi'            => '大宜味村',
        'Kunigami'         => '国頭村',
        'Higashi'          => '東村',
        'Ie'               => '伊江村',
        'Iheya'            => '伊平屋村',
        'Izena'            => '伊是名村',
        'Kume Island'      => '久米島町',
        'Tarama'           => '多良間村',
        'Yonaguni'         => '与那国町',
        'Taketomi'         => '竹富町',
    ];
    $okinawa_cities = [];
    foreach (($rep5[0]['rows'] ?? []) as $row) {
        $city_en = $row['dimensionValues'][0]['value'];
        if ($city_en === '(not set)' || $city_en === '') continue;
        $okinawa_cities[] = [
            'name'  => $okinawa_city_map[$city_en] ?? $city_en,
            'count' => (int)($row['metricValues'][0]['value'] ?? 0),
        ];
    }

    /* ---- ユーザー熱量ファネル ---- */
    $stage_users = [
        (int)$cur_m['users'],                                                              // Stage1: 全訪問者
        (int)(($rep4[1]['rows'][0]['metricValues'][0]['value'] ?? 0)),                     // Stage2: サービスページ
        (int)(($rep4[2]['rows'][0]['metricValues'][0]['value'] ?? 0)),                     // Stage3: お客様の声
        (int)(($rep4[3]['rows'][0]['metricValues'][0]['value'] ?? 0)),                     // Stage4: 特商法
        (int)(($rep4[4]['rows'][0]['metricValues'][0]['value'] ?? 0)),                     // Stage5: 問い合わせページ到達またはLINE相談ボタンクリック
    ];
    $stage_labels = [
        '認知：サイト訪問',
        '興味：サービスページ閲覧',
        '検討：お客様の声閲覧',
        '意向：特商法ページ閲覧',
        '転換：お問い合わせ到達',
    ];
    $funnel_stages = [];
    $s1 = $stage_users[0] ?: 1;
    for ($i = 0; $i < 5; $i++) {
        $u    = $stage_users[$i];
        $prev = $i > 0 ? $stage_users[$i - 1] : $u;
        $funnel_stages[] = [
            'stage'      => $i + 1,
            'label'      => $stage_labels[$i],
            'users'      => $u,
            'rate_total' => round($u / $s1 * 100, 1),
            'rate_prev'  => $prev > 0 ? round($u / $prev * 100, 1) : 0,
            'drop'       => max(0, $prev - $u),
        ];
    }

    /* ---- URL→タイトル対応表を構築（バッチ6・失敗しても無視）---- */
    $link_clicks = null;
    $title_map = [];
    $r6 = json_decode($res6, true);
    if (is_array($r6) && !isset($r6['error'])) {
        if (isset($r6['reports'][1])) {
            $link_clicks = [];
            foreach (($r6['reports'][1]['rows'] ?? []) as $row) {
                $event = $row['dimensionValues'][0]['value'];
                $period = $row['dimensionValues'][1]['value'] ?? '';
                if (in_array($period, ['current', 'previous'], true)) {
                    $link_clicks[$event][$period] = (int)$row['metricValues'][0]['value'];
                }
            }
        }
        foreach (($r6['reports'][0]['rows'] ?? []) as $row) {
            $pp    = $row['dimensionValues'][0]['value'] ?? '';
            $title = trim($row['dimensionValues'][1]['value'] ?? '');
            if ($pp === '' || $title === '' || $title === '(not set)') continue;
            if (!isset($title_map[$pp])) $title_map[$pp] = $title;
            // クエリ除去版もフォールバックとして登録
            $noq = preg_replace('/\?.*$/', '', $pp);
            if ($noq !== $pp && !isset($title_map[$noq])) $title_map[$noq] = $title;
        }
    }

    return [
        '_title_map'       => $title_map,
        'link_clicks'      => $link_clicks,
        'kpi'              => $kpi,
        'trend'            => $trend,
        'weekly'           => $weekly,
        'monthly'          => $monthly,
        'source'           => $source,
        'referral_domains' => $referral_domains,
        'device'           => $device,
        'gender'           => $gender,
        'age'              => $age,
        'demographics'     => $demographics,
        'region'           => $region,
        'pages'            => $pages,
        'page_metrics'     => $page_metrics,
        'keywords'         => $keywords,
        'new_vs_returning' => $new_vs_returning,
        'organic_landing'  => $organic_landing,
        'source_conv'      => $source_conv,
        'events'           => $events,
        'funnel_stages'    => $funnel_stages,
        'okinawa_cities'   => $okinawa_cities,
        'period'           => '過去30日間',
    ];
}


/* ==================================================================
 * Search Console: 検索キーワード取得
 * ================================================================== */
function sc_get_keywords($site_url, $token, $days = 28)
{
    $end_date   = date('Y-m-d', strtotime('-1 day'));
    $start_date = date('Y-m-d', strtotime("-{$days} days"));
    $encoded    = urlencode($site_url);
    $url        = 'https://searchconsole.googleapis.com/webmasters/v3/sites/' . $encoded . '/searchAnalytics/query';
    $auth       = ['Authorization: Bearer ' . $token, 'Content-Type: application/json'];

    $body = json_encode([
        'startDate'  => $start_date,
        'endDate'    => $end_date,
        'dimensions' => ['query'],
        'rowLimit'   => 20,
        'type'       => 'web',
    ]);

    $res  = ga4_http_post($url, $body, $auth);
    $data = json_decode($res, true);

    if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
        throw new Exception('Search Console JSON解析失敗: ' . substr($res, 0, 500));
    }
    if (isset($data['error'])) {
        $msg = $data['error']['message'] ?? json_encode($data['error'], JSON_UNESCAPED_UNICODE);
        throw new Exception('Search Console APIエラー: ' . $msg);
    }

    $keywords = [];
    foreach ($data['rows'] ?? [] as $row) {
        $keywords[] = [
            'query'       => $row['keys'][0],
            'clicks'      => (int)$row['clicks'],
            'impressions' => (int)$row['impressions'],
            'ctr'         => round($row['ctr'] * 100, 1),
            'position'    => round($row['position'], 1),
        ];
    }
    return $keywords;
}


/* ==================================================================
 * Search Console: ページ別 検索パフォーマンス取得
 * ページごとにクリック・表示回数・CTR・平均順位と主要クエリを集計
 * ================================================================== */
function sc_get_pages($site_url, $token, $days = 28)
{
    $end_date   = date('Y-m-d', strtotime('-1 day'));
    $start_date = date('Y-m-d', strtotime("-{$days} days"));
    $encoded    = urlencode($site_url);
    $url        = 'https://searchconsole.googleapis.com/webmasters/v3/sites/' . $encoded . '/searchAnalytics/query';
    $auth       = ['Authorization: Bearer ' . $token, 'Content-Type: application/json'];

    $body = json_encode([
        'startDate'  => $start_date,
        'endDate'    => $end_date,
        'dimensions' => ['page', 'query'],
        'rowLimit'   => 250,
        'type'       => 'web',
    ]);

    $res  = ga4_http_post($url, $body, $auth);
    $data = json_decode($res, true);

    if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
        throw new Exception('Search Console(ページ別) JSON解析失敗: ' . substr($res, 0, 500));
    }
    if (isset($data['error'])) {
        $msg = $data['error']['message'] ?? json_encode($data['error'], JSON_UNESCAPED_UNICODE);
        throw new Exception('Search Console(ページ別) APIエラー: ' . $msg);
    }

    // ページ単位に集約（順位は表示回数による加重平均）
    $pages = [];
    foreach ($data['rows'] ?? [] as $row) {
        $page  = $row['keys'][0];
        $query = $row['keys'][1];
        $path  = preg_replace('#^https?://[^/]+#', '', $page) ?: '/';
        if (!isset($pages[$path])) {
            $pages[$path] = [
                'path' => $path, 'clicks' => 0, 'impressions' => 0,
                'pos_weighted' => 0.0, 'top_query' => '', 'top_query_imp' => 0,
            ];
        }
        $p = &$pages[$path];
        $p['clicks']       += (int)$row['clicks'];
        $p['impressions']  += (int)$row['impressions'];
        $p['pos_weighted'] += $row['position'] * $row['impressions'];
        // 主要クエリ = そのページで最も表示されたクエリ
        if ((int)$row['impressions'] > $p['top_query_imp']) {
            $p['top_query']     = $query;
            $p['top_query_imp'] = (int)$row['impressions'];
        }
        unset($p);
    }

    $result = [];
    foreach ($pages as $p) {
        $result[] = [
            'path'        => $p['path'],
            'top_query'   => $p['top_query'],
            'clicks'      => $p['clicks'],
            'impressions' => $p['impressions'],
            'ctr'         => $p['impressions'] > 0 ? round($p['clicks'] / $p['impressions'] * 100, 1) : 0,
            'position'    => $p['impressions'] > 0 ? round($p['pos_weighted'] / $p['impressions'], 1) : 0,
        ];
    }
    usort($result, function ($a, $b) {
        if ($b['clicks'] !== $a['clicks']) return $b['clicks'] - $a['clicks'];
        return $b['impressions'] - $a['impressions'];
    });
    return array_slice($result, 0, 10);
}

/**
 * Search ConsoleのパスにGA4のページタイトルを解決する。
 * 完全一致 → クエリ除去一致 → /index.php ⇄ / の揺れ吸収 の順で探す。
 * 見つからなければ空文字（フロント側はURL表示にフォールバック）。
 */
function sc_resolve_title($path, array $map)
{
    if ($path === '') return '';
    if (isset($map[$path])) return $map[$path];

    $noq = preg_replace('/\?.*$/', '', $path);
    if (isset($map[$noq])) return $map[$noq];

    // トップページの /index.php ⇄ / 表記ゆれ
    $alts = [];
    if ($noq === '/' || $noq === '') { $alts[] = '/index.php'; }
    if (preg_match('#/index\.php$#', $noq)) { $alts[] = '/'; }
    foreach ($alts as $alt) {
        if (isset($map[$alt])) return $map[$alt];
    }
    return '';
}


/**
 * 目標キーワード照合用の検索クエリ索引。
 *
 * 過去90日に「検索結果へ実際に表示された」クエリを、順位・表示回数・対象ページ付きで返す。
 * 画面側はこの索引と目標キーワードを突き合わせ、
 *   完全一致 → 実順位を表示 / 部分一致 → 関連クエリとして提示 / 一致なし → 圏外
 * と判定する。索引に無い＝Googleが自サイトを一度も表示していない、という意味になる。
 */
function sc_query_index($site_url, $token, array $title_map = [], $days = 90, $limit = 400)
{
    $url  = 'https://searchconsole.googleapis.com/webmasters/v3/sites/' . urlencode($site_url) . '/searchAnalytics/query';
    $auth = ['Authorization: Bearer ' . $token, 'Content-Type: application/json'];
    $body = json_encode([
        'startDate'  => date('Y-m-d', strtotime("-{$days} days")),
        'endDate'    => date('Y-m-d', strtotime('-1 day')),
        'dimensions' => ['query', 'page'],
        'rowLimit'   => 1000,
        'type'       => 'web',
    ]);

    $res = ga4_http_post($url, $body, $auth);
    $d   = json_decode($res, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($d)) {
        throw new Exception('Search Console(クエリ索引) JSON解析失敗: ' . substr($res, 0, 300));
    }
    if (isset($d['error'])) {
        $msg = $d['error']['message'] ?? json_encode($d['error'], JSON_UNESCAPED_UNICODE);
        throw new Exception('Search Console(クエリ索引) APIエラー: ' . $msg);
    }

    // クエリ単位に集約（順位は表示回数による加重平均／代表ページは最多表示のページ）
    $agg = [];
    foreach ($d['rows'] ?? [] as $row) {
        $q    = $row['keys'][0];
        $path = preg_replace('#^https?://[^/]+#', '', $row['keys'][1]) ?: '/';
        $imp  = (int)$row['impressions'];
        if (!isset($agg[$q])) {
            $agg[$q] = ['clicks' => 0, 'imp' => 0, 'pos_w' => 0.0, 'path' => $path, 'path_imp' => 0];
        }
        $agg[$q]['clicks'] += (int)$row['clicks'];
        $agg[$q]['imp']    += $imp;
        $agg[$q]['pos_w']  += (float)$row['position'] * $imp;
        if ($imp > $agg[$q]['path_imp']) {
            $agg[$q]['path']     = $path;
            $agg[$q]['path_imp'] = $imp;
        }
    }

    $items = [];
    foreach ($agg as $q => $a) {
        if ($a['imp'] <= 0) continue;
        $items[] = [
            'q'      => $q,
            'pos'    => round($a['pos_w'] / $a['imp'], 1),
            'imp'    => $a['imp'],
            'clicks' => $a['clicks'],
            'path'   => $a['path'],
            'title'  => sc_resolve_title($a['path'], $title_map),
        ];
    }
    usort($items, fn($x, $y) => $y['imp'] <=> $x['imp']);

    return [
        'days'    => $days,
        'total'   => count($items),
        'queries' => array_slice($items, 0, $limit),
    ];
}


/* ==================================================================
 * Search Console: キーワード機会分析（数値ベースのキーワード選定用）
 * ================================================================== */

/**
 * 検索順位ごとの期待CTR(%)。業界平均カーブの概算値。
 * 実CTRとの差から「タイトル改善の取りこぼし」を推定するために使う。
 */
function sc_expected_ctr($pos)
{
    static $curve = [1 => 28.0, 2 => 15.5, 3 => 11.0, 4 => 8.0, 5 => 7.2,
                     6 => 5.1,  7 => 4.1,  8 => 3.5,  9 => 3.0, 10 => 2.5];
    if ($pos <= 1)  return $curve[1];
    if ($pos >= 11) return 1.6;                      // 2ページ目以降
    $lo = (int)floor($pos);
    $hi = min(10, $lo + 1);
    return round($curve[$lo] + ($curve[$hi] - $curve[$lo]) * ($pos - $lo), 2);
}

/**
 * キーワード機会分析。
 *  - opportunities: 11〜20位（あと一歩で1ページ目）。1ページ目到達時の見込みクリック増を概算。
 *  - ctr_gap:       10位以内なのにCTRが期待値の半分以下（タイトル・説明文の改善候補）。
 *  - rising/falling: 過去28日 vs その前28日でクリック・表示・順位がどう動いたか。
 * 各項目には最も表示された対象ページ（GA4タイトル解決済み）を付ける。
 */
function sc_keyword_analysis($site_url, $token, array $title_map = [])
{
    $encoded = urlencode($site_url);
    $url  = 'https://searchconsole.googleapis.com/webmasters/v3/sites/' . $encoded . '/searchAnalytics/query';
    $auth = ['Authorization: Bearer ' . $token, 'Content-Type: application/json'];

    $fetch = function ($start_ago, $end_ago, $dims, $limit) use ($url, $auth) {
        $body = json_encode([
            'startDate'  => date('Y-m-d', strtotime("-{$start_ago} days")),
            'endDate'    => date('Y-m-d', strtotime("-{$end_ago} days")),
            'dimensions' => $dims,
            'rowLimit'   => $limit,
            'type'       => 'web',
        ]);
        $res = ga4_http_post($url, $body, $auth);
        $d   = json_decode($res, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($d)) {
            throw new Exception('Search Console(機会分析) JSON解析失敗: ' . substr($res, 0, 300));
        }
        if (isset($d['error'])) {
            $msg = $d['error']['message'] ?? json_encode($d['error'], JSON_UNESCAPED_UNICODE);
            throw new Exception('Search Console(機会分析) APIエラー: ' . $msg);
        }
        return $d['rows'] ?? [];
    };

    // 当期28日 / 前期28日 / 当期のクエリ×ページ
    $cur_rows  = $fetch(28, 1, ['query'], 250);
    $prev_rows = $fetch(56, 29, ['query'], 250);
    $qp_rows   = $fetch(28, 1, ['query', 'page'], 500);

    $row_metrics = function ($row) {
        return [
            'clicks'      => (int)$row['clicks'],
            'impressions' => (int)$row['impressions'],
            'ctr'         => $row['impressions'] > 0 ? round($row['clicks'] / $row['impressions'] * 100, 1) : 0,
            'position'    => round((float)$row['position'], 1),
        ];
    };

    $cur = [];
    foreach ($cur_rows as $row)  { $cur[$row['keys'][0]]  = $row_metrics($row); }
    $prev = [];
    foreach ($prev_rows as $row) { $prev[$row['keys'][0]] = $row_metrics($row); }

    // クエリごとの主要ページ（最も表示されたページ）
    $top_page = [];
    foreach ($qp_rows as $row) {
        $q    = $row['keys'][0];
        $path = preg_replace('#^https?://[^/]+#', '', $row['keys'][1]) ?: '/';
        $imp  = (int)$row['impressions'];
        if (!isset($top_page[$q]) || $imp > $top_page[$q]['imp']) {
            $top_page[$q] = ['path' => $path, 'imp' => $imp];
        }
    }
    $page_of = function ($q) use ($top_page, $title_map) {
        $path  = $top_page[$q]['path'] ?? '';
        return [
            'page_path'  => $path,
            'page_title' => $path !== '' ? sc_resolve_title($path, $title_map) : '',
        ];
    };

    /* ---- バケット分類 ---- */
    $opportunities = [];   // 11〜20位: 1ページ目まであと一歩
    $ctr_gap       = [];   // 10位以内: CTRが期待値の半分以下（タイトル改善候補）

    foreach ($cur as $q => $m) {
        if ($m['position'] > 10 && $m['position'] <= 20 && $m['impressions'] >= 5) {
            // 1ページ目中位(7位相当)に入った場合の見込みクリック(28日あたり)
            $potential = max(0, (int)round($m['impressions'] * sc_expected_ctr(7) / 100) - $m['clicks']);
            $opportunities[] = array_merge([
                'query' => $q, 'potential' => $potential,
                'action' => '本文へのキーワード追記・関連記事からの内部リンクで1ページ目入りを狙う',
            ], $m, $page_of($q));
        } elseif ($m['position'] <= 10 && $m['impressions'] >= 10) {
            $exp = sc_expected_ctr($m['position']);
            if ($m['ctr'] < $exp * 0.5) {
                $potential = max(0, (int)round($m['impressions'] * ($exp - $m['ctr']) / 100));
                if ($potential >= 1) {
                    $ctr_gap[] = array_merge([
                        'query' => $q, 'expected_ctr' => $exp, 'potential' => $potential,
                        'action' => 'タイトル・説明文にこのキーワードを入れて訴求を改善',
                    ], $m, $page_of($q));
                }
            }
        }
    }
    usort($opportunities, fn($a, $b) => $b['potential'] <=> $a['potential']);
    usort($ctr_gap,       fn($a, $b) => $b['potential'] <=> $a['potential']);
    $opportunities = array_slice($opportunities, 0, 10);
    $ctr_gap       = array_slice($ctr_gap, 0, 10);

    /* ---- 前期比トレンド ---- */
    $movers = [];
    $all_queries = array_unique(array_merge(array_keys($cur), array_keys($prev)));
    foreach ($all_queries as $q) {
        $c = $cur[$q]  ?? ['clicks' => 0, 'impressions' => 0, 'ctr' => 0, 'position' => 0];
        $p = $prev[$q] ?? null;
        $imp_delta   = $c['impressions'] - ($p['impressions'] ?? 0);
        $click_delta = $c['clicks'] - ($p['clicks'] ?? 0);
        // 動きの小さいクエリはノイズなので除外
        if (abs($imp_delta) < 5 && $click_delta === 0) continue;
        $movers[] = [
            'query'       => $q,
            'clicks'      => $c['clicks'],
            'click_delta' => $click_delta,
            'impressions' => $c['impressions'],
            'imp_delta'   => $imp_delta,
            'position'    => $c['position'],
            // 順位差: プラス = 改善（数値が小さくなった）。前期に無いクエリはnull(新規)
            'pos_delta'   => ($p && $p['position'] > 0 && $c['position'] > 0)
                             ? round($p['position'] - $c['position'], 1) : null,
            'is_new'      => $p === null,
        ];
    }
    $score = fn($m) => $m['click_delta'] * 10 + $m['imp_delta'];   // クリックの動きを重視
    $rising  = array_values(array_filter($movers, fn($m) => $score($m) > 0));
    $falling = array_values(array_filter($movers, fn($m) => $score($m) < 0));
    usort($rising,  fn($a, $b) => $score($b) <=> $score($a));
    usort($falling, fn($a, $b) => $score($a) <=> $score($b));
    $rising  = array_slice($rising, 0, 8);
    $falling = array_slice($falling, 0, 8);

    return [
        'opportunities'   => $opportunities,
        'ctr_gap'         => $ctr_gap,
        'rising'          => $rising,
        'falling'         => $falling,
        'potential_total' => array_sum(array_column($opportunities, 'potential'))
                           + array_sum(array_column($ctr_gap, 'potential')),
    ];
}


/* ==================================================================
 * ヘルパー
 * ================================================================== */

/**
 * 指定した接頭辞のいずれにも一致しないことを表す dimensionFilter を生成
 */
function ga4_not_prefix_filters($field, $prefixes)
{
    $exprs = [];
    foreach ($prefixes as $prefix) {
        $exprs[] = ['notExpression' => ['filter' => [
            'fieldName'    => $field,
            'stringFilter' => ['value' => $prefix, 'matchType' => 'BEGINS_WITH'],
        ]]];
    }
    return count($exprs) === 1 ? $exprs[0] : ['andGroup' => ['expressions' => $exprs]];
}

/**
 * /index.php と / を同一ページとして扱うための正規化
 */
function ga4_normalize_path($path)
{
    $n = preg_replace('#/index\.php$#', '/', $path);
    return $n === '' ? '/' : $n;
}

function ga4_b64url($data)
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function ga4_pct_change($cur, $prev)
{
    if ($prev <= 0) return null;
    return round(($cur - $prev) / $prev * 100, 1);
}

function ga4_http_post($url, $body, $headers)
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $body,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_CONNECTTIMEOUT => 10,
    ]);
    $res  = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($res === false) {
        $err = curl_error($ch);
        curl_close($ch);
        throw new Exception('通信エラー: ' . $err);
    }
    curl_close($ch);
    // 4xx/5xx はそのままボディを返す（呼び出し元で json_decode してエラーを解析）
    if ($code >= 400) {
        // ボディにエラー詳細が入っているのでそのまま返す（呼び出し元で処理）
        // ただしボディが空の場合はここでスロー
        if (trim($res) === '') {
            throw new Exception('HTTPエラー ' . $code . ' (レスポンスボディなし): ' . $url);
        }
    }
    return $res;
}
