<?php
$page_title = 'あなたの強みを見つけよう｜無料強み診断｜デザネコ';
$page_description = '性格の強みを見つける無料の簡易診断です。48問と240問から選べます。僕が「愛情」という強みを知って働き方を変えた体験と、本『強みの育て方』も紹介します。';
$page_og_image = 'https://d-neko.com/images/strengths/water.webp';
$page_style = '<link rel="stylesheet" href="css/strengths.css?v=' . filemtime(__DIR__.'/css/strengths.css') . '">';
$page_script = '<script type="module" src="js/strengths.js?v=' . filemtime(__DIR__.'/js/strengths.js') . '"></script>';
require __DIR__.'/header.php';
?>
<div id="garden">
  <main>
    <div id="intro">
      <div class="meadow">
        <section class="wrap" id="choose">
          <h1 class="leaf">あなたの強みを見つけよう</h1>
          <div class="modes">
            <?php foreach ([48 => ['sprout','お手軽診断'], 240 => ['tree','じっくり診断']] as $count => [$art,$label]): ?>
              <div class="mode">
                <img src="images/strengths/<?= $art ?>.webp" alt="">
                <div><h2><?= $label ?></h2><span class="tag">全<?= $count ?>問</span>
                  <button class="garden-cta" data-start="<?= $count ?>" aria-label="<?= $label ?>をはじめる" disabled>はじめる　→</button>
                  <button class="textlink" data-resume="<?= $count ?>" hidden></button>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <noscript>診断にはJavaScriptを有効にしてください。</noscript>
          <p class="note">登録不要のデザネコ独自の簡易診断です。VIA公式診断とは質問や採点方法が異なります。<br>回答はこのブラウザに一時保存し、診断が終わると削除します。</p>
          <p id="notice" role="status"></p>
        </section>
        <section class="wrap" id="catalog">
          <h2 class="leaf">24の性格の強み</h2>
          <p class="note">気になる強みを選ぶと、特徴や日常での活かし方を読めます。</p>
          <div id="samples" class="tiles"></div>
        </section>
      </div>
    </div>
    <section id="quiz" hidden>
      <img class="scene" src="images/strengths/water.webp" alt="モジャが双葉に水をあげ、クルルが見守っています" loading="lazy">
      <h1 class="leaf" id="mode"></h1>
      <div class="panel">
        <p id="counter"></p>
        <progress id="progress" aria-labelledby="counter"></progress>
        <h2 id="question" tabindex="-1"></h2>
        <div id="answers" role="group" aria-labelledby="question"></div>
        <div class="tools"><button id="back">← 前の質問へ</button><button id="pause">保存して休憩する</button></div>
      </div>
      <p id="pace" role="status">自分のペースで、ゆっくりどうぞ。</p>
    </section>
    <section id="result" hidden>
      <span class="tag">あなたの診断結果</span>
      <h1 id="title" tabindex="-1"></h1>
      <img class="scene" id="bloom" loading="lazy" src="images/strengths/bloom.webp" alt="二匹が育てた花が咲きました">
      <p id="description"></p>
      <div class="meadow"><div class="wrap">
        <h2 class="leaf" id="rank-label">あなたの強み TOP 5</h2>
        <div class="tiles" id="topfive"></div>
        <p class="note">各項目を押すと、日常での活かし方を読めます。<br>合計点が同じ場合は「とてもそう思う」、次に「ややそう思う」の回答が多い順に表示します。<br>それでも同じ場合は、強み一覧の掲載順で並べます。順位が低くても、苦手とは限りません。</p>
        <details><summary class="outline">すべての結果を見る</summary><div id="ranking"></div></details>
      </div></div>
      <div class="wrap action">
        <h2 class="leaf">明日、ひとつ試してみよう</h2>
        <p id="tip"></p>
        <label for="memo">明日からの一歩</label>
        <textarea rows="3" maxlength="120" id="memo" placeholder="試してみたいことを自由に書いてください（任意）"></textarea>
        <button class="garden-cta" id="download">↓ 診断結果を画像で保存する</button>
        <p role="status" id="saved"></p>
        <a class="textlink" href="#choose">もう一度診断する</a>
      </div>
    </section>
    <div id="ending">
      <section class="wrap pair" id="book">
        <img loading="lazy" src="images/strengths/book.webp" width="522" height="374" alt="本を読むクルル">
        <div>
          <span class="tag">僕の人生を変えた一冊</span>
          <h2>『強みの育て方』</h2>
          <p>「24の性格」診断であなたの人生を取り戻す</p>
          <a class="garden-cta" href="https://link.amazon/B05YVU1mq" target="_blank" rel="noopener sponsored">Amazonで本を見る　↗</a>
          <a class="textlink" href="https://www.viacharacter.org/" target="_blank" rel="noopener">VIA公式診断を受ける　↗</a>
        </div>
      </section>
      <section class="closing" id="story">
        <h2 class="leaf">最後に、僕からあなたへ</h2>
        <div class="wrap pair">
          <img src="images/strengths/sketch.webp" loading="lazy" alt="ハートを描くモジャ" width="490" height="414">
          <div>
            <h3>僕の強みは、<br>デザインだと思っていました。</h3>
            <p>ところが、診断で１位だったのは「愛情」。僕にとってデザインは、人に愛情を届ける方法のひとつだったんです。</p>
            <p>それに気づいてから、人との関わり方も、仕事で引き受ける役割も変わりました。</p>
            <button class="textlink" id="read" aria-expanded="false" aria-controls="experience">僕の体験を読む　→</button>
          </div>
        </div>
        <article id="experience" hidden>
          <h3>人に会って、話を聞くようになりました。</h3>
          <p>『強みの育て方』を読んで診断を受けたら、僕の強みは上から順に、愛情、創造性、好奇心、ユーモア、感謝でした。</p>
          <p>自分が大切にしているものがわかってから、自然と人に会う機会が増えました。</p>
          <p>今、どんなことで悩んでいるのか。これから何をやってみたいのか。一人ひとりの話を聞いて、僕にできることがあればお手伝いする。そうしているうちに、仕事につながることも多くなりました。</p>
          <h3>前に立つ仕事を手放して、支える側に回りました。</h3>
          <p>リーダーシップは24項目のうち22位。順位だけで苦手かどうかは決まりません。僕の場合は、それまでの働き方を振り返ってみて、人をまとめることが苦手だと感じました。</p>
          <p>そこで、リーダーとして対応していた仕事はやめて、代表やリーダーのそばで一人ひとりを支えるようになりました。苦手なことをやめたら、以前よりも幸せを感じるようになりました。</p>
          <p>「自分は何が得意なんだろう」「毎日、嫌々仕事をしている。もっと好きなことを仕事にしたい」。そんな方に、僕が出会ったこの本を紹介したくて、このページを作りました。</p>
        </article>
        <p>自分の強みを知ったあと、<br>あなたの行動はどう変わるでしょうか。<br>ぜひ、体験してみてください。</p>
        <img loading="lazy" src="images/strengths/valley.webp" alt="モジャとクルルが並んで森を眺めています" width="1024" height="284">
      </section>
    </div>
  </main>
  <dialog aria-labelledby="detail-heading"><form method="dialog"><button aria-label="閉じる">×</button></form>
    <h2 id="detail-heading"></h2><p id="detail-body"></p><h3>日常で試せること</h3><ul id="ideas"></ul>
  </dialog>
</div>
<?php require __DIR__.'/footer.php'; ?>
