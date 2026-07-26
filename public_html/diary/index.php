<?php
declare(strict_types=1);

$projectRoot = dirname(__DIR__, 2);
$appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php';

$admin = current_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin = require_admin();
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        flash('error', '画面を読み直して、もう一度お試しください。');
        redirect('/diary/');
    }

    $body = trim((string) ($_POST['body'] ?? ''));
    if ($body === '' || mb_strlen($body) > 5000) {
        flash('error', '本文は1文字以上、5000文字以内で入力してください。');
        redirect('/diary/');
    }

    $query = db()->prepare(
        "INSERT INTO diary_entries (body, status, published_at)
         VALUES (:body, 'published', NOW())"
    );
    $query->execute(['body' => $body]);
    flash('success', 'ダイアリーを更新しました。');
    redirect('/diary/#diary-latest');
}

$menuItems = site_menu_items();
$activePath = '/diary/';
$pageTitle = 'ダイアリー｜左側の窓';
$flashes = $admin ? consume_flashes() : [];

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
  <?php if ($admin): ?>
    <section class="diary-composer" aria-labelledby="diary-composer-title">
      <div class="diary-composer-heading">
        <div>
          <p class="card-kicker">OWNER'S QUICK POST</p>
          <h2 id="diary-composer-title">いま、ひとこと書く</h2>
        </div>
        <a href="/admin/diary/">投稿を整理する</a>
      </div>
      <?php foreach ($flashes as $flash): ?>
        <p class="inline-message <?= $flash['type'] === 'error' ? 'is-error' : 'is-success' ?>" role="status"><?= h((string) $flash['message']) ?></p>
      <?php endforeach; ?>
      <form method="post" action="/diary/">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
        <label for="diary-body">本文</label>
        <textarea id="diary-body" name="body" rows="5" maxlength="5000" placeholder="窓辺で思ったことを、そのまま。" required></textarea>
        <div class="diary-composer-actions">
          <small>保存すると、すぐに公開されます。</small>
          <button type="submit">窓辺に置く</button>
        </div>
      </form>
    </section>
  <?php endif; ?>
  <section class="diary-timeline" id="diary-latest" aria-label="ダイアリーの投稿">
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
