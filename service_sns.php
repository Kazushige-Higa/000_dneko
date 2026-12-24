<?php
$page_title = 'SNS運用のネコの手（SNS運用代行｜沖縄）';
$page_seo_title = 'SNS運用のネコの手｜沖縄のSNS運用代行・インスタ運用代行 月19,800円〜｜デザネコ';
$page_title_exact = true;
$page_title_eng = 'SNS Support';
$page_description = '沖縄のSNS運用代行「SNS運用のネコの手」。お店に伺っての撮影から、投稿デザイン、文章、予約投稿まで同じ担当者が対応します。初期費用0円、月19,800円（税別）から、契約期間の縛りなし。';
$page_og_image = 'https://d-neko.com/images/service-sns/hero.webp';
$page_style = '<link href="css/service-sales.css?v=' . filemtime(__DIR__ . '/css/service-sales.css') . '" rel="stylesheet">'
    . '<link href="css/service-sns.css?v=' . filemtime(__DIR__ . '/css/service-sns.css') . '" rel="stylesheet">';
$page_script = '';
$hide_service_banners = true;
$hide_footer_contact = true;

$sns_worries = [
    'アカウントはあるけれど、最後の投稿がずいぶん前',
    'スマホで撮った写真が暗くて、良さが伝わらない',
    '何を投稿すればいいか、毎回そこで手が止まる',
    'チラシとホームページとインスタで、お店の雰囲気がバラバラ',
    '代行を頼みたいけれど、高い料金や長い契約が心配',
    'フォロワーは増えたのに、お仕事につながっているか分からない',
];

$sns_reasons = [
    [
        'title' => '写真と動画を、撮りに行きます',
        'text' => 'お店に伺って、投稿用の写真とリール用の動画をまとめて撮ります。沖縄本島内なら、出張費はかかりません。',
    ],
    [
        'title' => '投稿1枚1枚を、きちんとデザインします',
        'text' => '沖縄で20年、1,000件以上の制作に関わってきた経験を活かし、お店の色と文字をそろえます。',
    ],
    [
        'title' => 'マップやホームページまでつなげます',
        'text' => 'ホームページ制作とあわせて、Googleマップの整備やインスタとの連携も行ってきました。見つけた人が迷わず相談できる道をつくります。',
    ],
];

$sns_supports = [
    ['icon' => 'fa-solid fa-address-card', 'title' => 'アカウントの整備', 'text' => '自己紹介文、アイコン、リンク先を整えます。'],
    ['icon' => 'fa-solid fa-camera', 'title' => '出張撮影', 'text' => '写真と縦向きの動画をまとめて撮ります。'],
    ['icon' => 'fa-solid fa-palette', 'title' => '投稿のデザイン', 'text' => 'お店の色に合わせた投稿の型をつくります。'],
    ['icon' => 'fa-solid fa-user-pen', 'title' => '文章と予約投稿', 'text' => '文章とハッシュタグを考え、投稿を予約します。'],
    ['icon' => 'fa-solid fa-circle-play', 'title' => 'リール（短い動画）', 'text' => '撮った動画を、見やすい長さに編集します。'],
    ['icon' => 'fa-solid fa-chart-line', 'title' => '月1回のふり返り', 'text' => '数字を見ながら、次の月の内容を決めます。'],
];

$sns_plans = [
    [
        'name' => 'おためし',
        'lead' => 'まずは無理なく始めたい方へ',
        'price' => 19800,
        'recommended' => false,
        'items' => [
            '投稿' => '月4本',
            'リール' => 'なし',
            '出張撮影' => '初月に1回（2時間）',
            'ストーリーズ' => 'なし',
            'コメント・DM' => 'なし',
            'LINE公式の配信' => 'なし',
            'ふり返り' => '月1回（簡易版）',
        ],
    ],
    [
        'name' => 'おまかせ',
        'lead' => '撮影から投稿まで任せたい方へ',
        'price' => 39800,
        'recommended' => true,
        'items' => [
            '投稿' => '月6本',
            'リール' => '月2本',
            '出張撮影' => '毎月1回（2時間）',
            'ストーリーズ' => '月4回',
            'コメント・DM' => '返信文の下書き',
            'LINE公式の配信' => 'なし',
            'ふり返り' => '月1回',
        ],
    ],
    [
        'name' => 'まるっと',
        'lead' => 'お客様とのやり取りも任せたい方へ',
        'price' => 69800,
        'recommended' => false,
        'items' => [
            '投稿' => '月8本',
            'リール' => '月4本',
            '出張撮影' => '毎月1回（3時間）',
            'ストーリーズ' => '週2回',
            'コメント・DM' => '返信を代行',
            'LINE公式の配信' => '月2回',
            'ふり返り' => '月1回（ホームページ・LINEへの流れも確認）',
        ],
    ],
];

$sns_options = [
    ['name' => '追加の出張撮影（2時間）', 'price' => '15,000円'],
    ['name' => 'リールの追加（1本）', 'price' => '8,000円'],
    ['name' => 'TikTok・YouTubeショートへの同時投稿', 'price' => '月5,000円'],
];

$sns_promises = [
    ['icon' => 'fa-yen-sign', 'title' => '初期費用は0円', 'text' => 'アカウントの整備も、投稿の型づくりも、月額に含まれています。'],
    ['icon' => 'fa-calendar-check', 'title' => '契約期間の縛りなし', 'text' => 'LINEで「やめます」とご連絡ください。解約金はかかりません。'],
    ['icon' => 'fa-images', 'title' => 'アカウントはお店のもの', 'text' => 'アカウントも、公開した投稿も、やめたあとそのままお使いいただけます。'],
];

$sns_flows = [
    ['icon' => 'fa-comment-dots', 'step' => 'STEP 01', 'title' => '無料相談', 'text' => '今のアカウントを見ながら、増やしたいお仕事を伺います'],
    ['icon' => 'fa-clipboard', 'step' => 'STEP 02', 'title' => 'ご提案', 'text' => '投稿の内容と費用を、始める前にお伝えします'],
    ['icon' => 'fa-camera', 'step' => 'STEP 03', 'title' => '整備・撮影', 'text' => 'プロフィールを整え、写真と動画を撮りに伺います'],
    ['icon' => 'fa-chart-simple', 'step' => 'STEP 04', 'title' => '投稿・ふり返り', 'text' => '投稿を続け、月1回、次の内容を一緒に決めます'],
];

$sns_faqs = [
    [
        'q' => 'インスタに詳しくなくても大丈夫ですか？',
        'a' => '大丈夫です。設定や投稿は私たちが行います。お店の方は、今月伝えたいことをLINEで送ってください。',
    ],
    [
        'q' => '写真は自分で用意しなくていいですか？',
        'a' => 'おまかせ・まるっとプランは、毎月撮影に伺います。おためしプランは初月に1回撮影し、その後はお店で撮った写真を整えて使います。',
    ],
    [
        'q' => 'どれくらいで効果が出ますか？',
        'a' => 'お店や業種によって違うため、フォロワー数や来店数のお約束はしていません。毎月の数字をそのままお見せし、次の内容を一緒に決めます。',
    ],
    [
        'q' => 'お仕事用に、新しくアカウントを作ることもできますか？',
        'a' => 'はい、できます。個人用と仕事用の分け方から、プロフィール、ホームページへの案内まで一緒に整えます。',
    ],
    [
        'q' => 'ホームページやGoogleマップも一緒に頼めますか？',
        'a' => 'はい。撮った写真をホームページやGoogleマップにも使えるので、お店の雰囲気がそろいます。',
    ],
    [
        'q' => 'アカウントのパスワードを教える必要がありますか？',
        'a' => '運用に必要な権限と受け渡し方法は、始める前にご相談します。アカウントの持ち主は、いつもお店の方です。',
    ],
    [
        'q' => '離島や県外でも頼めますか？',
        'a' => '投稿づくりとふり返りは、オンラインで対応できます。撮影に伺う場合は、日程と交通費をご相談させてください。',
    ],
];

$faq_entities = [];
foreach ($sns_faqs as $item) {
    $faq_entities[] = [
        '@type' => 'Question',
        'name' => $item['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
    ];
}

$page_structured_data = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Service',
            'name' => 'SNS運用のネコの手（SNS運用代行｜沖縄）',
            'description' => $page_description,
            'provider' => ['@type' => 'LocalBusiness', 'name' => 'デザネコ', 'url' => 'https://d-neko.com/'],
            'areaServed' => ['@type' => 'AdministrativeArea', 'name' => '沖縄県'],
            'url' => 'https://d-neko.com/service_sns.php',
        ],
        ['@type' => 'FAQPage', 'mainEntity' => $faq_entities],
    ],
];

$h = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<?php include_once './header.php'; ?>

<main class="sales_neko_page sns_neko_page">
    <!-- 1. ファーストビュー -->
    <section class="sales_neko_hero sns_neko_hero" aria-labelledby="sns-hero-title">
        <div class="sales_neko_inner sns_neko_hero_inner">
            <div class="sns_neko_hero_copy">
                <p class="sales_neko_badge">SNS運用代行｜沖縄</p>
                <p class="sales_neko_service_name">SNS運用のネコの手</p>
                <h1 id="sns-hero-title"><span>撮りに行って、</span><span>デザインして、投稿まで。</span></h1>
                <p class="sales_neko_hero_lead">
                    写真を撮る時間がない。何を載せればいいか分からない。<br>
                    そんなお店のSNSを、まるごとお手伝いします。<br>
                    最初のご相談から、撮影・制作・公開後まで、<br>同じ担当者が対応します。
                </p>
                <a class="sns_neko_hero_points" href="#sns-price" aria-label="初期費用0円、月額19,800円から、契約期間の縛りなし。料金プランを見る">
                    <span><small>初期費用</small><strong>0<span>円</span></strong></span>
                    <span><small>月額（税別）</small><strong>19,800<span>円〜</span></strong></span>
                    <span><small>契約期間</small><strong class="is_text">縛りなし</strong></span>
                </a>
                <div class="sales_neko_hero_actions sns_neko_actions">
                    <a class="sales_neko_cta sales_neko_cta_line" href="<?php echo $h($line); ?>" target="_blank" rel="noopener noreferrer" data-ga-event="line_click" data-ga-location="service_sns_hero">
                        <i class="fa-brands fa-line" aria-hidden="true"></i>
                        <span>LINEで無料相談する</span>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
        <figure class="sns_neko_hero_visual">
            <img src="<?php echo $h($img); ?>/service-sns/hero.webp" alt="パフェを撮影するもじゃと、スマホで投稿を紹介するくるる" width="1536" height="1024" fetchpriority="high">
        </figure>
        <svg class="sns_wave" viewBox="0 0 1086 46" preserveAspectRatio="none" aria-hidden="true"><path fill="white" d="M0 5 Q170 58 345 24 T680 22 T1086 4 V46 H0Z"/></svg>
    </section>

    <!-- 2. お悩み -->
    <section class="sales_neko_section sales_neko_worries" aria-labelledby="sns-worries-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Worries</p>
                <h2 id="sns-worries-title"><span>こんなこと、</span><span>ありませんか？</span></h2>
            </header>
            <ul class="sales_neko_worry_grid">
                <?php foreach ($sns_worries as $worry): ?>
                <li>
                    <span class="sales_neko_check" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                    <span><?php echo $h($worry); ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
            <p class="sales_neko_worries_closing">ひとつでも当てはまったら、<strong>SNS運用のネコの手</strong>の出番です。</p>
        </div>
    </section>

    <!-- 3. 選ばれる理由・できること -->
    <section class="sales_neko_section sales_neko_solution" aria-labelledby="sns-reason-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Point</p>
                <h2 id="sns-reason-title"><span>いちばん大変な</span><span>「撮影」から、</span><span>お任せください</span></h2>
            </header>
            <ol class="sns_neko_reasons">
                <?php foreach ($sns_reasons as $index => $reason): ?>
                <li class="sales_neko_card">
                    <img src="<?php echo $h($img); ?>/service-sns/point-<?php echo $index + 1; ?>.webp" width="800" height="397" alt="" loading="lazy">
                    <h3><span aria-hidden="true"><?php echo $index + 1; ?></span><?php echo $h($reason['title']); ?></h3>
                    <p><?php echo $h($reason['text']); ?></p>
                </li>
                <?php endforeach; ?>
            </ol>
            <div class="sales_neko_subblock">
                <p class="sales_neko_en" aria-hidden="true">Services</p>
                <h3 class="sales_neko_subheading">SNS運用のネコの手でできること</h3>
                <ul class="sales_neko_cards">
                    <?php foreach ($sns_supports as $support): ?>
                    <li class="sales_neko_card">
                        <i class="sns_neko_card_icon <?php echo $h($support['icon']); ?>" aria-hidden="true"></i>
                        <h4><?php echo $h($support['title']); ?></h4>
                        <p><?php echo $h($support['text']); ?></p>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <p class="sns_neko_note">プランによって、含まれる内容が変わります。</p>
            </div>
        </div>
    </section>

    <!-- 4. 料金プラン -->
    <section class="sales_neko_section sns_neko_price" id="sns-price" aria-labelledby="sns-price-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Price</p>
                <h2 id="sns-price-title">料金プラン</h2>
                <p class="sns_neko_heading_lead">どのプランも初期費用0円。アカウントの整備と投稿の型づくりを含みます。</p>
            </header>
            <p class="sns_scroll_hint">表を横にスクロールして比較できます。</p>
            <div class="sns_neko_plans" tabindex="0" role="region" aria-labelledby="sns-price-title">
                <table aria-label="SNS運用の月額料金とサービス内容">
                    <thead>
                        <tr>
                            <td></td>
                            <?php foreach ($sns_plans as $plan): ?>
                            <th scope="col"><?php echo $h($plan['name']); ?><?php if ($plan['recommended']): ?><small>（迷ったらこちら）</small><?php endif; ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">こんな方へ</th>
                            <?php foreach ($sns_plans as $plan): ?>
                            <td><?php echo $h($plan['lead']); ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <tr class="sns_monthly">
                            <th scope="row">月額<small>（税別）</small></th>
                            <?php foreach ($sns_plans as $plan): ?>
                            <td><strong><?php echo number_format($plan['price']); ?></strong>円</td>
                            <?php endforeach; ?>
                        </tr>
                        <?php foreach (array_keys($sns_plans[0]['items']) as $label): ?>
                        <tr>
                            <th scope="row"><?php echo $h($label); ?></th>
                            <?php foreach ($sns_plans as $plan): ?>
                            <td><?php echo $h($plan['items'][$label]); ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p class="sns_neko_set"><strong><i class="fa-solid fa-laptop" aria-hidden="true"></i><span>ホームページと一緒なら、</span><span>毎月3,000円引き</span></strong><span><a href="service_marutto.php">まるっとお任せプラン</a>をご利用中の方、同時にお申し込みの方が対象です。</span></p>
            <div class="sns_neko_options">
                <h3><i class="fa-solid fa-plus" aria-hidden="true"></i>追加できること<small>（税別）</small></h3>
                <dl>
                    <?php foreach ($sns_options as $option): ?>
                    <div><dt><?php echo $h($option['name']); ?></dt><dd><?php echo $h($option['price']); ?></dd></div>
                    <?php endforeach; ?>
                </dl>
            </div>
            <ul class="sns_neko_terms">
                <li>料金は運用の作業に対するものです。フォロワー数や来店数を保証するものではありません。</li>
                <li>出張撮影の料金に出張費が含まれるのは、沖縄本島内です。離島・県外はご相談ください。</li>
            </ul>
        </div>
    </section>

    <!-- 5. 3つの約束 -->
    <section class="sales_neko_section sales_neko_works" aria-labelledby="sns-promise-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <h2 id="sns-promise-title"><span>安心して始めるための、</span><span>3つの約束</span></h2>
            </header>
            <ul class="sales_neko_cards sns_neko_promises">
                <?php foreach ($sns_promises as $promise): ?>
                <li class="sales_neko_card">
                    <i class="fa-solid <?php echo $h($promise['icon']); ?>" aria-hidden="true"></i>
                    <h3><?php echo $h($promise['title']); ?></h3>
                    <p><?php echo $h($promise['text']); ?></p>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- 6. ご利用の流れ -->
    <section class="sales_neko_section sales_neko_flow" aria-labelledby="sns-flow-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Flow</p>
                <h2 id="sns-flow-title">ご利用の流れ</h2>
            </header>
            <ol class="sales_neko_flow_list">
                <?php foreach ($sns_flows as $flow): ?>
                <li class="sales_neko_flow_item">
                    <span class="sales_neko_step_badge"><?php echo $h($flow['step']); ?></span>
                    <i class="fa-solid <?php echo $h($flow['icon']); ?>" aria-hidden="true"></i>
                    <h3><?php echo $h($flow['title']); ?></h3>
                    <p><?php echo $h($flow['text']); ?></p>
                </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <!-- 7. よくある質問 -->
    <section class="sales_neko_section sales_neko_faq" aria-labelledby="sns-faq-title">
        <div class="sales_neko_inner sales_neko_narrow">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Question</p>
                <h2 id="sns-faq-title">よくある質問</h2>
            </header>
            <div class="sales_neko_faq_list">
                <?php foreach ($sns_faqs as $faq): ?>
                <details class="sales_neko_faq_item">
                    <summary>
                        <span class="sales_neko_faq_q_badge" aria-hidden="true">Q</span>
                        <span class="sales_neko_faq_q_text"><?php echo $h($faq['q']); ?></span>
                        <span class="sales_neko_faq_toggle" aria-hidden="true"></span>
                    </summary>
                    <div class="sales_neko_faq_answer">
                        <span class="sales_neko_faq_a_badge" aria-hidden="true">A</span>
                        <p><?php echo $h($faq['a']); ?></p>
                    </div>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 8. お問い合わせ・無料相談 -->
    <section class="sales_neko_contact" aria-labelledby="sns-contact-title">
        <div class="sales_neko_contact_inner">
            <img class="sales_neko_contact_mascots" src="<?php echo $h($img); ?>/home-renewal/deco-contact.jpg" alt="" width="1600" height="533" loading="lazy" decoding="async">
            <div class="sales_neko_contact_box">
                <h2 id="sns-contact-title">お問い合わせ・<span>無料相談</span></h2>
                <p class="sales_neko_contact_lead">「今のインスタを見てほしい」だけでも大丈夫です。</p>
                <div class="sales_neko_contact_actions">
                    <a class="sales_neko_cta" href="contact.php">
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        <span>メールで相談する</span>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a class="sales_neko_cta sales_neko_cta_line" href="<?php echo $h($line); ?>" target="_blank" rel="noopener noreferrer" data-ga-event="line_click" data-ga-location="service_sns_contact">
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
