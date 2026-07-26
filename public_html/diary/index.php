<?php
declare(strict_types=1);

$projectRoot = dirname(__DIR__, 2);
$appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php';

$menuItems = site_menu_items();
$activePath = '/diary/';
$pageTitle = 'ダイアリー｜左側の窓';

try {
    $entries = db()->query(
        "SELECT id, body, image_path, published_at
         FROM diary_entries
         WHERE status = 'published' AND published_at <= NOW()
         ORDER BY published_at DESC, id DESC"
    )->fetchAll();
    $loadError = false;
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    $entries = [];
    $loadError = true;
}

require $appRoot . '/src/views/header.php';
?>
<main class="content inner-content" id="top">
  <div class="status-line">
    <span><i aria-hidden="true"></i> one-person timeline</span>
    <a href="/">home</a>
  </div>
  <header class="page-intro diary-intro">
    <p class="eyebrow">ONE-PERSON TIMELINE</p>
    <h1>ダイアリー</h1>
    <p>左側の女だけが書き込む、一人だけの小さなタイムラインです。</p>
  </header>
  <section class="diary-timeline" aria-label="ダイアリーの投稿">
    <?php if ($loadError): ?>
      <p class="empty-state">ただいま窓辺を整えています。少し時間をおいて、またのぞいてみてください。</p>
    <?php elseif (!$entries): ?>
      <p class="empty-state">最初のひとことを準備しています。</p>
    <?php else: ?>
      <?php foreach ($entries as $entry): ?>
        <article class="diary-entry">
          <time datetime="<?= h((string) $entry['published_at']) ?>"><?= h(format_japanese_datetime((string) $entry['published_at'])) ?></time>
          <div class="diary-body"><?= nl2br(h((string) $entry['body'])) ?></div>
          <?php if (!empty($entry['image_path'])): ?>
            <img src="<?= h((string) $entry['image_path']) ?>" alt="" loading="lazy">
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>
</main>
<?php require $appRoot . '/src/views/footer.php'; ?>
