<?php
$page_title = 'Googleマップリセットサービス（口コミ・点数の対策｜沖縄）';
$page_seo_title = $page_title . '｜デザネコ';
$page_title_exact = true;
$page_title_eng = 'Google Maps Reset';
$page_description = '沖縄でGoogleマップの口コミや点数にお悩みの方へ。デザネコがマップフォワード株式会社と連携してご相談をお受けします。着手金・初期費用は0円、成功報酬は150,000円（税別）からです。';
$page_og_image = 'https://d-neko.com/images/service-map-reset/hero.webp';
$page_style = '';
foreach (['service-sales', 'service-sns', 'service-map-reset'] as $style) {
    $path = "css/{$style}.css";
    $page_style .= '<link rel="stylesheet" href="' . $path . '?v=' . filemtime(__DIR__ . '/' . $path) . '">';
}
$page_script = '';
$hide_service_banners = true;
$hide_footer_contact = true;

$map_worries = [
    '何年も前の低い評価が、今も目立つところに残っている',
    '事実と違うことを書かれて、困っている',
    '点数が下がってから、新しいお客様や予約が減った気がする',
    '求人を出しても、なかなか応募が来ない',
    '★1の口コミへの対応に追われて、本来の仕事が進まない',
];

$map_readers = [
    ['shop', 'お店を探している人', '予約や来店の前に、Googleマップで点数と口コミを確かめる人がいます。'],
    ['job', '働く場所を探している人', '応募する前に、職場の名前を検索する人もいます。そこに厳しい書き込みが並んでいると、応募をためらうきっかけになります。'],
    ['family', '園や施設を選ぶご家族', '幼稚園・保育園や介護施設では、大切な家族を預ける先を選ぶ材料として見られています。'],
];

$map_notes = [
    '良い口コミも、すべて消えます。一部だけを残すことはできません。',
    '写真や、営業時間・電話番号などのお店の情報も消えます。必要なものは、始める前に控えを取っておいてください。',
    'リセットしたあとに、新しい口コミが書き込まれることはあります。',
    '集客数や応募数の増加をお約束するサービスではありません。',
];

$map_reasons = [
    ['yen-sign', '着手金・初期費用は0円', 'ご依頼の時点で、費用はかかりません。'],
    ['calendar-check', '完全成功報酬', '料金が発生するのは、口コミが消えたときだけです。'],
    ['calendar-days', '対応は1週間〜（最短3日）', '状況を調べ、対策を立ててから進めます。日数は内容によって変わります。'],
];

$map_industries = [
    ['M12 5C6 1 1 5 4 12C6 16 5 21 8 21C10 21 9 14 12 14S14 21 16 21C19 21 18 16 20 12C23 5 18 1 12 5Z M12 5L14 6', '歯科医院・クリニック'],
    ['M3 21V12L12 6L21 12V21ZM12 6V2H18L16 4L18 6H12M10 21V16H14V21 M6 13H7M17 13H18 M11 11H13', '幼稚園・保育園'],
    ['M10 8V5a2 2 0 1 1 .1 0M10 8L11 14H18L20 19H22M11 9H16M7 10a6 6 0 1 0 8 7', '介護施設・訪問介護'],
    ['M12 3V21M7 21H17M4 6H20M5 6L1 15Q5 20 9 15L5 6M1 15H9M19 6L15 15Q19 20 23 15L19 6M15 15H23', '士業事務所'],
    ['M9 6a3 3 0 1 0 6 0a3 3 0 1 0 -6 0M6 21V18a6 6 0 0 1 12 0V21M6 6a3 3 0 0 0 0 6M18 6a3 3 0 0 1 0 6M1 20V18Q1 15 4 15M23 20V18Q23 15 20 15', '人材派遣会社'],
    ['M3 21V3H15V21M15 9H21V21H2M7 7H8M11 7H12M7 11H8M11 11H12M8 21V16H11V21M18 13V14M18 17V18', '不動産会社'],
];

$map_terms = [
    '料金は内容によって変わります。始める前にお見積りをお伝えします。',
    '口コミが消えた時点で「成功」となり、成功報酬が発生します。',
    'お支払いは、リセット後2週間以内です。',
    'ご契約とご請求は、マップフォワード株式会社が行います。',
];

$map_steps = [
    ['comments', '無料相談', 'LINEかメールで、お店や会社の名前と、困っていることをお知らせください。'],
    ['clipboard', '現状のヒアリング', '今の点数と口コミの状況を伺います。'],
    ['magnifying-glass', '調査・対策のご提案', '状況を調べ、進め方と費用をお伝えします。'],
    ['file-contract', 'ご契約', '内容にご納得いただけたら、マップフォワード株式会社とご契約いただきます。'],
    ['circle-check', '実行・完了のご報告', '対策を行い、完了までご報告します。'],
];

$map_faqs = [
    ['相談だけでもお金はかかりますか？', 'ご相談は無料です。着手金や初期費用もかかりません。'],
    ['リセットできなかった場合、費用はかかりますか？', 'かかりません。口コミが消えたときにだけ料金が発生する、完全成功報酬です。'],
    ['どれくらいの日数がかかりますか？', '1週間〜が目安で、最短は3日です。状況によって変わるため、調査のあとにお伝えします。'],
    ['悪い口コミだけを消せますか？', 'できません。良い口コミも含めて、丸ごとリセットするサービスです。気になる口コミが一部だけなら、別の方法が合う場合もあります。'],
    ['写真やお店の情報は残りますか？', '残りません。口コミや点数と一緒に消えます。使い続けたい写真や情報は、始める前に控えを取っておいてください。'],
    ['契約はどことすることになりますか？', 'マップフォワード株式会社とのご契約になります。ご請求も同社から行います。'],
    ['自分で口コミを消すことはできますか？', 'Googleのポリシーに違反している口コミは、ご自身で無料で報告できます。違反と判断されると削除されます。ただし、内容に不満があるという理由だけでは削除の対象になりません。くわしくはGoogleの公式ヘルプをご覧ください。'],
    ['お店ではなく、一般の会社でも頼めますか？', 'はい。採用活動への影響を心配する会社からのご相談もお受けしています。'],
];

$faq_entities = [];
foreach ($map_faqs as [$question, $answer]) {
    $faq_entities[] = [
        '@type' => 'Question',
        'name' => $question,
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
    ];
}

$page_structured_data = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Service',
            'name' => $page_title,
            'description' => $page_description,
            'provider' => ['@type' => 'Organization', 'name' => 'マップフォワード株式会社', 'url' => 'https://map-forward.com/'],
            'areaServed' => ['@type' => 'AdministrativeArea', 'name' => '沖縄県'],
            'url' => 'https://d-neko.com/service_map_reset.php',
        ],
        ['@type' => 'FAQPage', 'mainEntity' => $faq_entities],
    ],
];

$h = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<?php include_once './header.php'; ?>

<main class="sales_neko_page sns_neko_page map_reset">
    <!-- 1. ファーストビュー -->
    <section class="sales_neko_hero sns_neko_hero" aria-labelledby="map-hero-title">
        <div class="sales_neko_inner sns_neko_hero_inner">
            <div class="sns_neko_hero_copy">
                <p class="sales_neko_badge">口コミ・点数の対策｜沖縄</p>
                <p class="sales_neko_service_name">Googleマップリセットサービス</p>
                <h1 id="map-hero-title"><span>Googleマップの</span><span>口コミと点数を、</span><span>丸ごとリセット。</span></h1>
                <p class="sales_neko_hero_lead">
                    低い点数や、事実と違う書き込み。<br>気になりながら、そのままになっていませんか？
                </p>
                <a class="sns_neko_hero_points" href="#map-price" aria-label="初期費用0円、成功報酬150,000円から、対応日数1週間から。料金プランを見る">
                    <span><small>初期費用</small><strong>0<span>円</span></strong></span>
                    <span><small>成功報酬（税別）</small><strong>150,000<span>円〜</span></strong></span>
                    <span><small>対応日数</small><strong class="is_text">1週間〜</strong></span>
                </a>
                <div class="sales_neko_hero_actions sns_neko_actions">
                    <a class="sales_neko_cta sales_neko_cta_line" href="<?php echo $h($line); ?>" target="_blank" rel="noopener noreferrer" data-ga-event="line_click" data-ga-location="service_map_reset_hero">
                        <i class="fa-brands fa-line" aria-hidden="true"></i>
                        <span>LINEで無料相談する</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
        <figure class="sns_neko_hero_visual">
            <img src="<?php echo $h($img); ?>/service-map-reset/hero.webp" alt="地図を表示したスマホを持つくるるともじゃねこ" width="1402" height="1122" fetchpriority="high">
        </figure>
        <svg class="sns_wave" viewBox="0 0 1086 46" preserveAspectRatio="none" aria-hidden="true"><path fill="white" d="M0 5 Q170 58 345 24 T680 22 T1086 4 V46 H0Z"/></svg>
    </section>

    <!-- 2. お悩み -->
    <section class="sales_neko_section sales_neko_worries" aria-labelledby="map-worries-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Worries</p>
                <h2 id="map-worries-title"><span>こんなこと、</span><span>ありませんか？</span></h2>
            </header>
            <ul class="sales_neko_worry_grid">
                <?php foreach ($map_worries as $worry): ?>
                <li>
                    <span class="sales_neko_check" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                    <span><?php echo $h($worry); ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
            <p class="sales_neko_worries_closing">ひとつでも当てはまったら、一度ご相談ください。<br>点数が3.0を下回っている方からのご相談もお受けしています。</p>
        </div>
    </section>

    <section class="sales_neko_section sales_neko_solution" aria-labelledby="map-point-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Point</p>
                <h2 id="map-point-title"><span>口コミを見ているのは、</span><span>お客様だけではありません</span></h2>
            </header>
            <ul class="sns_neko_reasons map_readers">
                <?php foreach ($map_readers as [$image, $title, $text]): ?>
                <li class="sales_neko_card">
                    <img src="images/service-map-reset/<?= $h($image) ?>.webp" width="266" height="168" alt="" loading="lazy">
                    <h3><?= $h($title) ?></h3>
                    <p><?= $h($text) ?></p>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <section class="sales_neko_section " aria-labelledby="map-about-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">About</p>
                <h2 id="map-about-title"><span>Googleマップ</span><span>リセットサービスとは</span></h2>
            </header>
            <p class="map_center">Googleマップに表示されている口コミと点数を、丸ごとリセットするサービスです。<br>写真やお店の情報も含めて、まっさらな状態に戻します。</p>
            <div class="map_compare">
                <div>
                    <h3>リセット前</h3>
                    <div class="map_scene" aria-hidden="true">
                        <span><i class="fa-solid fa-store"></i> ★☆☆☆☆</span>
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <p>低い点数や過去の厳しい口コミ、写真やお店の情報が表示されています。</p>
                </div>
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                <div>
                    <h3>リセット後</h3>
                    <div class="map_scene" aria-hidden="true"></div>
                    <p>これまでの点数や口コミが表示されなくなり、写真やお店の情報も消えます。</p>
                </div>
            </div>
            <p class="map_center">大切なのは「消す」ことより「やり直す」こと。<br>今のお店や会社の姿を、あらためて見てもらえる状態をつくります。</p>
            <aside class="map_notice">
                <h3><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>先に知っておいていただきたいこと</h3>
                <ul class="sns_neko_terms">
                    <?php foreach ($map_notes as $note): ?>
                    <li><?= $h($note) ?></li>
                    <?php endforeach; ?>
                </ul>
            </aside>
            <p class="map_center">Googleマップの口コミ対策を専門とする<a href="https://map-forward.com/">マップフォワード株式会社</a>と連携してご提供します。<br>ご契約とご請求は、マップフォワード株式会社が行います。</p>
        </div>
    </section>

    <section class="sales_neko_section sales_neko_solution" aria-labelledby="map-reasons-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Reasons</p>
                <h2 id="map-reasons-title">選ばれる3つの理由</h2>
            </header>
            <ul class="sales_neko_cards sns_neko_promises">
                <?php foreach ($map_reasons as [$icon, $title, $text]): ?>
                <li class="sales_neko_card">
                    <i class="fa-solid fa-<?= $h($icon) ?>" aria-hidden="true"></i>
                    <h3><?= $h($title) ?></h3>
                    <p><?= $h($text) ?></p>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <section class="sales_neko_section " aria-labelledby="map-industry-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Industry</p>
                <h2 id="map-industry-title">ご依頼の多い業種</h2>
            </header>
            <ul class="map_industries">
                <?php foreach ($map_industries as [$drawing, $title]): ?>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?= $h($drawing) ?>"/></svg>
                    <?= $h($title) ?>
                </li>
                <?php endforeach; ?>
            </ul>
            <p class="map_center">採用への影響を心配する一般企業からの相談も増えています。<br>ここにない業種の方も、お気軽にご相談ください。</p>
        </div>
    </section>

    <section class="sales_neko_section sns_neko_price" id="map-price" aria-labelledby="map-price-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Price</p>
                <h2 id="map-price-title">料金</h2>
            </header>
            <dl class="map_price">
                <div><dt>着手金・初期費用</dt><dd>0<small>円</small></dd></div>
                <div><dt>成功報酬（税別）</dt><dd>150,000<small>円〜</small></dd></div>
            </dl>
            <ul class="sns_neko_terms">
                <?php foreach ($map_terms as $term): ?>
                <li><?= $h($term) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <section class="sales_neko_section sales_neko_solution" aria-labelledby="map-flow-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Flow</p>
                <h2 id="map-flow-title">ご利用の流れ</h2>
            </header>
            <ol class="sales_neko_flow_list">
                <?php foreach ($map_steps as $index => [$icon, $title, $text]): ?>
                <li class="sales_neko_flow_item">
                    <span class="sales_neko_step_badge">STEP 0<?= $index + 1 ?></span>
                    <i class="fa-solid fa-<?= $h($icon) ?>" aria-hidden="true"></i>
                    <h3><?= $h($title) ?></h3>
                    <p><?= $h($text) ?></p>
                </li>
                <?php endforeach; ?>
            </ol>
            <p class="map_center">作業中のやり取りは、LINEで完結します。</p>
        </div>
    </section>

    <section class="sales_neko_section " aria-labelledby="map-support-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Support</p>
                <h2 id="map-support-title"><span>リセットのあとも、</span><span>お手伝いできます</span></h2>
            </header>
            <p class="map_center">口コミと点数をやり直したら、次は「今の姿」を伝える番です。</p>
            <div class="map_links">
                <a href="service_blog.php">
                    <img src="images/service-map-reset/web.webp" alt="" loading="lazy" width="176" height="100">
                    <span><strong>ホームページ制作</strong>お店や会社のことを、自分たちの言葉で伝える場所をつくります。</span>
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                </a>
                <a href="service_sns.php">
                    <img src="images/service-map-reset/sns.webp" alt="" loading="lazy" width="184" height="96">
                    <span><strong>SNS運用のネコの手</strong>撮影から投稿まで、日々の様子を届けるお手伝いをします。</span>
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- よくある質問 -->
    <section class="sales_neko_section sales_neko_faq" aria-labelledby="map-faq-title">
        <div class="sales_neko_inner sales_neko_narrow">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Question</p>
                <h2 id="map-faq-title">よくある質問</h2>
            </header>
            <div class="sales_neko_faq_list">
                <?php foreach ($map_faqs as [$question, $answer]): ?>
                <details class="sales_neko_faq_item">
                    <summary>
                        <span class="sales_neko_faq_q_badge" aria-hidden="true">Q</span>
                        <span class="sales_neko_faq_q_text"><?php echo $h($question); ?></span>
                        <span class="sales_neko_faq_toggle" aria-hidden="true"></span>
                    </summary>
                    <div class="sales_neko_faq_answer">
                        <span class="sales_neko_faq_a_badge" aria-hidden="true">A</span>
                        <p><?php echo str_replace('Googleの公式ヘルプ', '<a href="https://support.google.com/business/answer/4596773?hl=ja">Googleの公式ヘルプ</a>', $h($answer)); ?></p>
                    </div>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- お問い合わせ・無料相談 -->
    <section class="sales_neko_contact" aria-labelledby="map-contact-title">
        <div class="sales_neko_contact_inner">
            <img class="sales_neko_contact_mascots" src="<?php echo $h($img); ?>/home-renewal/deco-contact.jpg" alt="" width="1600" height="533" loading="lazy" decoding="async">
            <div class="sales_neko_contact_box">
                <h2 id="map-contact-title">お問い合わせ・<span>無料相談</span></h2>
                <p class="sales_neko_contact_lead">「うちの口コミ、どう思う？」だけでも大丈夫です。</p>
                <div class="sales_neko_contact_actions">
                    <a class="sales_neko_cta" href="contact.php">
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        <span>メールで相談する</span>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a class="sales_neko_cta sales_neko_cta_line" href="<?php echo $h($line); ?>" target="_blank" rel="noopener noreferrer" data-ga-event="line_click" data-ga-location="service_map_reset_contact">
                        <i class="fa-brands fa-line" aria-hidden="true"></i>
                        <span>LINEで相談する</span>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include_once './footer.php'; ?>
