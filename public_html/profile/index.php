<?php
declare(strict_types=1);

$projectRoot = dirname(__DIR__, 2);
$appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php';

$menuItems = site_menu_items();
$activePath = '/profile/';
$pageTitle = '左側の女｜左側の窓';
require $appRoot . '/src/views/header.php';
?>
<main class="content inner-content profile-content" id="top">
  <div class="status-line"><span><i aria-hidden="true"></i> window is open</span><a href="/">home</a></div>
  <header class="page-intro profile-intro">
    <p class="eyebrow">ABOUT THE PERSON</p>
    <h1>左側の女</h1>
    <p>あなたの左に、左側。左側の女です！</p>
  </header>

  <section class="profile-feature" aria-labelledby="profile-info-title">
    <figure class="profile-photo"><img src="<?= h(asset_url('/assets/images/profile-window.jpg')) ?>" alt="窓辺にいる左側の女" width="1254" height="1254"></figure>
    <div class="profile-copy">
      <p class="card-kicker">PROFILE</p>
      <h2 id="profile-info-title">プロフィール</h2>
      <dl class="profile-facts">
        <div><dt>表示名</dt><dd>左側の女</dd></div>
        <div><dt>肩書き</dt><dd>書きたがりスト</dd></div>
        <div><dt>呼び方</dt><dd>左側、ひだり</dd></div>
        <div><dt>出身</dt><dd>沖縄</dd></div>
        <div><dt>現在地</dt><dd>福岡</dd></div>
        <div><dt>家族</dt><dd>夫と男児3人</dd></div>
      </dl>
    </div>
  </section>

  <section class="profile-section profile-introduction" aria-labelledby="profile-introduction-title">
    <p class="card-kicker">INTRODUCTION</p>
    <h2 id="profile-introduction-title">はじめまして</h2>
    <p>沖縄出身、福岡在住。書きたがりエッセイストの左側の女です。</p>
    <p>夫と3人の男児と私、合わせて5人で、幸せでドタバタな毎日を過ごしています。</p>
    <p>エッセイの題材は、私生活や思い出を切り取った日常のお話がほとんど。ためになるようでならない話、恥ずかしい話や真面目な話など、いろいろ綴っていきます。</p>
  </section>

  <section class="profile-preferences" aria-label="好きなものと苦手なもの">
    <article class="preference-card is-favorite">
      <p class="card-kicker">FAVORITES</p>
      <h2>好きなもの</h2>
      <ul>
        <li>文章を書くこと</li>
        <li>手紙を書くこと</li>
        <li>インターネットを泳ぐこと</li>
      </ul>
    </article>
    <article class="preference-card is-not-good">
      <p class="card-kicker">NOT SO GOOD</p>
      <h2>苦手なもの</h2>
      <ul>
        <li>動画を見ること</li>
        <li>興味のない話を聞くこと</li>
      </ul>
    </article>
  </section>

  <section class="profile-section profile-history" aria-labelledby="profile-history-title">
    <p class="card-kicker">MY INTERNET HISTORY</p>
    <h2 id="profile-history-title">インターネット大航海時代</h2>
    <ol>
      <li>厨二病丸出しのチャット経験</li>
      <li>携帯電話で作った自作サイト</li>
      <li>学内インターネットでのブログ</li>
      <li>Twitterやmixiの黎明期</li>
      <li>GRAVITY</li>
    </ol>
  </section>

  <section class="profile-section profile-reason" aria-labelledby="profile-reason-title">
    <p class="card-kicker">WHY THIS WINDOW</p>
    <h2 id="profile-reason-title">このサイトを作った理由</h2>
    <p>平成のインターネット黎明期。私にとっての「インターネット大航海時代」を思わせる、なんだかちょっぴり懐かしいWebサイトを作りたいと思ったからです。</p>
    <p>BBSへの書き込み、リアルタイムな日記、個人サイトならではの豊富すぎないボリューム感。ここで、平成のインターネットをもう一度つくっていきたいです。</p>
  </section>

  <aside class="profile-bbs-callout" aria-labelledby="profile-bbs-title">
    <p class="card-kicker">BULLETIN BOARD SYSTEM</p>
    <h2 id="profile-bbs-title">窓辺へ足あとを</h2>
    <p>キリ番を踏んだら、ぜひBBSへひとことお願いします！</p>
    <a href="/bbs/">BBSへ遊びにいく <span aria-hidden="true">→</span></a>
  </aside>
</main>
<?php require $appRoot . '/src/views/footer.php'; ?>
