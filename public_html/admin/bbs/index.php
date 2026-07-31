<?php
declare(strict_types=1);

$projectRoot = dirname(__DIR__, 3);
$appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        flash('error', '画面を読み直して、もう一度お試しください。');
        redirect('/admin/bbs/');
    }

    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    $action = (string) ($_POST['action'] ?? 'status');
    if (!$id) {
        flash('error', '投稿を特定できませんでした。');
        redirect('/admin/bbs/');
    }

    if ($action === 'delete') {
        db()->prepare('DELETE FROM bbs_posts WHERE id = :id')->execute(['id' => $id]);
        flash('success', '投稿を削除しました。');
        redirect('/admin/bbs/');
    }

    $allowed = ['visible', 'pending', 'hidden', 'spam'];
    $status = (string) ($_POST['status'] ?? 'pending');
    if (!in_array($status, $allowed, true)) {
        $status = 'pending';
    }
    db()->prepare('UPDATE bbs_posts SET status = :status WHERE id = :id')
        ->execute(['status' => $status, 'id' => $id]);
    flash('success', '表示状態を更新しました。');
    redirect('/admin/bbs/');
}

$filter = (string) ($_GET['status'] ?? 'all');
$allowedFilters = ['all', 'visible', 'pending', 'hidden', 'spam'];
if (!in_array($filter, $allowedFilters, true)) {
    $filter = 'all';
}

if ($filter === 'all') {
    $posts = db()->query(
        'SELECT id, display_name, body, parent_id, status, is_admin, created_at FROM bbs_posts ORDER BY created_at DESC, id DESC'
    )->fetchAll();
} else {
    $query = db()->prepare(
        'SELECT id, display_name, body, parent_id, status, is_admin, created_at FROM bbs_posts WHERE status = :status ORDER BY created_at DESC, id DESC'
    );
    $query->execute(['status' => $filter]);
    $posts = $query->fetchAll();
}

$flashes = consume_flashes();
$pageTitle = 'BBS管理｜左側の窓';
require $appRoot . '/src/views/admin-header.php';
?>
<main class="admin-main">
  <header class="admin-heading">
    <div><p class="eyebrow">OWNER'S DESK</p><h1>BBS管理</h1></div>
    <div class="admin-actions"><a href="/admin/diary/">ダイアリー管理</a><a href="/bbs/" target="_blank" rel="noopener">BBSを見る</a></div>
  </header>

  <?php foreach ($flashes as $flash): ?>
    <p class="form-message <?= $flash['type'] === 'error' ? 'is-error' : 'is-success' ?>" role="status"><?= h((string) $flash['message']) ?></p>
  <?php endforeach; ?>

  <nav class="admin-filters" aria-label="投稿状態で絞り込む">
    <?php foreach (['all'=>'すべて','pending'=>'保留','visible'=>'公開','hidden'=>'非表示','spam'=>'迷惑投稿'] as $value => $label): ?>
      <a href="/admin/bbs/?status=<?= h($value) ?>"<?= $filter === $value ? ' aria-current="page"' : '' ?>><?= h($label) ?></a>
    <?php endforeach; ?>
  </nav>

  <section class="admin-panel">
    <h2>書き込み一覧</h2>
    <?php if (!$posts): ?><p>該当する投稿はありません。</p><?php endif; ?>
    <div class="admin-entry-list bbs-admin-list">
      <?php foreach ($posts as $post): ?>
        <article>
          <div>
            <span class="status-badge status-<?= h((string) $post['status']) ?>"><?= h(bbs_status_label((string) $post['status'])) ?></span>
            <?php if ($post['is_admin']): ?><span class="status-badge">管理者返信</span><?php endif; ?>
            <strong><?= h((string) $post['display_name']) ?></strong>
            <time><?= h(format_japanese_datetime((string) $post['created_at'])) ?></time>
            <p><?= nl2br(h((string) $post['body'])) ?></p>
            <?php if ($post['parent_id']): ?><small>返信先 No.<?= (int) $post['parent_id'] ?></small><?php endif; ?>
          </div>
          <div class="bbs-admin-actions">
            <form method="post" action="/admin/bbs/">
              <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
              <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">
              <select name="status" aria-label="表示状態">
                <?php foreach (['visible'=>'公開','pending'=>'保留','hidden'=>'非表示','spam'=>'迷惑投稿'] as $value => $label): ?>
                  <option value="<?= h($value) ?>"<?= $post['status'] === $value ? ' selected' : '' ?>><?= h($label) ?></option>
                <?php endforeach; ?>
              </select>
              <button type="submit">変更</button>
            </form>
            <form method="post" action="/admin/bbs/" onsubmit="return confirm('この投稿と返信を削除しますか？')">
              <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">
              <button class="danger-button" type="submit">削除</button>
            </form>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<?php require $appRoot . '/src/views/admin-footer.php'; ?>
