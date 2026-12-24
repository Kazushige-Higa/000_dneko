<?php
$page_title = "ホームページ制作サービス";
$page_title_eng = "Service blog";
$page_seo_title = "沖縄のホームページ制作・リニューアル｜中小企業・個人事業主向けの料金と実績";
$page_description = "沖縄県宜野湾市のデザネコが、中小企業や個人事業主のホームページを制作。取材や撮影、文章作成から公開後の更新までお手伝いします。月額9,800円のプランは制作費0円、初回契約手数料5,000円（いずれも税別）。制作実績と料金を比較できます。";
$page_head = '<link rel="preload" as="image" href="images/07.webp" fetchpriority="high">';
$page_script = '';
$footer_contact_variant = 'website_diagnosis';
$page_structured_data = [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'ホームページ制作・運用サポート',
    'description' => $page_description,
    'provider' => ['@id' => 'https://d-neko.com/#business', '@type' => 'LocalBusiness', 'name' => 'デザネコ', 'url' => 'https://d-neko.com/'],
    'areaServed' => ['@type' => 'AdministrativeArea', 'name' => '沖縄県'],
    'offers' => [
        '@type' => 'Offer',
        'url' => 'https://d-neko.com/service_blog.php#web-price',
        'name' => 'サポートプラン（月額・税別）',
        'price' => '9800',
        'priceCurrency' => 'JPY',
        'description' => 'ホームページ制作費0円、月額9,800円、初回契約手数料5,000円のサポートプラン（税別）。最低契約期間はなく、解約金もかかりません。',
    ],
];
?>
<?php include_once './header.php'; ?>

<!-- ホームページ制作サービス -->
<div class='overflow'>

    <section>
        <div class="slider_fullslider_wrap curve">
            <h1 class="puton tcenter center line_height_10 shadow">
                <span class="act01 txt_split type_up fs_120 fs_sp50 line_height_14 tcenter white bold shadow font_kiwi">
                    はじめてでも安心の
                </span>
                <br>
                <span class="act02 txt_split type_up fs_120 fs_sp50 line_height_14 tcenter white bold shadow font_kiwi">
                    ホームページ制作
                </span>
                <br>
                <span class="act03 blur fs_40 fs_sp20 line_height_14 tcenter white bold shadow font_kiwi">ずっと育てる、あなたのホームページにネコの手を</span>
            </h1>
            <ul class="slider_fullslider">
                <li class="slide active"><img src='<?php echo $img; ?>/07.webp' alt='' width="1820" height="1024" fetchpriority="high" loading="eager"></li>
                <li class="slide"><img src='<?php echo $img; ?>/10.webp' alt='' loading='lazy' fetchpriority='low'></li>
                <li class="slide"><img src='<?php echo $img; ?>/08.webp' alt='' loading='lazy' fetchpriority='low'></li>
                <li class="slide"><img src='<?php echo $img; ?>/09.webp' alt='' loading='lazy' fetchpriority='low'></li>
            </ul>
        </div>
    </section>

    <section class="web-guide" aria-labelledby="web-guide-title">
        <h2 id="web-guide-title">沖縄でホームページを作ると、<wbr>いくらかかる？</h2>
        <p>宜野湾市のデザネコでは、沖縄の中小企業や個人事業主の方に、公開後の更新を誰がするかに合わせてプランをご案内しています。</p>
        <div class="web-guide-options">
            <div>
                <h3>公開後の更新も頼みたい方</h3>
                <p>制作費0円、月額<strong>9,800円</strong>。6ページの制作に、取材・撮影、文章作成、サーバー・ドメイン代、公開後の修正も含みます。最低契約期間はなく、解約金もかかりません。</p>
            </div>
            <div>
                <h3>自分で更新したい方</h3>
                <p>作りきりプランは6ページで<strong>180,000円</strong>。修正は3回まで。サーバー・ドメイン代は別途かかります。</p>
            </div>
        </div>
        <p>どちらも初回契約手数料が別途5,000円かかります。表示価格はすべて税別です。制作期間の目安は通常2〜3週間です。</p>
        <a href="#web-price" data-ga-event="web_price_click" data-ga-location="service_guide">追加ページの費用や各プランの違いを見る</a>
    </section>
    <section>
        <div>
            <div class='space_3 space_sp4'></div>
            <div class="tcenter b_m5">
                <img width="80px" src='<?php echo $img; ?>/favicon.png' alt='イメージ画像' loading='lazy'>
            </div>
            <h2 class="tcenter line_height_20 tcenter">
                <span class="base_color fs_30 eng act txt_split type_popup">Dezaneko will help you
                </span>
                <br>
                <span class="fs_30 fs_sp24 black tcenter act blur">
                    <b class="font_kiwi">
                        あなたの想いを、カタチに。<br>
                        あなたのホームページに、デザネコのネコの手を
                    </b>
                </span>
            </h2>

            <div class="mbox act set">
                <div class="sbox bold act blur">

                    <div class="tcenter">
                        <p>
                            <span class="blue">ホームページを始めたいけど、どこから手をつければいいのかわからない。</span><br>
                            <span class="blue">デザインも設定も難しそうで、途中で挫折しそう…。</span>
                        </p>
                        <p>
                            そんなあなたに寄り添う、<br>
                            <span class="underline_y">ホームページづくりと運営サポートのネコの手が「デザネコ」</span>です。
                        </p>
                    </div>
                </div>
            </div>
            <div class='space_3 space_sp4'></div>
        </div>
    </section>

    <section class="web-guide web-case" aria-labelledby="web-case-title">
        <h2 id="web-case-title">初めてのお客さんが、お店に入る前に知りたいことは？</h2>
        <p>浦添市屋富祖の「やふそ屋台村 ちょうちん横丁」さんの場合は、「屋台村って、外だと暑くない？」という疑問もそのひとつ。そこで、ホームページを開いてすぐの場所に「屋内で涼しい！」と載せました。</p>
        <a href="entry.php?type=works&amp;eid=hx2b-tu75" data-ga-event="service_case_click" data-ga-location="web_case">5つの屋台の魅力をどう伝えたか、制作実績を見る</a>
        <a href="works_archive.php" data-ga-event="web_works_click" data-ga-location="web_case">ほかのホームページ制作実績も見る</a>
    </section>

    <section aria-labelledby="service-diagnosis-title">
        <div class="service_diagnosis_cta">
            <div class="single">
                <p class="service_diagnosis_cta_label">まずは、売り込みではなく状況整理から</p>
                <h2 id="service-diagnosis-title">あなたのお店に必要なホームページを<br class="pconly">無料で一緒に整理します</h2>
                <p>ホームページがある方は改善点を、まだない方は載せるべき内容を確認します。</p>
                <div class="service_diagnosis_cta_actions">
                    <a href="contact.php?consultation=website-diagnosis" data-ga-event="free_diagnosis_click" data-ga-location="service_top">無料ホームページ診断を相談する</a>
                    <a href="<?php echo htmlspecialchars($line, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-ga-event="line_click" data-ga-location="service_top"><i class="fa-brands fa-line" aria-hidden="true"></i>LINEで相談する</a>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class='bg_base11 reversal'>
            <div class='single02'>
                <div class='flexbox'>
                    <div class='width_5 width_sp10 act blur'>
                        <img class="radius" src='<?php echo $img; ?>/top_img01.webp' alt='イメージ画像' loading='lazy'>
                    </div>
                    <div class='width_4 width_sp10 p10 act inup'>
                        <div class='sp_box'>
                            <h3>
                                <span class='bold base_color border_bottom fs_35 fs_sp30 font_kiwi'>
                                    あなたらしいホームページをデザイン
                                </span>
                            </h3>
                            <div class='space_2 space_sp1'></div>

                            <div class="tjustify bold">
                                <p>
                                    「デザネコ」は、案件の目的や更新方法に合わせてWordPressやmicroCMSなど適した仕組みを選び、オリジナルデザインのホームページ制作と定期的なサポート・メンテナンスをセットでご提供しています。<br>
                                    デザインにも中身にもこだわった、 <span class="base_color">【あなたらしいホームページ】</span> を一緒に育てていきます。
                                </p>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section>
        <div class='bg_base11'>
            <div class='single02'>
                <div class='flexbox reversal'>
                    <div class='width_5 width_sp10 act blur'>
                        <img class="radius" src='<?php echo $img; ?>/top_img05.webp' alt='イメージ画像' loading='lazy'>
                    </div>
                    <div class='width_4 width_sp10 p10 act inup'>
                        <div class='sp_box'>
                            <h3>
                                <span class='bold base_color border_bottom fs_35 fs_sp30 font_kiwi'>
                                    修正・相談まるごとお手伝い
                                </span>
                            </h3>
                            <div class='space_2 space_sp1'></div>

                            <div class="tjustify bold">
                                <p>
                                    ホームページは「作って終わり」ではありません。<br>
                                    続けることで価値が生まれ、あなたの言葉が誰かの役に立つ場所になります。<br>デザネコは<span class="underline_y">更新・修正・相談まで、まるごとお手伝い。</span>するので安心です。困ったとき、ちょっとだけ「ネコの手」が欲しいなと思ったら、いつでも頼ってください。
                                </p>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section>
        <div class="bg_base">
            <div class="single02">
                <div class="tcenter b_m5">
                    <img width="80px" src='<?php echo $img; ?>/favicon.png' alt='イメージ画像' loading='lazy'>
                </div>
                <h2 class="tcenter line_height_20 tcenter">
                    <span class="base_color fs_30 eng act txt_split type_popup">Achievements
                    </span>
                    <br>
                    <span class="fs_30 fs_sp30 black tcenter act blur">
                        <b class="font_kiwi">
                            テンプレートは使いません。<br>
                            丁寧にお聞きして完成したオリジナルデザイン
                        </b>
                    </span>
                </h2>


                <div class="gallery_slider radius set4 left act blur">
                    <ul>
                        <li><img src="<?php echo $img; ?>/blog01.webp" alt="" loading="lazy" decoding="async"></li>
                        <li><img src="<?php echo $img; ?>/blog02.webp" alt="" loading="lazy" decoding="async"></li>
                        <li><img src="<?php echo $img; ?>/blog03.webp" alt="" loading="lazy" decoding="async"></li>
                        <li><img src="<?php echo $img; ?>/blog04.webp" alt="" loading="lazy" decoding="async"></li>
                    </ul>
                    <ul>
                        <li><img src="<?php echo $img; ?>/blog01.webp" alt="" loading="lazy" decoding="async"></li>
                        <li><img src="<?php echo $img; ?>/blog02.webp" alt="" loading="lazy" decoding="async"></li>
                        <li><img src="<?php echo $img; ?>/blog03.webp" alt="" loading="lazy" decoding="async"></li>
                        <li><img src="<?php echo $img; ?>/blog04.webp" alt="" loading="lazy" decoding="async"></li>
                    </ul>
                </div>
                <div class='space_3 space_sp1'></div>
                <div class="mbox radius bg_white">
                    <h2 class="tcenter line_height_20 tcenter">
                        <span class="base_color fs_30 eng act txt_split type_popup">Design service
                        </span>
                    </h2>
                    <p class="tcenter act blur">音楽教室からカフェ、飲食店など<br>
                        様々な業種の方からご利用いただいています。</p>
                    <div class='space_3 space_sp1'></div>
                    <div class="tcenter act blur">
                        <img src='<?php echo $img; ?>/design_support.webp' alt='イメージ画像' loading='lazy'>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="web-price">
        <div class="bg_f2">
            <div class="single">
                <div class="tcenter b_m5">
                    <img width="80px" src='<?php echo $img; ?>/favicon.png' alt='イメージ画像' loading='lazy'>
                </div>
                <h2 class="tcenter line_height_20 tcenter">
                    <span class="base_color fs_30 eng act txt_split type_popup">Price list
                    </span>
                    <br>
                    <span class="fs_30 fs_sp30 black tcenter act blur">
                        <b class="font_kiwi">
                            サーバーやドメイン代も全て込み。<br>
                            <span class="base_color">安心の定額サポートプランがオススメ。</span>
                        </b>
                    </span>
                </h2>
                <div class='space_3 space_sp3'></div>

                <ul class="grid set3 tablet2">
                    <li class="mbox bg_white radius overflow_none">
                        <div>
                            <div>
                                <h4 class='ttl tcenter base_color'>
                                    <span class='fs_30 fs_sp40 blue font_notob'>作りきりプラン</span>
                                </h4>
                                <p class="h_m5 tcenter">ご自身で対応したい方向け<br>
                                    作りきりプラン</p>

                                <p class="tcenter a_end line_height_10 blue font_kiwi">
                                    <span class="fs_35 fs_sp20 bold font_notob">￥</span>
                                    <span class="fs_50 fs_sp45 font_notob">180,000</span>
                                    <span class="fs_14 fs_sp12 bold font_notob tleft line_height_14">
                                        売切/一式
                                    </span>
                                </p>

                                <div class='space_3 space_sp3'></div>
                                <div class="p5 bg_yellow radius">
                                    <ul class="list_check">
                                        <li>サーバー・ドメイン費別途</li>
                                        <li>6ページ制作</li>
                                        <li>TOPページアニメーション</li>
                                        <li>フォト・イメージスライドショー</li>
                                        <li>Youtube等・動画設置</li>
                                        <li>SNS連携機能</li>
                                        <li>ホームページ機能</li>
                                        <li>修正変更 3回まで</li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                    </li>
                    <li class="mbox bg_white radius overflow_none shadow">
                        <div>
                            <div class="puton t-1 l-1 fuwafuwa">
                                <img width="80px" src="<?php echo $img; ?>/osusume.webp" alt="オススメ">
                            </div>
                            <div>
                                <h4 class='ttl tcenter base_color'>
                                    <span class='fs_30 fs_sp40 base_color font_notob'>サポートプラン</span>
                                </h4>
                                <p class="h_m5 tcenter">ホームページの管理をお任せ！<br>
                                    サーバー・ドメイン費込みの定額プラン</p>

                                <p class="tcenter a_end line_height_10 base_color font_kiwi">
                                    <span class="fs_35 fs_sp20 bold font_notob">￥</span>
                                    <span class="fs_50 fs_sp45 font_notob">9,800</span>
                                    <span class="fs_14 fs_sp12 bold font_notob tleft line_height_14">
                                        月契約
                                    </span>
                                </p>
                                <div class='space_3 space_sp3'></div>
                                <div class="p5 bg_yellow radius">
                                    <ul class="list_check">
                                        <li>最低契約期間なし・解約金なし</li>
                                        <li>サーバー・ドメイン費込み</li>
                                        <li>6ページ制作</li>
                                        <li>お問い合わせフォーム機能</li>
                                        <li>TOPページアニメーション</li>
                                        <li>フォト・イメージスライドショー</li>
                                        <li>Youtube等・動画設置</li>
                                        <li>SNS連携機能</li>
                                        <li>ホームページ機能</li>
                                        <li>Google Map(MEO)サポート</li>
                                        <li>各種印刷物の相談サポート</li>
                                        <li>デザインの追加修正いつでもOK!</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="mbox bg_white radius overflow_none">
                        <div>
                            <div>
                                <h4 class='ttl tcenter gold font_notob'>
                                    <span class='fs_30 fs_sp40'>カートシステムプラン</span>
                                </h4>
                                <p class="h_m5 tcenter">ショッピングカート機能付きなど<br>
                                    複雑なシステム開発が必要な方向け</p>

                                <p class="tcenter a_end line_height_10 gold font_kiwi">
                                    <span class="fs_35 fs_sp20 bold font_notob">￥</span>
                                    <span class="fs_50 fs_sp45 font_notob">400,000</span>
                                    <span class="fs_14 fs_sp12 bold font_notob tleft line_height_14">
                                        売切/一式
                                    </span>
                                </p>
                                <div class='space_3 space_sp3'></div>
                                <div class="p5 bg_yellow radius">
                                    <ul class="list_check">
                                        <li>サーバー・ドメイン費別途</li>
                                        <li>12ページ制作</li>
                                        <li>TOPページアニメーション</li>
                                        <li>フォト・イメージスライドショー</li>
                                        <li>Youtube等・動画設置</li>
                                        <li>SNS連携機能</li>
                                        <li>ホームページ機能</li>
                                        <li>修正変更 3回まで</li>
                                        <li>ショッピングカート機能</li>
                                        <li>クレジット決済システム</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>

                <div class='space_3 space_sp1'></div>
                <div class="mbox bg_white radius">
                    <ul class='list_disc'>
                        <li>※全てのプランで、初回契約手数料5,000円が別途発生します。価格は全て税別です。</li>
                        <li>※追加ページは別途費用が発生いたします。(月額1,000円～ 売切10,000円～)</li>
                    </ul>
                </div>


            </div>
        </div>
    </section>

    <section>
        <div class="bg_white">
            <div class='single'>
                <div>
                    <div class="tcenter b_m5">
                        <img width="80px" src='<?php echo $img; ?>/favicon.png' alt='イメージ画像' loading='lazy'>
                    </div>
                    <h2 class="line_height_14 tcenter">
                        <span class="eng base_color fs_40 act txt_split type_popup">Recommended
                        </span><br>
                        <span class="fs_40 fs_sp30 act blur font_kiwi">
                            こんな方におすすめ
                        </span>
                    </h2>
                    <div class='space_3 space_sp3'></div>
                    <ul class="voice grid set2 gap1">

                        <li>
                            <div class="figure">
                                <img src="<?php echo $img; ?>/w01.webp" alt="" loading="lazy">
                            </div>
                            <div class="speech act inleft">
                                <p class="fs_size_m">何かあったときにすぐ相談できる、身近なサポートがほしい⋯</p>
                            </div>
                        </li>
                        <li>
                            <div class="figure">
                                <img src="<?php echo $img; ?>/w02.webp" alt="" loading="lazy">
                            </div>
                            <div class="speech act inleft">
                                <p class="fs_size_m">WordPressに興味はあるけど、操作や設定に自信がない⋯</p>
                            </div>
                        </li>
                        <li>
                            <div class="figure">
                                <img src="<?php echo $img; ?>/w03.webp" alt="" loading="lazy">
                            </div>
                            <div class="speech act inleft">
                                <p class="fs_size_m">ホームページを始めたいけど、何から始めたらいいかわからない⋯</p>
                            </div>
                        </li>
                        <li>
                            <div class="figure">
                                <img src="<?php echo $img; ?>/w04.webp" alt="" loading="lazy">
                            </div>
                            <div class="speech act inleft">
                                <p class="fs_size_m">副業・アフィリエイト・ライフスタイル発信など、目的に合ったホームページを育てたい⋯</p>
                            </div>
                        </li>
                        <li>
                            <div class="figure">
                                <img src="<?php echo $img; ?>/w05.webp" alt="" loading="lazy">
                            </div>
                            <div class="speech act inleft">
                                <p class="fs_size_m">ホームページを作ったはいいけど、更新やメンテナンスが続かず放置してしまった⋯</p>
                            </div>
                        </li>
                        <li>
                            <div class="figure">
                                <img src="<?php echo $img; ?>/w06.webp" alt="" loading="lazy">
                            </div>
                            <div class="speech act inleft">
                                <p class="fs_size_m"> “テンプレートっぽくない”デザインで、他と差をつけたい⋯</p>
                            </div>
                        </li>
                        <li>
                            <div class="figure">
                                <img src="<?php echo $img; ?>/w07.webp" alt="" loading="lazy">
                            </div>
                            <div class="speech act inleft">
                                <p class="fs_size_m">小さなお店や教室の情報発信に、手作り感のあるホームページを使いたい⋯</p>
                            </div>
                        </li>
                        <li>
                            <div class="figure">
                                <img src="<?php echo $img; ?>/w08.webp" alt="" loading="lazy">
                            </div>
                            <div class="speech act inleft">
                                <p class="fs_size_m">ネコの手も借りたい忙しさだけど、ちゃんとしたホームページを運営したい⋯</p>
                            </div>
                        </li>

                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class='bg_base'>
            <div class='single02'>
                <div class='mbox '>
                    <div class="tcenter b_m5">
                        <img width="80px" src='<?php echo $img; ?>/favicon.png' alt='イメージ画像' loading='lazy'>
                    </div>
                    <h2 class="line_height_14 tcenter">
                        <span class="eng base_color fs_40 act txt_split type_popup">Voice
                        </span><br>
                        <span class="fs_40 fs_sp30 act blur font_kiwi">
                            お客様からのうれしい声
                        </span>
                    </h2>
                    <div class='space_3 space_sp3'></div>
                    <ul class="grid2 voice_box">
                        <li class="b_m20 radius">
                            <div class='mbox bg_white'>
                                <div class='flexbox gap3'>
                                    <div class="width_3 width_sp10">
                                        <div class="picture">
                                            <img src='<?php echo $img; ?>/voice01.webp' alt='イメージ画像' loading='lazy'>
                                        </div>
                                    </div>
                                    <div class='width_7 width_sp10 act inup'>
                                        <p class="bold b_m10 fs_30 fs_sp22">
                                            <span class="base_color border_bottom">サロンオーナー／Nさん</span><br>
                                        </p>

                                        <dl class="dl_list radius b_m10">
                                            <dt>年齢</dt>
                                            <dd>40代</dd>
                                            <dt>地域</dt>
                                            <dd>沖縄・読谷</dd>
                                        </dl>

                                        <div class="memo">
                                            <p>
                                                ホームページを作りたいけど、パソコンは正直苦手で…と不安ばかりでした。でもデザネコさんが、ドメインの取得から投稿のやり方まで丁寧にサポートしてくれて、安心して始めることができました。<br>
                                                サロンの雰囲気に合わせて優しい色味でデザインしてもらえて、見るたびに嬉しくなります。今ではホームページ経由で新規のお客様からのご予約も入るようになりました！
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="b_m20 radius">
                            <div class='mbox bg_white b_m20'>
                                <div class='flexbox gap3'>
                                    <div class="width_3 width_sp10">
                                        <div class="picture">
                                            <img src='<?php echo $img; ?>/voice02.webp' alt='イメージ画像' loading='lazy'>
                                        </div>
                                    </div>
                                    <div class='width_7 width_sp10 act inup'>
                                        <p class="bold b_m10 fs_30 fs_sp22">
                                            <span class="base_color border_bottom">ハンドメイド作家／Aさん</span><br>
                                        </p>

                                        <dl class="dl_list radius b_m10">
                                            <dt>年齢</dt>
                                            <dd>30代</dd>
                                            <dt>地域</dt>
                                            <dd>沖縄・那覇</dd>
                                        </dl>

                                        <div class="memo">
                                            <p>
                                                もともとSNSだけで販売していたのですが、もっと丁寧に作品を紹介できる場所がほしくて、ホームページを作ることに。デザネコさんは、“世界観づくり”の部分から一緒に考えてくれて、とても心強かったです。
                                                更新もお願いできるので、私は作品づくりに集中できるのが嬉しいポイント。ホームページが“もうひとりの私”みたいに育っていく感じがして楽しいです。
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="b_m20 radius">
                            <div class='mbox bg_white b_m20'>
                                <div class='flexbox gap3'>
                                    <div class="width_3 width_sp10">
                                        <div class="picture">
                                            <img src='<?php echo $img; ?>/voice03.webp' alt='イメージ画像' loading='lazy'>
                                        </div>
                                    </div>
                                    <div class='width_7 width_sp10 act inup'>
                                        <p class="bold b_m10 fs_30 fs_sp22">
                                            <span class="base_color border_bottom">カフェ経営／Dさん／Aさん</span><br>
                                        </p>

                                        <dl class="dl_list radius b_m10">
                                            <dt>年齢</dt>
                                            <dd>50代</dd>
                                            <dt>地域</dt>
                                            <dd>沖縄・宜野湾</dd>
                                        </dl>

                                        <div class="memo">
                                            <p>
                                                お店のホームページを立ち上げたものの、放置状態に…。更新のたびに誰かに頼むのも面倒だったのですが、デザネコさんは“やさしく見守ってくれる相棒”のような存在で、必要な時に手を貸してくれるのがありがたいです。<br>
                                                デザインも可愛くて、お客様から“お店の雰囲気が伝わってくるね”と言ってもらえるようになりました。
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="bg_white">
            <div class="single03">
                <div class="mbox bg_white bc_base radius">
                    <div class="tcenter b_m5">
                        <img width="80px" src='<?php echo $img; ?>/favicon.png' alt='イメージ画像' loading='lazy'>
                    </div>
                    <h2 class="line_height_14 tcenter">
                        <span class="eng base_color fs_40 act txt_split type_popup">Question
                        </span><br>
                        <span class="fs_40 fs_sp30 act blur font_kiwi">
                            よくあるご質問
                        </span>
                    </h2>
                    <div class='space_3 space_sp1'></div>

                    <div class="sbox act blur">
                        <dl class='accordion'>
                            <dt class='open'>サポートプランに最低契約期間や解約金はありますか？</dt>
                            <dd class='panel'>
                                <div class='inner'>
                                    <p>月額9,800円（税別）のサポートプランに最低契約期間はありません。解約金もかかりません。解約後のホームページと、制作時に撮影した写真のデータは、原則お渡ししていません。</p>
                                </div>
                            </dd>
                            <dt class='open'>今あるホームページをリニューアルできますか？</dt>
                            <dd class='panel'>
                                <div class='inner'>
                                    <p>はい。<a href="contact.php?consultation=website-diagnosis" data-ga-event="free_diagnosis_click" data-ga-location="renewal_faq">無料ホームページ診断</a>で今のサイトを拝見します。「料金表が見つけにくい」「スマホから予約しづらい」など、気になるところを教えてください。どこを残して、どこを変えるとよいか、一緒に整理します。</p>
                                </div>
                            </dd>
                            <dt class='open'>WordPressって何ですか？よくわからないのですが、大丈夫でしょうか？</dt>
                            <dd class='panel'>
                                <div class='inner'>
                                    <p>はい、大丈夫です！<br>
                                        WordPressはホームページを更新・管理するための仕組み（システム）の一つです。デザネコではWordPressに限らず、更新頻度や運用体制に合わせて適した仕組みをご提案します。<br>
                                        サーバー契約やドメイン取得のサポートから、初期設定・使い方のレクチャーまで丁寧に対応しますので、初心者の方でも安心してスタートできます。</p>
                                </div>
                            </dd>
                            <dt class='open'>ホームページを作るのは初めてです。パソコンもあまり得意ではないのですが、大丈夫ですか？</dt>
                            <dd class='panel'>
                                <div class='inner'>
                                    <p>もちろん大丈夫です！<br>
                                        専門的な操作や難しい設定は、こちらで代行いたします。ホームページ記事の書き方や画像の入れ方など、基本的な使い方もわかりやすくサポートいたしますので、パソコンが苦手な方でも安心してご利用いただけます。</p>
                                </div>
                            </dd>
                            <dt class='open'>サーバーやドメインの取得がよくわかりません。代行してもらえますか？</dt>
                            <dd class='panel'>
                                <div class='inner'>
                                    <p>はい、取得代行や手続きも全てコミコミです。<br>
                                        お客様のご希望を伺いながら、最適なプランをご提案します。</p>
                                </div>
                            </dd>
                            <dt class='open'>オリジナルデザインって、どこまでやってもらえるんですか？</dt>
                            <dd class='panel'>
                                <div class='inner'>
                                    <p>どのようなデザインにしたいのか？色味や写真のイメージ、そのほか雰囲気などなどをお聞きします。ご希望に応じて、ホームページの全体的なデザイン（配色・ロゴ・レイアウトなど）をカスタマイズ可能です。<br>
                                        「テンプレートっぽくない、自分だけのホームページにしたい」という方にぴったりです。</p>
                                </div>
                            </dd>
                            <dt class='open'>デザインの更新や修正もお願いできますか？</dt>
                            <dd class='panel'>
                                <div class='inner'>
                                    <p> はい、月額プランには更新・修正サポートが含まれています。<br>
                                        画像の差し替え、文章の修正、記事の投稿代行など、**ご自身での作業が不安な場合はすぐにご連絡ください。**小さなことでも、ネコの手をお貸しします。</p>
                                </div>
                            </dd>
                            <dt class='open'>支払い方法は何がありますか？</dt>
                            <dd class='panel'>
                                <div class='inner'>
                                    <p>銀行振込、またはクレジットカード決済に対応しています。<br>
                                        毎月のお支払いがご面倒な方には、3ヶ月・6ヶ月・年間まとめ払い割引プランもご用意しております。</p>
                                </div>
                            </dd>
                            <dt class='open'>どんな人がこのサービスを使っていますか？</dt>
                            <dd class='panel'>
                                <div class='inner'>
                                    <p>ホームページ初心者の方や、副業を始めたい方、小さなお店・教室のオーナー様などに多くご利用いただいています。<br>
                                        「パソコンが苦手だけど、しっかりしたホームページがほしい」という方にとって、身近で頼れる味方になるサービスです。</p>
                                </div>
                            </dd>

                            <dt class='open'>デザイン以外の作業（写真撮影など）もお願いできますか？</dt>
                            <dd class='panel'>
                                <div class='inner'>
                                    <p>はい、対応可能です。写真撮影・動画制作から、LINE構築まで幅広く対応いたします。</p>
                                </div>
                            </dd>
                            <dt class='open'>初めての依頼ですが、どのように進めればいいですか？</dt>
                            <dd class='panel'>
                                <div class='inner'>
                                    <p>まずは、お客さまのイメージやご希望をお聞かせください。その後、ヒアリングをもとにデザインのご提案を行い、内容を確認いただきながら進めていきます。</p>
                                </div>
                            </dd>
                            <dt class='open'>遠方からの依頼でも対応できますか？</dt>
                            <dd class='panel'>
                                <div class='inner'>
                                    <p>はい、可能です。オンラインでの打ち合わせやデータ共有にも対応しておりますので、遠方の方でも安心してご依頼いただけます。</p>
                                </div>
                            </dd>
                            <dt class='open'>デザインの修正は何回までできますか？</dt>
                            <dd class='panel'>
                                <div class='inner'>
                                    <p>ホームページの完成まで何度でも対応可能です。<br>
                                        もちろん公開後も追加や修正など対応しますので、完成度100%ではなく、80%の完成度で継続してご相談いただけるとスムーズです。</p>
                                </div>
                            </dd>
                        </dl>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="bg_base">
            <div class="single">
                <div class="tcenter b_m5">
                    <img width="80px" src='<?php echo $img; ?>/favicon.png' alt='イメージ画像' loading='lazy'>
                </div>
                <h2 class="line_height_14 tcenter">
                    <span class="eng base_color fs_40 act txt_split type_popup">Flow
                    </span><br>
                    <span class="fs_40 fs_sp30 act blur font_kiwi">
                        ご利用の流れ
                    </span>
                </h2>
                <div class='space_3 space_sp1'></div>
                <div class="mbox radius bg_white">
                    <div class="sbox">
                        <dl class="flow_dl">
                            <div class="inner">
                                <dt class="act set">Step.1</dt>
                                <dd class="act inright">
                                    <b class="base_color">お問い合わせ・ご相談（無料）</b><br>
                                    まずはお気軽にお問い合わせフォームまたはLINEからご連絡ください。<br>
                                    「ホームページってどんなことができるの？」「自分にもできる？」など、どんな小さな疑問でも大歓迎です。サービスの内容や流れをわかりやすくご説明いたします。
                                </dd>
                            </div>
                            <div class="inner">
                                <dt class="act set">Step.2</dt>
                                <dd class="act inright">
                                    <b class="base_color">ヒアリング・ご提案</b><br>
                                    お客様の目的や理想のイメージを丁寧にお聞きしながら、ホームページの方向性や必要な機能、デザインのテイストなどをご提案します。<br>
                                    「なんとなくふんわりしたイメージしかない…」という方でも大丈夫！一緒にカタチにしていきましょう。
                                </dd>
                            </div>
                            <div class="inner">

                                <dt class="act set">Step.3</dt>
                                <dd class="act inright">
                                    <b class="base_color">プランの決定・お申し込み</b><br>
                                    内容にご納得いただけましたら、お申込み手続きをご案内いたします。
                                </dd>
                            </div>
                            <div class="inner">

                                <dt class="act set">Step.4</dt>
                                <dd class="act inright">
                                    <b class="base_color">デザイン制作・追加修正などのやり取り</b><br>
                                    オリジナルデザインで、世界にひとつだけのホームページをお作りします。制作期間は通常2〜3週間ほどです。
                                </dd>
                            </div>
                            <div class="inner">

                                <dt class="act set">Step.5</dt>
                                <dd class="act inright">
                                    <b class="base_color">公開の準備</b><br>
                                    デザインにご納得いただけましたら、いよいよ公開の準備です。<br>案件に合う更新システムの設定、ドメイン・サーバーの取得サポート、ホームページ構築の基本設定などを行います。
                                </dd>
                            </div>
                            <div class="inner">

                                <dt class="act set">Step.6</dt>
                                <dd class="act inright">
                                    <b class="base_color">運用スタート！ネコの手サポート付き</b><br>
                                    公開後も月額プランにて、ホームページの更新・修正・ご相談などをしっかりサポート。<br>
                                    「ちょっとだけ聞きたい」「ここだけ直したい」といった小さなことも、お気軽にご相談ください。あなただけのオリジナルのホームページを、一緒に“育てて”いきましょう。
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

            </div>
        </div>
    </section>

</div>

<script>
    let currentIndex = 0;
    const slides = document.querySelectorAll('.slider_fullslider > .slide');
    const totalSlides = slides.length;

    function showNextSlide() {
        slides[currentIndex].classList.remove('active');
        currentIndex = (currentIndex + 1) % totalSlides;
        slides[currentIndex].classList.add('active');
    }

    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        window.addEventListener('load', () => setInterval(() => {
            if (!document.hidden) showNextSlide();
        }, 5000), {once: true});
    }
</script>
<!-- ホームページ制作サービス -->


<?php include_once './footer.php'; ?>
