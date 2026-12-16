<?php
// 英字・カナの表記ゆれと「アンティ・アンズ」のような区切りを吸収する。
function dn_normalize_subject($text)
{
    $text = mb_strtolower(mb_convert_kana($text, 'asKV', 'UTF-8'), 'UTF-8');
    return preg_replace('/[\s・\x{2019}\x27]+/u', '', $text);
}

function dn_article_features($item)
{
    $title = dn_normalize_subject($item->title ?? '');
    $names = [];
    foreach ($item->clients ?? [] as $client) {
        foreach (preg_split('/[（）()\/／]/u', $client->name ?? '') as $part) {
            $name = dn_normalize_subject(preg_replace('/株式会社|合同会社|有限会社|様$/u', '', $part));
            if (mb_strlen($name) >= 3) $names[] = $name;
        }
    }
    $products = [];
    foreach ($item->product ?? [] as $product) {
        $name = dn_normalize_subject($product->name ?? '');
        if (mb_strlen($name) >= 3) $products[] = $name;
    }
    $labels = [];
    foreach (['category', 'tags'] as $field) {
        $values = $item->$field ?? [];
        foreach (is_array($values) ? $values : [$values] as $value) {
            $label = microcms_extract_category_name($value, '');
            if ($label !== '' && $label !== 'その他') $labels[] = $label;
        }
    }
    // 本文の冒頭と見出しに現れる語も拾う。サイト共通の語は除く。
    $html = $item->content ?? '';
    preg_match_all('~<h[23]\b[^>]*>(.*?)</h[23]>~is', $html, $headings);
    $body = mb_substr(strip_tags($html), 0, 1200) . ' ' . strip_tags(implode(' ', $headings[1]));
    $terms = static function ($text) {
        preg_match_all('/[ァ-ヺー]{3,}|[一-龠々]{2,}|[a-z0-9]{3,}/u', $text, $matches);
        return array_diff(array_unique($matches[0]), ['沖縄','沖縄県','制作実績','デザネコ','制作','紹介','今回','相談','方法','実績']);
    };
    return [$title, $names, $terms($title), $terms(dn_normalize_subject($body)), $labels, $products];
}

function dn_related_score($source, $candidate)
{
    [$title, $names, $keywords, $body, $labels, $products] = $source;
    [$otherTitle, $otherNames, $otherKeywords, $otherBody, $otherLabels, $otherProducts] = $candidate;
    $score = 0;
    foreach (array_merge($names, $otherNames) as $name) {
        if ((in_array($name, $names, true) || str_contains($title, $name)) &&
            (in_array($name, $otherNames, true) || str_contains($otherTitle, $name))) {
            $score = 120;
            break;
        }
    }
    if (!$score) {
        foreach (array_merge($products, $otherProducts) as $product) {
            if ((in_array($product, $products, true) || str_contains($title, $product)) &&
                (in_array($product, $otherProducts, true) || str_contains($otherTitle, $product))) {
                $score = 60;
                break;
            }
        }
    }
    $shared = array_intersect($keywords, $otherKeywords);
    $score += min(40, 10 * count($shared));
    $score += min(16, 4 * (count(array_intersect($keywords, $otherBody)) + count(array_intersect($otherKeywords, $body))));
    if (array_intersect($labels, $otherLabels)) $score += 3;
    return $score;
}

function dn_related_posts($current, $type, $preview)
{
    $cache = __DIR__ . '/data/cms-list-related-v2-' . hash('sha256', $type . '/' . $current->id) . '.json';
    if (!$preview && is_file($cache) && filemtime($cache) > time() - 120) {
        $saved = json_decode((string) @file_get_contents($cache));
        if (is_array($saved)) return $saved;
    }
    $source = dn_article_features($current);
    $ranked = [];
    $complete = true;
    foreach (['blog', 'column', 'works'] as $kind) {
        $fields = 'id,title,thumbnail,publishedAt,updatedAt,category,content' . ($kind === 'works' ? ',clients' : ',tags,product');
        $offset = 0;
        do {
            $page = microcms_get_list($kind, "limit=100&offset=$offset&orders=-publishedAt&fields=$fields");
            if (!isset($page->contents) || !$page->contents) {
                if (!isset($page->totalCount) || $offset < $page->totalCount) $complete = false;
                break;
            }
            foreach ($page->contents as $item) {
                if (empty($item->publishedAt) || empty($item->title) || empty($item->id)) continue;
                if ($kind === $type && $item->id === $current->id) continue;
                $score = dn_related_score($source, dn_article_features($item));
                // 同じ会社なら別ジャンルの記事を優先。関連度が同じ場合は新着順。
                if ($score >= 120 && $kind !== $type) $score += 60;
                $item->_entry_type = $kind;
                unset($item->content, $item->clients, $item->tags, $item->product);
                $ranked[$kind . '/' . $item->id] = [$score, $item->publishedAt, $item];
            }
            $offset += count($page->contents);
        } while ($offset < $page->totalCount);
    }
    usort($ranked, static fn($a, $b) => ($b[0] <=> $a[0]) ?: strcmp($b[1], $a[1]));
    $cards = array_column(array_slice($ranked, 0, 4), 2);
    if (!$preview && $complete && $cards) {
        $json = json_encode($cards, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json !== false) @file_put_contents($cache, $json, LOCK_EX);
    }
    return $cards;
}
