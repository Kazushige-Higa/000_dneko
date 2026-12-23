<?php
$page_title = '営業のネコの手（集客・営業代行｜沖縄）';
$page_seo_title = '営業のネコの手｜沖縄の集客・営業代行（デザイン・WEB・SNS・AI動画）｜デザネコ';
$page_title_exact = true;
$page_title_eng = 'Sales Support';
$page_description = '沖縄のデザイン事務所デザネコの「営業のネコの手」。電話営業ではなく、デザイン・ホームページ・SNS・AI動画を組み合わせて、売る仕組みづくりから一貫して伴走する集客・営業代行サービスです。';
$page_og_image = 'https://d-neko.com/images/profile-renewal/profile-hero-gahie-v2.png';
$page_style = '<link href="css/service-sales.css?v=' . filemtime(__DIR__ . '/css/service-sales.css') . '" rel="stylesheet">';
$page_script = '';
$hide_service_banners = true;
$hide_footer_contact = true;

$sales_worries = [
    '商品やサービスには自信があるのに、思うように売れない',
    '営業に回る人も時間も足りない',
    'チラシ・ホームページ・SNSを、それぞれ別の人に頼んでいて話がまとまらない',
    'SNSを始めたけれど、続かない。何を投稿すればいいか分からない',
    '広告を出してみたけれど、効果があったのか分からない',
    '新しいツアーや商品を出すたびに、ゼロから宣伝を考えている',
];

$sales_capabilities = [
    [
        'num' => '01',
        'title' => '売り方を一緒に考える',
        'text' => '誰に・何を・どう伝えるかを整理します。商品の強みを言葉にするところから始めます。',
    ],
    [
        'num' => '02',
        'title' => '伝わるデザインを作る',
        'text' => 'チラシ、パンフレット、提案資料など、お客様の前に出す「営業ツール」を作ります。',
    ],
    [
        'num' => '03',
        'title' => 'ホームページで受け皿を作る',
        'text' => '見た人が問い合わせや申し込みまで進める、集客用のページを作ります。',
    ],
    [
        'num' => '04',
        'title' => 'SNSで知ってもらう',
        'text' => '投稿の企画から画像・文章づくりまでお手伝いします。続けられる形を一緒に決めます。',
    ],
    [
        'num' => '05',
        'title' => 'AI動画で魅力を見せる',
        'text' => '写真だけでは伝わりにくい体験や雰囲気を、短い動画にまとめます。',
    ],
    [
        'num' => '06',
        'title' => '反応を見て、次の一手を打つ',
        'text' => '問い合わせ数やアクセスを確かめ、うまくいったことを伸ばし、そうでないことを直します。',
    ],
];

$sales_comparisons = [
    [
        'label' => '主なやり方',
        'general' => '電話・訪問で売り込む',
        'neko' => 'デザインと発信で、お客様から来てもらう',
    ],
    [
        'label' => '残るもの',
        'general' => '担当者が抜けると止まる',
        'neko' => 'チラシ・ホームページ・投稿がお店の財産として残る',
    ],
    [
        'label' => '窓口',
        'general' => '営業・制作・広告で別々',
        'neko' => '最初のご相談から公開後まで、同じ担当者が対応',
    ],
];

$sales_flows = [
    [
        'step' => 'STEP 01',
        'title' => '無料相談',
        'text' => 'いま困っていること、売りたい商品を聞かせてください',
    ],
    [
        'step' => 'STEP 02',
        'title' => 'ご提案',
        'text' => '何から手をつけるか、費用と一緒にお伝えします',
    ],
    [
        'step' => 'STEP 03',
        'title' => '制作・発信',
        'text' => 'デザイン・ホームページ・SNS・動画を形にします',
    ],
    [
        'step' => 'STEP 04',
        'title' => 'ふり返り',
        'text' => '反応を確かめて、次にやることを一緒に決めます',
    ],
];

$sales_faqs = [
    [
        'q' => '電話営業や飛び込み営業もしてもらえますか？',
        'a' => '営業のネコの手は、デザインと発信でお客様から来てもらう仕組みを作るサービスです。電話や訪問での売り込みは行っていません。',
        'open' => true,
    ],
    [
        'q' => 'チラシだけ、SNSだけでも頼めますか？',
        'a' => 'はい、できます。いちばん困っているところから始めて、必要に応じて広げていく形がおすすめです。',
        'open' => true,
    ],
    [
        'q' => '何から頼めばいいか分かりません。',
        'a' => '分からないままで大丈夫です。無料相談でお話を聞き、何から手をつけるとよいかを一緒に考えます。',
        'open' => true,
    ],
    [
        'q' => 'ホームページやSNSに詳しくなくても大丈夫ですか？',
        'a' => '大丈夫です。専門的な作業は僕が引き受けます。お客様には、商品やお店のことを教えていただければ十分です。',
        'open' => true,
    ],
    [
        'q' => '沖縄以外でも対応できますか？',
        'a' => 'はい、沖縄県全域でのご相談はもちろん、オンラインで全国から対応しています。',
        'open' => false,
    ],
    [
        'q' => '費用はどのくらいかかりますか？',
        'a' => 'ご依頼の内容や組み合わせによって変わります。無料相談でお話を伺ったうえで、優先順位とあわせて正式なお見積りをお伝えします。',
        'open' => false,
    ],
    [
        'q' => '契約期間の決まりはありますか？',
        'a' => '単発の制作から継続的な発信・改善まで、ご希望とペースに合わせてご相談のうえ決めています。詳しくは無料相談でお気軽にお尋ねください。',
        'open' => false,
    ],
];

$faq_entities = [];
foreach ($sales_faqs as $item) {
    $faq_entities[] = [
        '@type' => 'Question',
        'name' => $item['q'],
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => $item['a'],
        ],
    ];
}

$page_structured_data = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Service',
            'name' => '営業のネコの手（集客・営業代行｜沖縄）',
            'description' => $page_description,
            'provider' => [
                '@type' => 'LocalBusiness',
                'name' => 'デザネコ',
                'url' => 'https://d-neko.com/',
            ],
            'areaServed' => [
                '@type' => 'AdministrativeArea',
                'name' => '沖縄県',
            ],
            'url' => 'https://d-neko.com/service_sales.php',
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => $faq_entities,
        ],
    ],
];
?>
<?php include_once './header.php'; ?>

<main class="sales_neko_page">
    <!-- 1. ファーストビュー -->
    <section class="sales_neko_hero" aria-labelledby="sales-hero-title">
        <div class="sales_neko_hero_bg" aria-hidden="true"></div>
        <div class="sales_neko_inner sales_neko_hero_inner">
            <div class="sales_neko_hero_copy">
                <p class="sales_neko_badge">集客・営業代行｜沖縄</p>
                <p class="sales_neko_service_name">営業のネコの手</p>
                <h1 id="sales-hero-title">売る仕組みづくりから、<br>まるごとお任せください。</h1>
                <p class="sales_neko_hero_lead">
                    いい商品があるのに、知ってもらえない。<br>
                    発信したいのに、手が回らない。<br>
                    デザネコは、デザイン・ホームページ・SNS・AI動画を組み合わせて、<br class="sales_neko_pc">
                    お客様のほうから「お願いしたい」と言ってもらえる流れを作ります。
                </p>
                <div class="sales_neko_hero_actions">
                    <a class="sales_neko_cta" href="contact.php">
                        <span>まずは無料で相談する</span>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="sales_neko_hero_sp_visual">
                <img src="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>/profile-renewal/profile-hero-gahie-v2-mobile.webp" alt="デザネコ代表ガーヒーと、もじゃねこ・くるるが沖縄の海を背景にデスクでサポートする様子" width="1200" height="900" loading="eager" decoding="async">
            </div>
        </div>
    </section>

    <!-- 2. こんなことでお悩みではありませんか？ -->
    <section class="sales_neko_section sales_neko_worries" aria-labelledby="sales-worries-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Worries</p>
                <h2 id="sales-worries-title">こんなことでお悩みではありませんか？</h2>
            </header>
            <ul class="sales_neko_worry_grid">
                <?php foreach ($sales_worries as $worry): ?>
                <li>
                    <span class="sales_neko_check" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                    <span><?php echo htmlspecialchars($worry, ENT_QUOTES, 'UTF-8'); ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
            <p class="sales_neko_worries_closing">
                ひとつでも当てはまったら、<strong>営業のネコの手</strong>の出番です。
            </p>
        </div>
    </section>

    <!-- 3. 僕が解決します -->
    <section class="sales_neko_section sales_neko_solution" aria-labelledby="sales-solution-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Solution</p>
                <h2 id="sales-solution-title">僕が解決します</h2>
            </header>

            <div class="sales_neko_intro_card">
                <figure class="sales_neko_intro_visual">
                    <img src="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>/profile-renewal/work-scenes/meeting-v1.webp" alt="お客様とチラシやホームページ案を広げながら相談している様子" width="900" height="1125" loading="lazy" decoding="async">
                </figure>
                <div class="sales_neko_intro_text">
                    <p>僕はデザインの仕事を20年続けてきました。</p>
                    <p>チラシやホームページは「作って終わり」ではなく、売上につながって初めて意味があると考えています。</p>
                    <p>営業のネコの手では、見せ方を考えるところから、お客様の反応を見て次の手を打つところまで、社外の営業担当として一緒に走ります。</p>
                </div>
            </div>

            <div class="sales_neko_subblock">
                <h3 class="sales_neko_subheading">営業のネコの手でできること</h3>
                <ol class="sales_neko_cards">
                    <?php foreach ($sales_capabilities as $cap): ?>
                    <li class="sales_neko_card">
                        <div class="sales_neko_card_head">
                            <span class="sales_neko_card_num"><?php echo htmlspecialchars($cap['num'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <h4><?php echo htmlspecialchars($cap['title'], ENT_QUOTES, 'UTF-8'); ?></h4>
                        </div>
                        <p><?php echo htmlspecialchars($cap['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </li>
                    <?php endforeach; ?>
                </ol>
            </div>

            <div class="sales_neko_subblock">
                <h3 class="sales_neko_subheading">一般的な営業代行との違い</h3>
                <div class="sales_neko_table_wrap" tabindex="0" aria-label="一般的な営業代行と営業のネコの手の比較表">
                    <table class="sales_neko_compare">
                        <thead>
                            <tr>
                                <th scope="col"><span class="sales_neko_sr_only">項目</span></th>
                                <th scope="col" class="is_general">一般的な営業代行</th>
                                <th scope="col" class="is_neko">営業のネコの手</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sales_comparisons as $row): ?>
                            <tr>
                                <th scope="row"><?php echo htmlspecialchars($row['label'], ENT_QUOTES, 'UTF-8'); ?></th>
                                <td class="is_general"><?php echo htmlspecialchars($row['general'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="is_neko"><?php echo htmlspecialchars($row['neko'], ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. ご依頼の流れ -->
    <section class="sales_neko_section sales_neko_flow" aria-labelledby="sales-flow-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Flow</p>
                <h2 id="sales-flow-title">ご依頼の流れ</h2>
            </header>
            <ol class="sales_neko_flow_list">
                <?php foreach ($sales_flows as $flow): ?>
                <li class="sales_neko_flow_item">
                    <span class="sales_neko_step_badge"><?php echo htmlspecialchars($flow['step'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <h3><?php echo htmlspecialchars($flow['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?php echo htmlspecialchars($flow['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <!-- 5. 実績 -->
    <section class="sales_neko_section sales_neko_works" aria-labelledby="sales-works-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Works</p>
                <h2 id="sales-works-title">実績</h2>
            </header>

            <article class="sales_neko_work_feature">
                <div class="sales_neko_work_thumb">
                    <a href="https://yukyu-okinawa.com/" target="_blank" rel="noopener noreferrer" aria-label="悠久の旅 沖縄のホームページを開く（新しいタブ）">
                        <img src="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>/web_design/yukyu-okinawa.com.webp" alt="旅行代理店 悠久の旅 沖縄のホームページ制作実績" width="1280" height="800" loading="lazy" decoding="async">
                    </a>
                </div>
                <div class="sales_neko_work_body">
                    <p class="sales_neko_work_tag">旅行代理店</p>
                    <h3>旅行代理店「悠久の旅 沖縄」さま</h3>
                    <p class="sales_neko_work_role">
                        <strong>お任せいただいていること：</strong>PR、デザインとWEBを活かした集客と売上アップ
                    </p>
                    <div class="sales_neko_work_done">
                        <h4>やったこと</h4>
                        <ul>
                            <li>ツアーの魅力を伝えるチラシ制作</li>
                            <li>ホームページ制作</li>
                        </ul>
                    </div>
                    <div class="sales_neko_work_result">
                        <h4>結果</h4>
                        <ul>
                            <li>チラシをお見せしたお客様が、その場でご契約</li>
                            <li>旅行も好評で、第2弾のご依頼へ</li>
                        </ul>
                    </div>
                </div>
            </article>

            <div class="sales_neko_work_other">
                <h3>その他の集客支援</h3>
                <p>集客に困っている方へ、デザイン・WEB・SNS・AI動画制作を使った支援をしています。</p>
                <ul class="sales_neko_skill_tags" aria-label="支援分野">
                    <li>デザイン制作</li>
                    <li>ホームページ制作</li>
                    <li>SNS運用支援</li>
                    <li>AI動画制作</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- 6. 喜びの声 -->
    <section class="sales_neko_section sales_neko_voice" aria-labelledby="sales-voice-title">
        <div class="sales_neko_inner">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Voice</p>
                <h2 id="sales-voice-title">喜びの声</h2>
            </header>

            <article class="sales_neko_voice_card">
                <div class="sales_neko_voice_profile">
                    <img src="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>/voice-yukyunotabi-ura.jpg" alt="旅行代理店 悠久の旅 沖縄 代表 宇良さま" width="480" height="480" loading="lazy" decoding="async">
                    <p class="sales_neko_voice_name">悠久の旅 沖縄<br><strong>代表 宇良さま</strong></p>
                </div>
                <div class="sales_neko_voice_body">
                    <h3>“本能にぶっ刺さるチラシ”で受注！ホームページでさらに魅力を発信中！</h3>
                    <p>「沖縄2泊3日の旅」の魅力を伝えるため、「本能にぶっ刺さるデザインを」とオーダーしました。</p>
                    <p>完成したチラシは、文字通り本能を揺さぶる圧倒的なクオリティ！お客様にお見せすると即決でご契約となり、旅行自体も大好評でした。</p>
                    <p>さらに第2弾の受注へと展開しました。ホームページと印刷物を一貫して任せられるので、ブランドに統一感を持たせられることの大きな力を実感しています！</p>
                </div>
            </article>
        </div>
    </section>

    <!-- 7. よくある質問 -->
    <section class="sales_neko_section sales_neko_faq" aria-labelledby="sales-faq-title">
        <div class="sales_neko_inner sales_neko_narrow">
            <header class="sales_neko_heading">
                <p class="sales_neko_en" aria-hidden="true">Question</p>
                <h2 id="sales-faq-title">よくある質問</h2>
            </header>

            <div class="sales_neko_faq_list">
                <?php foreach ($sales_faqs as $faq): ?>
                <details class="sales_neko_faq_item"<?php echo !empty($faq['open']) ? ' open' : ''; ?>>
                    <summary>
                        <span class="sales_neko_faq_q_badge" aria-hidden="true">Q</span>
                        <span class="sales_neko_faq_q_text"><?php echo htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="sales_neko_faq_toggle" aria-hidden="true"></span>
                    </summary>
                    <div class="sales_neko_faq_answer">
                        <span class="sales_neko_faq_a_badge" aria-hidden="true">A</span>
                        <p><?php echo htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 8. お問い合わせ・無料相談 -->
    <section class="sales_neko_contact" aria-labelledby="sales-contact-title">
        <div class="sales_neko_contact_inner">
            <img class="sales_neko_contact_mascots" src="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>/home-renewal/deco-contact.jpg" alt="" width="1600" height="533" loading="lazy" decoding="async">
            <div class="sales_neko_contact_box">
                <p class="sales_neko_contact_lead">お気軽にご相談ください。</p>
                <h2 id="sales-contact-title">お問い合わせ・<span>無料相談</span></h2>
                <div class="sales_neko_contact_actions">
                    <a class="sales_neko_cta" href="contact.php">
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        <span>メールで相談する</span>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a class="sales_neko_cta sales_neko_cta_line" href="<?php echo htmlspecialchars($line, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-ga-event="line_click" data-ga-location="service_sales_contact">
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
