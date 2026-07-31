<?php
declare(strict_types=1);
$projectRoot = dirname(__DIR__, 2); $appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app'; require $appRoot . '/src/bootstrap.php';
start_secure_session();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) { flash('error','画面を読み直して、もう一度お試しください。'); redirect('/museum/'); }
    $photoId = filter_var($_POST['photo_id'] ?? null, FILTER_VALIDATE_INT); $name = trim((string) ($_POST['display_name'] ?? '')); $body = trim((string) ($_POST['body'] ?? '')); $honeypot = trim((string) ($_POST['website'] ?? ''));
    $photoQuery = db()->prepare("SELECT id FROM museum_photos WHERE id = :id AND status = 'published' AND published_at <= NOW()"); $photoQuery->execute(['id'=>$photoId]);
    if (!$photoId || !$photoQuery->fetchColumn() || $name === '' || mb_strlen($name) > 40 || $body === '' || mb_strlen($body) > 1000) { flash('error','お名前は40文字以内、コメントは1〜1000文字で入力してください。'); redirect('/museum/'); }
    $ipHash = bbs_ip_hash(); $status = classify_photo_comment($body, $honeypot, (int) ($_SESSION['museum_form_started'] ?? 0), $ipHash);
    $query = db()->prepare('INSERT INTO photo_comments (photo_id, display_name, body, status, ip_hash) VALUES (:photo_id,:display_name,:body,:status,:ip_hash)');
    $query->execute(['photo_id'=>$photoId,'display_name'=>$name,'body'=>$body,'status'=>$status,'ip_hash'=>$ipHash]); unset($_SESSION['museum_form_started']);
    flash('success', $status === 'visible' ? 'コメントを公開しました。' : 'コメントを受け付けました。確認後に表示される場合があります。'); redirect('/museum/#photo-' . $photoId);
}
$_SESSION['museum_form_started'] ??= time(); $flashes = consume_flashes();
$photos = db()->query("SELECT id, caption, alt_text, photographed_on, published_at FROM museum_photos WHERE status = 'published' AND published_at <= NOW() ORDER BY published_at DESC, id DESC")->fetchAll();
$comments = db()->query("SELECT id, photo_id, display_name, body, created_at FROM photo_comments WHERE status = 'visible' ORDER BY created_at ASC, id ASC")->fetchAll(); $commentsByPhoto = [];
foreach ($comments as $comment) { $commentsByPhoto[(int) $comment['photo_id']][] = $comment; }
$menuItems=site_menu_items(); $activePath='/museum/'; $pageTitle='ミュージアム｜左側の窓'; require $appRoot . '/src/views/header.php';
?>
<main class="content inner-content" id="top"><div class="status-line"><span><i aria-hidden="true"></i> photo room is open</span><a href="/">home</a></div>
<header class="page-intro museum-intro"><p class="eyebrow">PHOTO ROOM</p><h1>ミュージアム</h1><p>見たもの、残しておきたいものを並べる、小さな写真置き場です。</p></header>
<?php foreach ($flashes as $flash): ?><p class="museum-message inline-message <?= $flash['type']==='error'?'is-error':'is-success' ?>" role="status"><?= h((string) $flash['message']) ?></p><?php endforeach; ?>
<section class="museum-gallery" aria-label="写真一覧">
<?php if (!$photos): ?><p class="empty-state">最初の写真を準備しています。</p><?php endif; ?>
<?php foreach ($photos as $photo): ?><article class="museum-photo" id="photo-<?= (int) $photo['id'] ?>"><figure><img src="/media/museum/?id=<?= (int) $photo['id'] ?>" alt="<?= h((string) $photo['alt_text']) ?>" loading="lazy"><figcaption><?php if ($photo['caption']): ?><p><?= nl2br(h((string) $photo['caption'])) ?></p><?php endif; ?><time><?= h((string) ($photo['photographed_on'] ?: format_japanese_datetime((string) $photo['published_at']))) ?></time></figcaption></figure>
<div class="photo-comments"><h2>この写真のそばで</h2><?php foreach ($commentsByPhoto[(int) $photo['id']] ?? [] as $comment): ?><div class="photo-comment"><header><strong><?= h((string) $comment['display_name']) ?></strong><time><?= h(format_japanese_datetime((string) $comment['created_at'])) ?></time></header><p><?= nl2br(h((string) $comment['body'])) ?></p></div><?php endforeach; ?>
<details><summary>コメントを残す</summary><form method="post" action="/museum/"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="photo_id" value="<?= (int) $photo['id'] ?>"><div class="bbs-honeypot" aria-hidden="true"><label>Webサイト<input name="website" tabindex="-1" autocomplete="off"></label></div><label>お名前<input name="display_name" maxlength="40" required></label><label>コメント<textarea name="body" rows="3" maxlength="1000" required></textarea></label><button type="submit">コメントする</button></form></details></div></article><?php endforeach; ?>
</section></main><?php require $appRoot . '/src/views/footer.php'; ?>
