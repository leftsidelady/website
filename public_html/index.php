<?php
declare(strict_types=1);

$projectRoot = dirname(__DIR__);
$appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php';

$latestDiary = null;
try {
    $latestDiary = db()->query(
        "SELECT body, published_at
         FROM diary_entries
         WHERE status = 'published' AND published_at <= NOW()
         ORDER BY published_at DESC, id DESC
         LIMIT 1"
    )->fetch() ?: null;
} catch (Throwable $exception) {
    error_log($exception->getMessage());
}

$updates = [
    ['2026.07.19', 'ムームーサーバーで、この場所をつくり直しています。', true],
    ['2026.07.14', '「左側の窓」という名前を決めました。', false],
];

$menuItems = site_menu_items();

$pageTitle = '左側の窓｜leftside - window';
require $appRoot . '/src/views/header.php';
?>
<main class="content" id="top">
  <div class="status-line">
    <span><i aria-hidden="true"></i> window is open</span>
    <time id="current-date" datetime="<?= h(date('Y-m-d')) ?>"><?= h(date('Y.m.d')) ?></time>
  </div>

  <section class="hero" aria-labelledby="hero-title">
    <div class="hero-copy">
      <p class="eyebrow">WELCOME TO MY PERSONAL WEB SITE</p>
      <h1 id="hero-title">左側の女が<br>窓をひらいています。</h1>
      <p class="intro">左側の女が、文章を書いたり、日記をつけたり、写真を並べたりしています。たまに窓を開けて、誰かと話すための場所です。</p>
      <a class="enter-link" href="#updates">中をのぞく <span aria-hidden="true">→</span></a>
    </div>

    <div class="window-scene" data-window-scene aria-label="時間とともに空模様が変わる、線画の窓">
      <div class="weather" aria-hidden="true">
        <span class="sun-moon"></span>
        <span class="cloud cloud-one"></span>
        <span class="cloud cloud-two"></span>
        <span class="stars"></span>
        <span class="rain"></span>
      </div>
      <span class="window-line vertical" aria-hidden="true"></span>
      <span class="window-line horizontal" aria-hidden="true"></span>
      <span class="sill" aria-hidden="true"><i class="vase"></i><i class="cup"></i></span>
      <p class="weather-label" data-weather-label>窓の外を読み込み中</p>
    </div>
  </section>

  <section class="updates" id="updates" aria-labelledby="updates-title">
    <div class="section-heading"><h2 id="updates-title">窓辺からのお知らせ</h2><span>what's new?</span></div>
    <div class="update-list">
      <?php foreach ($updates as [$date, $text, $isNew]): ?>
        <article>
          <time><?= h($date) ?></time><p><?= h($text) ?></p>
          <?php if ($isNew): ?><span class="new-badge">NEW!</span><?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="room-grid" aria-label="このサイトにある部屋">
    <article class="room-card">
      <p class="card-kicker">RECENT WRITING</p><h2>書いたやつ</h2>
      <p>noteに置いている文章を、こちらの窓から案内します。</p>
      <a href="https://note.com/leftsidelady" rel="me noopener" target="_blank">noteを見にいく →</a>
    </article>
    <article class="room-card diary-card">
      <p class="card-kicker">LATEST DIARY</p><h2>ダイアリー</h2>
      <?php if ($latestDiary): ?>
        <blockquote><?= nl2br(h((string) $latestDiary['body'])) ?></blockquote>
        <a href="/diary/">続きをのぞく →</a>
      <?php else: ?>
        <blockquote>ひとりだけの、小さなタイムライン。最初のひとことを準備しています。</blockquote>
        <a href="/diary/">ダイアリーへ →</a>
      <?php endif; ?>
    </article>
    <article class="room-card small-card">
      <p class="card-kicker">BULLETIN BOARD SYSTEM</p><h2>BBS</h2>
      <p>通りすがりに、ひとこと。訪問者とお話しする場所です。</p>
      <span class="coming-soon">under construction</span>
    </article>
    <article class="room-card small-card museum-card">
      <p class="card-kicker">PHOTO ROOM</p><h2>ミュージアム</h2>
      <p>見たもの、残しておきたいものを並べます。</p>
      <span class="coming-soon">under construction</span>
    </article>
  </section>
</main>
<?php require $appRoot . '/src/views/footer.php'; ?>
