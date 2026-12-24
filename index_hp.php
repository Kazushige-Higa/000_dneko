<?php
$page_title = "沖縄のホームページ制作 デザネコ｜開業1〜3年目の個人事業主専門";
$page_description = "沖縄で開業1〜3年目の個人事業主向けホームページ制作。撮影・文章・デザインをまるごとおまかせ、月額9,800円から。公開後もアクセス数や問い合わせ数をダッシュボードで確認しながら伴走する「デザネコ」の制作・運用サービスです。";
$page_canonical = "https://d-neko.com/service_blog.php";
$page_noindex = true;
$page_head = <<<'HTML'
<script>
  (function () {
    var storageKey = "dneko-opening-seen-v1";
    var shouldShow = true;

    try {
      shouldShow = !window.localStorage.getItem(storageKey);
    } catch (error) {
      shouldShow = true;
    }

    if (shouldShow) {
      document.documentElement.classList.add("dneko-opening-pending");
      window.__dnekoOpeningFailsafe = window.setTimeout(function () {
        document.documentElement.classList.remove("dneko-opening-pending", "dneko-opening-lock");
      }, 7000);
    }
  })();
</script>
HTML;
$page_script = '<script src="js/dneko-opening.js" defer></script>';
include_once './header.php';
?>

<div id="dneko-opening" class="dneko-opening" aria-hidden="true">
  <div class="dneko-opening__stage">
    <div class="dneko-opening__hand">
      <p class="dneko-opening__label">デザインのネコの手</p>
      <svg class="dneko-opening__cat-crop" viewBox="0 0 165 160" aria-hidden="true" focusable="false">
        <image href="<?php echo $img; ?>/logo.png" width="424" height="160"></image>
      </svg>
      <p class="dneko-opening__welcome">ようこそ！</p>
    </div>
    <div class="dneko-opening__word">
      <svg class="dneko-opening__word-crop" viewBox="158 60 266 100" aria-hidden="true" focusable="false">
        <image href="<?php echo $img; ?>/logo.png" width="424" height="160"></image>
      </svg>
      <p>デザインを、もっとたのしく。</p>
    </div>
    <div class="dneko-opening__lockup">
      <img src="<?php echo $img; ?>/logo.png" alt="">
      <p>WELCOME TO DEZANEKO</p>
      <span aria-hidden="true"></span>
    </div>
  </div>
</div>

<div class="overflow dnk_lp">

  <section>
    <div class="overflow relative bg_white">
      <div class="puton center">
        <h2 class="tcenter line_height_20 white">
          <span class="act01 blur sponly">
            <img class="width_2 width_sp5 b_m10" src='<?php echo $img; ?>/logo.webp' alt='<?php echo $title; ?>' loading='lazy'>
          </span>
          <br>
          <span class="fs_50 fs_sp25 act02 blur">1,000件以上の制作現場を知る<br class="sponly">制作者のネコの手サポート。</span>
          <br>
          <span class="fs_50 fs_sp25 act03 blur">あなたのお店に寄り添うWeb担当サービス。</span>
        </h2>
        <p class="tcenter white t_m10 act04 blur">
          チラシやホームページ、作ったままになっていませんか？<br>
          開業1〜3年目の個人事業主専門のデザネコ。<br>
          「制作して終わり」じゃない、一緒に育てるパートナー。<br>
          今すぐ、ネコの手を。
        </p>
        <div class='space_3 space_sp3'></div>
      </div>

      <div class='iframe_area cover'>
        <video src='<?php echo $img; ?>/movie_mojacat.mp4' poster='<?php echo $img; ?>/movie_mojacat.webp' playsinline muted autoplay loop onclick='this.play();' width='100%' height='auto'></video>
      </div>
    </div>
  </section>

  <section>
    <div id="dnk_lp_top" class="dnk_lp_hero">
      <div class="dnk_lp_leaf dnk_lp_leaf_left" aria-hidden="true"></div>
      <div class="dnk_lp_dot dnk_lp_dot_right" aria-hidden="true"></div>
      <div class="dnk_lp_inner dnk_lp_hero_inner">
        <div class="dnk_lp_hero_text">
          <p class="dnk_lp_label">沖縄・開業1〜3年目の個人事業主専門</p>
          <h2 class="dnk_lp_hero_title">
            作って終わりにしない。<br>
            成果が<span>数字で見える</span><br>
            ホームページ制作
          </h2>
          <p class="dnk_lp_hero_lead">
            アクセス数も問い合わせも、あなた専用のダッシュボードでいつでも確認。撮影・文章・デザインまで全部おまかせで、月額9,800円から。
          </p>
          <ul class="dnk_lp_stats" aria-label="デザネコの実績">
            <li>
              <i class="fas fa-chart-simple" aria-hidden="true"></i>
              <span>制作実績</span>
              <strong>約1,000<small>件</small></strong>
            </li>
            <li>
              <i class="fas fa-crown" aria-hidden="true"></i>
              <span>業界歴</span>
              <strong>20<small>年</small></strong>
            </li>
            <li>
              <i class="fas fa-camera" aria-hidden="true"></i>
              <span>撮影・ライティング</span>
              <strong>100<small>%</small></strong>
            </li>
          </ul>
          <div class="dnk_lp_cta_row dnk_lp_cta_row_single">
            <a class="dnk_lp_btn dnk_lp_btn_orange" href="contact.php">
              いまのHPを<br class="sponly">無料診断してもらう
              <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </a>
          </div>
        </div>
        <div class="dnk_lp_hero_visual">
          <div class="dnk_lp_device_laptop" aria-label="アクセス解析ダッシュボードのイメージ">
            <div class="dnk_lp_device_bar">
              <span>ダッシュボード</span>
              <i></i>
            </div>
            <p class="dnk_lp_dashboard_note" style="margin:-6px 0 12px;font-size:11px;color:#8a8f86;">※表示イメージです</p>
            <div class="dnk_lp_metric_grid">
              <div><span>アクセス数</span><strong>12,834</strong><em>+28.6%</em></div>
              <div><span>問い合わせ数</span><strong>152</strong><em>+35.1%</em></div>
            </div>
            <div class="dnk_lp_chart">
              <span style="height: 28%"></span>
              <span style="height: 38%"></span>
              <span style="height: 45%"></span>
              <span style="height: 58%"></span>
              <span style="height: 78%"></span>
              <span style="height: 92%"></span>
            </div>
          </div>
          <div class="dnk_lp_device_phone" aria-hidden="true">
            <div class="dnk_lp_donut"></div>
            <p>流入チャネル</p>
            <span></span><span></span><span></span>
          </div>
          <img class="dnk_lp_hero_cat" src="<?php echo $img; ?>/sticker/42.webp" alt="手を振るもじゃのイラスト" loading="lazy">
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="dnk_lp_worries">
      <div class="dnk_lp_inner dnk_lp_panel dnk_lp_worries_panel">
        <h2 class="dnk_lp_section_title">ホームページのこと、こんなふうに悩んでいませんか？</h2>
        <div class="dnk_lp_worries_grid">
          <div class="dnk_lp_worry_owner">
            <img src="<?php echo $img; ?>/top-worried-owner.png" alt="ホームページ運用に悩む事業主のイラスト" loading="lazy">
          </div>
          <ul class="dnk_lp_check_list">
            <li>制作会社に見積もりを取ったら50万円。開業したばかりでそんな予算はない...</li>
            <li>無料ツールで自分で作ってみたけど、時間ばかりかかって本業が進まない</li>
            <li>ホームページはあるのに、問い合わせがまったく来ない</li>
          </ul>
          <ul class="dnk_lp_check_list">
            <li>制作会社に頼んだけど、作ったあとは放置。効果があるのか分からない</li>
            <li>写真や文章まで自分で用意してと言われて、結局止まってしまった</li>
            <li>SNSやAIも気になるけど、何から始めればいいか分からない</li>
          </ul>
          <img class="dnk_lp_white_cat" src="<?php echo $img; ?>/sticker/01.webp" alt="くるるのイラスト" loading="lazy">
        </div>
        <p class="dnk_lp_answer">
          その悩み、<strong>デザネコが全部引き受けます。</strong><br>
          「作って終わり」の制作会社と違うのは、公開してからが本番だということ。
        </p>
      </div>
    </div>
  </section>

  <section>
    <div class="dnk_lp_reasons">
      <div class="dnk_lp_inner">
        <h2 class="dnk_lp_section_title">デザネコが選ばれる3つの理由</h2>
        <div class="dnk_lp_reason_grid">
          <article class="dnk_lp_reason_card">
            <span class="dnk_lp_num">1</span>
            <h3>成果が“数字で見える”</h3>
            <p>アクセス数・検索キーワード・問い合わせにつながった動きを、あなた専用のダッシュボードで確認できます。</p>
          </article>
          <article class="dnk_lp_reason_card">
            <span class="dnk_lp_num">2</span>
            <h3>写真も文章も、全部まるごとおまかせ</h3>
            <p>撮影、キャッチコピー、文章作成、デザイン、システムまで内部対応。素材準備で止まりません。</p>
          </article>
          <article class="dnk_lp_reason_card">
            <span class="dnk_lp_num">3</span>
            <h3>開業1〜3年目の個人事業主専門だから、予算に無理がない</h3>
            <p>大企業向けの高機能サイトは必要ありません。必要な設計だけを厳選し、毎月の運用費も抑えます。</p>
            <p class="dnk_lp_price_note">初期費用を抑えた<span>月額9,800円〜</span>の制作・運用プランです。</p>
          </article>
        </div>
        <div class="dnk_lp_center_buttons">
          <a class="dnk_lp_btn_small dnk_lp_btn_orange" href="contact.php">いまのHPを無料診断してもらう</a>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div id="dnk_lp_price" class="dnk_lp_price_menu">
      <div class="dnk_lp_inner dnk_lp_price_grid">
        <div class="dnk_lp_price_card">
          <h2>料金は、先に全部お見せします</h2>
          <p class="dnk_lp_plan_name">ホームページ制作・運用プラン（いちばん人気）</p>
          <div class="dnk_lp_price_box">
            <span class="dnk_lp_initial_cost">ホームページ制作費<br>0円</span>
            <strong><span class="dnk_lp_price_main"><span class="dnk_lp_price_label">月額</span><span class="dnk_lp_price_amount">9,800</span><span class="dnk_lp_price_yen">円</span></span><small>（税別）</small></strong>
          </div>
          <p style="margin:0 0 18px;text-align:center;font-size:14px;line-height:1.7;">※別途、初回契約手数料5,000円（税別）</p>
          <div class="dnk_lp_price_body">
            <ul class="dnk_lp_check_list dnk_lp_check_list_compact">
              <li>デザイン制作／スマホ対応</li>
              <li>取材・撮影／文章作成</li>
              <li>サーバー・ドメイン管理</li>
              <li>月次レポート＆ダッシュボード</li>
              <li>更新対応（回数無制限）</li>
            </ul>
            <div class="dnk_lp_contract">
              <b>契約縛り</b>
              <span>縛りなし<br>いつでも解約OK</span>
            </div>
          </div>
        </div>

        <div class="dnk_lp_menu_card">
          <h2>そのほかのメニュー</h2>
          <div class="dnk_lp_menu_item">
            <img src="<?php echo $img; ?>/sticker/70.webp" alt="" loading="lazy">
            <div>
              <h3>印刷デザイン</h3>
              <p>チラシ・名刺・パンフレットなど、Webと統一感のある発信に。</p>
            </div>
          </div>
          <div class="dnk_lp_menu_item">
            <img src="<?php echo $img; ?>/sticker/59.webp" alt="" loading="lazy">
            <div>
              <h3>システム構築</h3>
              <p>ネットショップ・オンライン決済・予約システムの構築。</p>
            </div>
          </div>
          <div class="dnk_lp_menu_item">
            <img src="<?php echo $img; ?>/sticker/69.webp" alt="" loading="lazy">
            <div>
              <h3>AI活用サポート</h3>
              <p>業務効率化・SNS運用の自動化など、AIでビジネスを加速。</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="dnk_lp_works">
      <div class="dnk_lp_inner">
        <div class="dnk_lp_heading_line">
          <h2 class="dnk_lp_section_title">数字で語れる、制作事例</h2>
          <a href="entry_list.php?type=works">制作実績をもっと見る</a>
        </div>
        <div class="dnk_lp_work_grid">
          <article class="dnk_lp_work_card">
            <span>事例01</span>
            <h3>地域イベント・告知サイト</h3>
            <img src="<?php echo $img; ?>/works/fruitrun_1904.jpg" alt="地域イベントの制作事例" loading="lazy">
            <dl>
              <dt>課題</dt>
              <dd>開催情報が分散し、申込導線が弱い</dd>
              <dt>実施</dt>
              <dd>ランディングページと告知導線を整理</dd>
              <dt>結果</dt>
              <dd>申込までの流れが明確に</dd>
            </dl>
          </article>
          <article class="dnk_lp_work_card">
            <span>事例02</span>
            <h3>サービス紹介・信頼獲得ページ</h3>
            <img src="<?php echo $img; ?>/works/ogawa.jpg" alt="サービス紹介の制作事例" loading="lazy">
            <dl>
              <dt>課題</dt>
              <dd>強みが伝わりにくく比較されやすい</dd>
              <dt>実施</dt>
              <dd>写真・コピー・構成をまとめて改善</dd>
              <dt>結果</dt>
              <dd>相談前の不安を軽減</dd>
            </dl>
          </article>
          <article class="dnk_lp_work_card">
            <span>事例03</span>
            <h3>飲食店の販促・メニュー設計</h3>
            <img src="<?php echo $img; ?>/works/uojimaya_food.jpg" alt="飲食店の制作事例" loading="lazy">
            <dl>
              <dt>課題</dt>
              <dd>お店の魅力が写真と文章で伝わらない</dd>
              <dt>実施</dt>
              <dd>撮影・文章・導線を一括で制作</dd>
              <dt>結果</dt>
              <dd>来店前に雰囲気が伝わるページへ</dd>
            </dl>
          </article>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="dnk_lp_voice">
      <div class="dnk_lp_inner dnk_lp_voice_inner">
        <h2 class="dnk_lp_section_title">お客様の声</h2>
        <div class="dnk_lp_voice_grid">
          <article class="dnk_lp_voice_card">
            <img src="<?php echo $img; ?>/voice01.webp" alt="お客様の声アイコン" loading="lazy">
            <p>公開前は直接予約が月0件に近い状態でしたが、公開後は直接予約が増え、OTAの手数料を大幅に削減できました！</p>
            <b>宿泊施設 様</b>
          </article>
          <article class="dnk_lp_voice_card">
            <img src="<?php echo $img; ?>/voice02.webp" alt="お客様の声アイコン" loading="lazy">
            <p>表示速度が速くなり、検索からのアクセスが増加。更新もLINEでお願いできるので助かっています。</p>
            <b>音楽教室 様</b>
          </article>
          <article class="dnk_lp_voice_card">
            <img src="<?php echo $img; ?>/voice03.webp" alt="お客様の声アイコン" loading="lazy">
            <p>開業直前の忙しい中でも、取材から公開まで全部任せられて、本当に心強かったです！</p>
            <b>飲食店 様</b>
          </article>
        </div>
        <img class="dnk_lp_voice_cat" src="<?php echo $img; ?>/sticker/42.webp" alt="" loading="lazy">
      </div>
    </div>
  </section>

  <section>
    <div id="dnk_lp_flow" class="dnk_lp_flow">
      <div class="dnk_lp_inner">
        <h2 class="dnk_lp_section_title">ご相談から公開まで</h2>
        <ol class="dnk_lp_flow_list">
          <li><span>1</span><b>LINEまたはフォームで相談</b>
            <p>無料・営業電話はしません</p>
          </li>
          <li><span>2</span><b>ヒアリング＆無料診断</b>
            <p>現状のサイトや集客の課題を数字で確認</p>
          </li>
          <li><span>3</span><b>ご提案・お見積り</b>
            <p>予算に合わせたプランを提示</p>
          </li>
          <li><span>4</span><b>取材・撮影・制作</b>
            <p>文章や素材の用意は不要</p>
          </li>
          <li><span>5</span><b>公開・運用スタート</b>
            <p>公開後も毎月支援</p>
          </li>
        </ol>
      </div>
    </div>
  </section>

  <section>
    <div class="dnk_lp_faq">
      <div class="dnk_lp_inner dnk_lp_faq_panel">
        <h2 class="dnk_lp_section_title">よくある質問</h2>
        <div class="dnk_lp_faq_grid">
          <dl>
            <dt>パソコンが苦手でも大丈夫？</dt>
            <dd>はい。専門用語をできるだけ使わず、必要な確認だけLINEやメールで進めます。</dd>
            <dt>写真や文章は用意しないといけない？</dt>
            <dd>不要です。取材・撮影・文章作成までデザネコが行います。</dd>
            <dt>途中で解約できますか？</dt>
            <dd>契約期間の縛りはありません。いつでも解約いただけます。解約後のホームページと、制作時に撮影した写真のデータは、原則お渡ししていません。</dd>
          </dl>
          <dl>
            <dt>いまあるホームページのリニューアルもできる？</dt>
            <dd>できます。現状の数字を見ながら、残す部分と直す部分を整理します。</dd>
            <dt>補助金は使えますか？</dt>
            <dd>小規模事業者持続化補助金などの活用実績があります。申請のご相談も可能です。</dd>
            <dt>公開後の更新もお願いできますか？</dt>
            <dd>月次レポートを見ながら、必要な改善や更新を継続して支援します。</dd>
          </dl>
        </div>
        <img class="dnk_lp_faq_cat" src="<?php echo $img; ?>/sticker/01.webp" alt="" loading="lazy">
      </div>
    </div>
  </section>

  <section>
    <div class="dnk_lp_profile">
      <div class="dnk_lp_inner dnk_lp_profile_panel">
        <div class="dnk_lp_profile_photo">
          <img src="<?php echo $img; ?>/profile.jpg" alt="デザネコ代表 比嘉一茂" loading="lazy">
        </div>
        <div class="dnk_lp_profile_text">
          <h2>私たちがお作りしています</h2>
          <p>
            はじめまして、デザネコです。私たちは、沖縄でホームページやチラシなどを手がける小さな制作事務所です。代表の比嘉一茂は、デザイン・Web制作の現場に20年、約1,000件の制作に携わってきました。
          </p>
          <p>
            最初のご相談から、撮影・制作・公開後まで、同じ担当者が対応します。
          </p>
          <p>
            相棒の看板猫「もじゃ」と「くるる」とともに、あなたの商売のネコの手になれたら嬉しいです。
          </p>
        </div>
        <div class="dnk_lp_profile_cats">
          <figure>
            <img src="<?php echo $img; ?>/sticker/49.webp" alt="もじゃ" loading="lazy">
            <figcaption>もじゃ</figcaption>
          </figure>
          <figure>
            <img src="<?php echo $img; ?>/sticker/01.webp" alt="くるる" loading="lazy">
            <figcaption>くるる</figcaption>
          </figure>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="dnk_lp_bottom_cta">
      <div class="dnk_lp_inner dnk_lp_bottom_cta_inner">
        <div class="dnk_lp_bottom_cats">
          <img src="<?php echo $img; ?>/sticker/42.webp" alt="" loading="lazy">
          <img src="<?php echo $img; ?>/sticker/41.webp" alt="" loading="lazy">
        </div>
        <div class="dnk_lp_bottom_text">
          <h2>まずは、いまの状況を数字で見てみませんか？</h2>
          <p>「うちのホームページ、実際どうなの？」を無料で初回診断します。アクセス数・検索での見え方・改善ポイントを見ながら、無理のない一歩をお話しします。</p>
        </div>
        <div class="dnk_lp_bottom_buttons">
          <a class="dnk_lp_btn dnk_lp_btn_orange" href="contact.php">フォームから問い合わせる</a>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div>
      <div class="single03">
        <h2 class="line_height_14 tcenter">
          <span class="eng base_color fs_60 act inup">
            Portfolio
          </span><br>
          <span class="act txt_split type_lineup">
            制作実績
          </span>
        </h2>
        <div class='space_3 space_sp2'></div>

        <?php
        // Fetch portfolio items from microCMS works endpoint (公開済みのみ、多めに取得してカテゴリ分け)
        $portfolio_response = microcms_get_list("/works", "limit=100&orders=-publishedAt");
        $portfolio_posts = ($portfolio_response && !empty($portfolio_response->contents)) ? $portfolio_response->contents : [];

        // カテゴリ別にグループ化
        $idx_works_categories = [];
        $idx_works_by_category = [];
        foreach ($portfolio_posts as $pw) {
          $pcat = microcms_extract_category_name($pw->category ?? null);
          if (!in_array($pcat, $idx_works_categories)) {
            $idx_works_categories[] = $pcat;
          }
          $idx_works_by_category[$pcat][] = $pw;
        }
        ?>

        <?php if (!empty($portfolio_posts) && count($idx_works_categories) > 1): ?>
          <!-- カテゴリタブ -->
          <ul class="works-tab-nav" id="idxWorksTabNav">
            <li><button class="works-tab-btn active" data-idx-tab="all">すべて</button></li>
            <?php foreach ($idx_works_categories as $ipcat): ?>
              <li><button class="works-tab-btn" data-idx-tab="<?php echo htmlspecialchars($ipcat, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($ipcat, ENT_QUOTES, 'UTF-8'); ?></button></li>
            <?php endforeach; ?>
          </ul>

          <!-- すべて（最新4件） -->
          <div class="works-tab-content active" data-idx-panel="all">
            <?php
            $loop_posts = array_slice($portfolio_posts, 0, 4);
            $loop_type = 'works';
            $loop_ul_class = 'post_list_card grid set4 sp2 gap1';
            $loop_show_desc = true;
            $loop_empty_message = '該当する制作実績がありません。';
            include 'loop_post.php';
            ?>
          </div>

          <!-- カテゴリ別（各最新4件） -->
          <?php foreach ($idx_works_categories as $ipcat): ?>
            <div class="works-tab-content" data-idx-panel="<?php echo htmlspecialchars($ipcat, ENT_QUOTES, 'UTF-8'); ?>">
              <?php
              $loop_posts = array_slice($idx_works_by_category[$ipcat], 0, 4);
              $loop_type = 'works';
              $loop_ul_class = 'post_list_card grid set4 sp2 gap1';
              $loop_show_desc = true;
              $loop_empty_message = '該当する制作実績がありません。';
              include 'loop_post.php';
              ?>
            </div>
          <?php endforeach; ?>

          <script>
            document.addEventListener('DOMContentLoaded', function() {
              var nav = document.getElementById('idxWorksTabNav');
              if (!nav) return;
              nav.addEventListener('click', function(e) {
                var btn = e.target.closest('.works-tab-btn');
                if (!btn) return;
                var target = btn.getAttribute('data-idx-tab');
                nav.querySelectorAll('.works-tab-btn').forEach(function(b) {
                  b.classList.remove('active');
                });
                btn.classList.add('active');
                document.querySelectorAll('[data-idx-panel]').forEach(function(p) {
                  p.classList.remove('active');
                });
                var panel = document.querySelector('[data-idx-panel="' + target + '"]');
                if (panel) panel.classList.add('active');
              });
            });
          </script>

        <?php else: ?>
          <?php
          $loop_posts = array_slice($portfolio_posts, 0, 4);
          $loop_type = 'works';
          $loop_ul_class = 'post_list_card grid set4 sp2 gap1';
          $loop_show_desc = true;
          $loop_empty_message = '該当する制作実績がありません。';
          include 'loop_post.php';
          ?>
        <?php endif; ?>
        <div class='space_3 space_sp3'></div>
        <button class='btn_normal radius center'><a href='entry_list.php?type=works'>制作実績一覧</a></button>
      </div>
    </div>
  </section>

  <section>
    <div>
      <div class="single03">
        <h2 class="line_height_14 tcenter">
          <span class="eng base_color fs_60 act inup">
            Blog
          </span><br>
          <span class="act txt_split type_lineup">
            ブログ
          </span>
        </h2>
        <div class='space_3 space_sp2'></div>
        <?php
        // Fetch blog posts from microCMS blog endpoint (公開済みのみ、多めに取得してカテゴリ分け)
        $blog_response = microcms_get_list("/blog", "limit=100&orders=-publishedAt");
        $blog_posts = ($blog_response && !empty($blog_response->contents)) ? $blog_response->contents : [];

        // カテゴリ別にグループ化
        $idx_blog_categories = [];
        $idx_blog_by_category = [];
        foreach ($blog_posts as $pb) {
          $pbcat = microcms_extract_category_name($pb->category ?? null);
          if (!in_array($pbcat, $idx_blog_categories)) {
            $idx_blog_categories[] = $pbcat;
          }
          $idx_blog_by_category[$pbcat][] = $pb;
        }
        ?>

        <?php if (!empty($blog_posts) && count($idx_blog_categories) > 1): ?>
          <!-- ブログ カテゴリタブ -->
          <ul class="works-tab-nav" id="idxBlogTabNav">
            <li><button class="works-tab-btn active" data-idx-blog-tab="all">すべて</button></li>
            <?php foreach ($idx_blog_categories as $ibcat): ?>
              <li><button class="works-tab-btn" data-idx-blog-tab="<?php echo htmlspecialchars($ibcat, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($ibcat, ENT_QUOTES, 'UTF-8'); ?></button></li>
            <?php endforeach; ?>
          </ul>

          <!-- すべて（最新4件） -->
          <div class="works-tab-content active" data-idx-blog-panel="all">
            <?php
            $loop_posts = array_slice($blog_posts, 0, 4);
            $loop_type = 'blog';
            $loop_ul_class = 'post_list_card grid set4 sp2 gap1';
            $loop_show_desc = true;
            $loop_empty_message = '該当する記事がありません。';
            include 'loop_post.php';
            ?>
          </div>

          <!-- カテゴリ別（各最新4件） -->
          <?php foreach ($idx_blog_categories as $ibcat): ?>
            <div class="works-tab-content" data-idx-blog-panel="<?php echo htmlspecialchars($ibcat, ENT_QUOTES, 'UTF-8'); ?>">
              <?php
              $loop_posts = array_slice($idx_blog_by_category[$ibcat], 0, 4);
              $loop_type = 'blog';
              $loop_ul_class = 'post_list_card grid set4 sp2 gap1';
              $loop_show_desc = true;
              $loop_empty_message = '該当する記事がありません。';
              include 'loop_post.php';
              ?>
            </div>
          <?php endforeach; ?>

          <script>
            document.addEventListener('DOMContentLoaded', function() {
              var nav = document.getElementById('idxBlogTabNav');
              if (!nav) return;
              nav.addEventListener('click', function(e) {
                var btn = e.target.closest('.works-tab-btn');
                if (!btn) return;
                var target = btn.getAttribute('data-idx-blog-tab');
                nav.querySelectorAll('.works-tab-btn').forEach(function(b) {
                  b.classList.remove('active');
                });
                btn.classList.add('active');
                document.querySelectorAll('[data-idx-blog-panel]').forEach(function(p) {
                  p.classList.remove('active');
                });
                var panel = document.querySelector('[data-idx-blog-panel="' + target + '"]');
                if (panel) panel.classList.add('active');
              });
            });
          </script>

        <?php else: ?>
          <?php
          $loop_posts = array_slice($blog_posts, 0, 4);
          $loop_type = 'blog';
          $loop_ul_class = 'post_list_card grid set4 sp2 gap1';
          $loop_show_desc = true;
          $loop_empty_message = '該当する記事がありません。';
          include 'loop_post.php';
          ?>
        <?php endif; ?>
        <div class='space_3 space_sp3'></div>
        <button class='btn_normal radius center'><a href='entry_list.php?type=blog'>ブログ一覧</a></button>
      </div>
    </div>
  </section>

  <section>
    <div class="bg_base">
      <div class="single03">
        <h2 class="line_height_14 tcenter">
          <span class="eng base_color fs_60 act inup">
            Column
          </span><br>
          <span class="act txt_split type_lineup">
            お役立ちコラム
          </span>
        </h2>
        <div class='space_3 space_sp2'></div>
        <?php
        // Fetch column posts from microCMS column endpoint (公開済みのみ、多めに取得してカテゴリ分け)
        $column_response = microcms_get_list("/column", "limit=100&orders=-publishedAt");
        $column_posts = ($column_response && !empty($column_response->contents)) ? $column_response->contents : [];

        // カテゴリ別にグループ化
        $idx_column_categories = [];
        $idx_column_by_category = [];
        foreach ($column_posts as $pc) {
          $pccat = microcms_extract_category_name($pc->category ?? null);
          if (!in_array($pccat, $idx_column_categories)) {
            $idx_column_categories[] = $pccat;
          }
          $idx_column_by_category[$pccat][] = $pc;
        }
        ?>

        <?php if (!empty($column_posts) && count($idx_column_categories) > 1): ?>
          <!-- コラム カテゴリタブ -->
          <ul class="works-tab-nav" id="idxColumnTabNav">
            <li><button class="works-tab-btn active" data-idx-column-tab="all">すべて</button></li>
            <?php foreach ($idx_column_categories as $iccat): ?>
              <li><button class="works-tab-btn" data-idx-column-tab="<?php echo htmlspecialchars($iccat, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($iccat, ENT_QUOTES, 'UTF-8'); ?></button></li>
            <?php endforeach; ?>
          </ul>

          <!-- すべて（最新4件） -->
          <div class="works-tab-content active" data-idx-column-panel="all">
            <?php
            $loop_posts = array_slice($column_posts, 0, 4);
            $loop_type = 'column';
            $loop_ul_class = 'post_list_card grid set4 sp2 gap1';
            $loop_show_desc = true;
            $loop_empty_message = '該当するコラムがありません。';
            include 'loop_post.php';
            ?>
          </div>

          <!-- カテゴリ別（各最新4件） -->
          <?php foreach ($idx_column_categories as $iccat): ?>
            <div class="works-tab-content" data-idx-column-panel="<?php echo htmlspecialchars($iccat, ENT_QUOTES, 'UTF-8'); ?>">
              <?php
              $loop_posts = array_slice($idx_column_by_category[$iccat], 0, 4);
              $loop_type = 'column';
              $loop_ul_class = 'post_list_card grid set4 sp2 gap1';
              $loop_show_desc = true;
              $loop_empty_message = '該当するコラムがありません。';
              include 'loop_post.php';
              ?>
            </div>
          <?php endforeach; ?>

          <script>
            document.addEventListener('DOMContentLoaded', function() {
              var nav = document.getElementById('idxColumnTabNav');
              if (!nav) return;
              nav.addEventListener('click', function(e) {
                var btn = e.target.closest('.works-tab-btn');
                if (!btn) return;
                var target = btn.getAttribute('data-idx-column-tab');
                nav.querySelectorAll('.works-tab-btn').forEach(function(b) {
                  b.classList.remove('active');
                });
                btn.classList.add('active');
                document.querySelectorAll('[data-idx-column-panel]').forEach(function(p) {
                  p.classList.remove('active');
                });
                var panel = document.querySelector('[data-idx-column-panel="' + target + '"]');
                if (panel) panel.classList.add('active');
              });
            });
          </script>

        <?php else: ?>
          <?php
          $loop_posts = array_slice($column_posts, 0, 4);
          $loop_type = 'column';
          $loop_ul_class = 'post_list_card grid set4 sp2 gap1';
          $loop_show_desc = true;
          $loop_empty_message = '該当するコラムがありません。';
          include 'loop_post.php';
          ?>
        <?php endif; ?>
        <div class='space_3 space_sp3'></div>
        <button class='btn_normal radius center'><a href='entry_list.php?type=column'>コラム一覧</a></button>
      </div>
    </div>
  </section>
</div>

<?php include_once './footer.php'; ?>
