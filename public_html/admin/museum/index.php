<?php
declare(strict_types=1);
$projectRoot = dirname(__DIR__, 3);
$appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php';
require_admin();
$storageDirectory = $appRoot . '/storage/uploads/museum';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        flash('error', '画面を読み直して、もう一度お試しください。');
        redirect('/admin/museum/');
    }
    $action = (string) ($_POST['action'] ?? 'upload');
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

    if ($action === 'delete' && $id) {
        $query = db()->prepare('SELECT image_path FROM museum_photos WHERE id = :id');
        $query->execute(['id' => $id]);
        $filename = (string) ($query->fetchColumn() ?: '');
        db()->prepare('DELETE FROM museum_photos WHERE id = :id')->execute(['id' => $id]);
        museum_delete_file($storageDirectory, $filename);
        flash('success', '写真を削除しました。');
        redirect('/admin/museum/');
    }

    if ($action === 'status' && $id) {
        $status = ($_POST['status'] ?? '') === 'published' ? 'published' : 'draft';
        $query = db()->prepare(
            "UPDATE museum_photos SET status = :status,
             published_at = CASE WHEN :publish_status = 'published' AND published_at IS NULL THEN NOW() WHEN :draft_status = 'draft' THEN NULL ELSE published_at END
             WHERE id = :id"
        );
        $query->execute(['status'=>$status,'publish_status'=>$status,'draft_status'=>$status,'id'=>$id]);
        flash('success', '公開状態を更新しました。');
        redirect('/admin/museum/');
    }

    $caption = trim((string) ($_POST['caption'] ?? ''));
    $altText = trim((string) ($_POST['alt_text'] ?? ''));
    $photographedOn = trim((string) ($_POST['photographed_on'] ?? '')) ?: null;
    $status = ($_POST['status'] ?? '') === 'published' ? 'published' : 'draft';
    if ($altText === '' || mb_strlen($altText) > 300 || mb_strlen($caption) > 3000) {
        flash('error', '写真の説明は必須・300文字以内、キャプションは3000文字以内です。');
        redirect('/admin/museum/');
    }

    try {
        $filename = museum_store_upload($_FILES['image'] ?? [], $storageDirectory);
        $query = db()->prepare(
            "INSERT INTO museum_photos (image_path, thumbnail_path, caption, alt_text, photographed_on, status, published_at)
             VALUES (:image_path, :thumbnail_path, :caption, :alt_text, :photographed_on, :status,
             CASE WHEN :publish_status = 'published' THEN NOW() ELSE NULL END)"
        );
        $query->execute([
            'image_path'=>$filename,'thumbnail_path'=>$filename,'caption'=>$caption ?: null,
            'alt_text'=>$altText,'photographed_on'=>$photographedOn,'status'=>$status,'publish_status'=>$status,
        ]);
        flash('success', $status === 'published' ? '写真を公開しました。' : '写真を下書き保存しました。');
    } catch (Throwable $exception) {
        error_log($exception->getMessage());
        flash('error', $exception instanceof RuntimeException ? $exception->getMessage() : '写真を保存できませんでした。');
    }
    redirect('/admin/museum/');
}

$photos = db()->query('SELECT id, caption, alt_text, status, photographed_on, published_at, created_at FROM museum_photos ORDER BY created_at DESC, id DESC')->fetchAll();
$comments = db()->query("SELECT c.id, c.photo_id, c.display_name, c.body, c.status, c.created_at FROM photo_comments c ORDER BY c.created_at DESC")->fetchAll();
$flashes = consume_flashes();
$pageTitle = 'ミュージアム管理｜左側の窓';
require $appRoot . '/src/views/admin-header.php';
?>
<main class="admin-main">
  <header class="admin-heading"><div><p class="eyebrow">OWNER'S DESK</p><h1>ミュージアム管理</h1></div><div class="admin-actions"><a href="/admin/diary/">ダイアリー</a><a href="/admin/bbs/">BBS</a><a href="/museum/" target="_blank" rel="noopener">公開ページ</a></div></header>
  <?php foreach ($flashes as $flash): ?><p class="form-message <?= $flash['type'] === 'error' ? 'is-error' : 'is-success' ?>" role="status"><?= h((string) $flash['message']) ?></p><?php endforeach; ?>
  <section class="admin-panel"><h2>写真を追加する</h2>
    <form method="post" action="/admin/museum/" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
      <label>写真（JPEG・PNG・WebP、8MB以内）<input type="file" name="image" accept="image/jpeg,image/png,image/webp" required></label>
      <label>写真の説明（画面読み上げ用）<input name="alt_text" maxlength="300" required></label>
      <label>キャプション<textarea name="caption" rows="4" maxlength="3000"></textarea></label>
      <label>撮影日<input type="date" name="photographed_on"></label>
      <label>状態<select name="status"><option value="published">公開</option><option value="draft">下書き</option></select></label>
      <button type="submit">写真を保存する</button>
    </form>
  </section>
  <section class="admin-panel"><h2>写真一覧</h2><div class="museum-admin-grid">
    <?php foreach ($photos as $photo): ?><article>
      <img src="/media/museum/?id=<?= (int) $photo['id'] ?>" alt="<?= h((string) $photo['alt_text']) ?>" loading="lazy">
      <p><span class="status-badge"><?= $photo['status'] === 'published' ? '公開' : '下書き' ?></span><?= h((string) ($photo['caption'] ?: $photo['alt_text'])) ?></p>
      <div class="entry-actions"><form method="post" action="/admin/museum/"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= (int) $photo['id'] ?>"><button type="submit" name="status" value="<?= $photo['status'] === 'published' ? 'draft' : 'published' ?>"><?= $photo['status'] === 'published' ? '下書きへ' : '公開する' ?></button></form>
      <form method="post" action="/admin/museum/" onsubmit="return confirm('写真とコメントを削除しますか？')"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $photo['id'] ?>"><button class="danger-button" type="submit">削除</button></form></div>
    </article><?php endforeach; ?>
  </div><?php if (!$photos): ?><p>まだ写真はありません。</p><?php endif; ?></section>
  <section class="admin-panel"><h2>コメント管理</h2><?php if (!$comments): ?><p>コメントはありません。</p><?php endif; ?>
    <div class="admin-entry-list"><?php foreach ($comments as $comment): ?><article><div><span class="status-badge status-<?= h((string) $comment['status']) ?>"><?= h(bbs_status_label((string) $comment['status'])) ?></span><strong><?= h((string) $comment['display_name']) ?></strong><p><?= nl2br(h((string) $comment['body'])) ?></p></div><div class="entry-actions">
      <form method="post" action="/admin/museum/comments/"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int) $comment['id'] ?>"><button type="submit" name="status" value="visible">公開</button><button type="submit" name="status" value="hidden">非表示</button><button class="danger-button" type="submit" name="status" value="spam">迷惑</button><button class="danger-button" type="submit" name="action" value="delete">削除</button></form>
    </div></article><?php endforeach; ?></div>
  </section>
</main>
<?php require $appRoot . '/src/views/admin-footer.php'; ?>
