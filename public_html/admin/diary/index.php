<?php
declare(strict_types=1);
$projectRoot = dirname(__DIR__, 3);
$appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php';
$admin = require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        flash('error', '画面を読み直して、もう一度お試しください。');
        redirect('/admin/diary/');
    }

    $action = (string) ($_POST['action'] ?? 'create');
    if ($action === 'delete') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id) {
            db()->prepare('DELETE FROM diary_entries WHERE id = :id')->execute(['id' => $id]);
            flash('success', '投稿を削除しました。');
        }
        redirect('/admin/diary/');
    }

    $body = trim((string) ($_POST['body'] ?? ''));
    $status = ($_POST['status'] ?? '') === 'published' ? 'published' : 'draft';
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

    if ($body === '' || mb_strlen($body) > 5000) {
        flash('error', '本文は1文字以上、5000文字以内で入力してください。');
        redirect('/admin/diary/' . ($id ? '?edit=' . $id : ''));
    }

    if ($id) {
        $query = db()->prepare(
            "UPDATE diary_entries
             SET body = :body, status = :new_status,
                 published_at = CASE
                   WHEN :publish_status = 'published' AND published_at IS NULL THEN NOW()
                   WHEN :draft_status = 'draft' THEN NULL
                   ELSE published_at
                 END
             WHERE id = :id"
        );
        $query->execute([
            'body' => $body,
            'new_status' => $status,
            'publish_status' => $status,
            'draft_status' => $status,
            'id' => $id,
        ]);
        flash('success', '投稿を更新しました。');
    } else {
        $query = db()->prepare(
            "INSERT INTO diary_entries (body, status, published_at)
             VALUES (:body, :new_status, CASE WHEN :publish_status = 'published' THEN NOW() ELSE NULL END)"
        );
        $query->execute([
            'body' => $body,
            'new_status' => $status,
            'publish_status' => $status,
        ]);
        flash('success', $status === 'published' ? '投稿を公開しました。' : '下書きを保存しました。');
    }
    redirect('/admin/diary/');
}

$editEntry = null;
$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
if ($editId) {
    $query = db()->prepare('SELECT id, body, status FROM diary_entries WHERE id = :id');
    $query->execute(['id' => $editId]);
    $editEntry = $query->fetch() ?: null;
}

$entries = db()->query(
    'SELECT id, body, status, published_at, updated_at FROM diary_entries ORDER BY created_at DESC, id DESC'
)->fetchAll();
$flashes = consume_flashes();
$pageTitle = 'ダイアリー管理｜左側の窓';
require $appRoot . '/src/views/admin-header.php';
?>
<main class="admin-main">
  <header class="admin-heading">
    <div><p class="eyebrow">OWNER'S DESK</p><h1>ダイアリー管理</h1></div>
    <div class="admin-actions">
      <a href="/admin/bbs/">BBS管理</a>
      <a href="/admin/museum/">ミュージアム</a>
      <a href="/diary/" target="_blank" rel="noopener">公開ページを見る</a>
      <form method="post" action="/admin/logout/">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
        <button class="text-button" type="submit">ログアウト</button>
      </form>
    </div>
  </header>

  <?php foreach ($flashes as $flash): ?>
    <p class="form-message <?= $flash['type'] === 'error' ? 'is-error' : 'is-success' ?>" role="status"><?= h((string) $flash['message']) ?></p>
  <?php endforeach; ?>

  <section class="admin-panel">
    <h2><?= $editEntry ? '投稿を編集する' : '新しく書く' ?></h2>
    <form method="post" action="/admin/diary/">
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
      <?php if ($editEntry): ?><input type="hidden" name="id" value="<?= (int) $editEntry['id'] ?>"><?php endif; ?>
      <label>本文<textarea name="body" rows="8" maxlength="5000" required><?= h((string) ($editEntry['body'] ?? '')) ?></textarea></label>
      <label>状態
        <select name="status">
          <option value="published"<?= ($editEntry['status'] ?? 'published') === 'published' ? ' selected' : '' ?>>公開</option>
          <option value="draft"<?= ($editEntry['status'] ?? '') === 'draft' ? ' selected' : '' ?>>下書き</option>
        </select>
      </label>
      <div class="form-buttons">
        <button type="submit"><?= $editEntry ? '更新する' : '保存する' ?></button>
        <?php if ($editEntry): ?><a href="/admin/diary/">編集をやめる</a><?php endif; ?>
      </div>
    </form>
  </section>

  <section class="admin-panel">
    <h2>これまでの投稿</h2>
    <?php if (!$entries): ?>
      <p>まだ投稿はありません。</p>
    <?php else: ?>
      <div class="admin-entry-list">
        <?php foreach ($entries as $entry): ?>
          <article>
            <div>
              <span class="status-badge"><?= $entry['status'] === 'published' ? '公開' : '下書き' ?></span>
              <time><?= h(format_japanese_datetime((string) ($entry['published_at'] ?: $entry['updated_at']))) ?></time>
              <p><?= nl2br(h((string) $entry['body'])) ?></p>
            </div>
            <div class="entry-actions">
              <a href="/admin/diary/?edit=<?= (int) $entry['id'] ?>">編集</a>
              <form method="post" action="/admin/diary/" onsubmit="return confirm('この投稿を削除しますか？')">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int) $entry['id'] ?>">
                <button class="danger-button" type="submit">削除</button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</main>
<?php require $appRoot . '/src/views/admin-footer.php'; ?>
