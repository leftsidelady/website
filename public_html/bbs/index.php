<?php
declare(strict_types=1);

$projectRoot = dirname(__DIR__, 2);
$appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php';

$admin = current_admin();
start_secure_session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        flash('error', '画面を読み直して、もう一度お試しください。');
        redirect('/bbs/');
    }

    $action = (string) ($_POST['action'] ?? 'visitor_post');
    if ($action === 'admin_reply') {
        require_admin();
        $parentId = filter_var($_POST['parent_id'] ?? null, FILTER_VALIDATE_INT);
        $body = trim((string) ($_POST['body'] ?? ''));
        if (!$parentId || $body === '' || mb_strlen($body) > 2000) {
            flash('error', '返信は1文字以上、2000文字以内で入力してください。');
            redirect('/bbs/');
        }

        $parentQuery = db()->prepare("SELECT id FROM bbs_posts WHERE id = :id AND parent_id IS NULL LIMIT 1");
        $parentQuery->execute(['id' => $parentId]);
        if (!$parentQuery->fetchColumn()) {
            flash('error', '返信先の投稿が見つかりません。');
            redirect('/bbs/');
        }

        $query = db()->prepare(
            "INSERT INTO bbs_posts (display_name, body, parent_id, status, is_admin)
             VALUES ('左側の女', :body, :parent_id, 'visible', 1)"
        );
        $query->execute(['body' => $body, 'parent_id' => $parentId]);
        flash('success', '返信を公開しました。');
        redirect('/bbs/#post-' . $parentId);
    }

    $displayName = trim((string) ($_POST['display_name'] ?? ''));
    $body = trim((string) ($_POST['body'] ?? ''));
    $honeypot = trim((string) ($_POST['website'] ?? ''));
    $startedAt = (int) ($_SESSION['bbs_form_started'] ?? 0);
    $isReply = $action === 'visitor_reply';
    $parentId = $isReply ? filter_var($_POST['parent_id'] ?? null, FILTER_VALIDATE_INT) : null;
    $redirectTarget = $isReply && $parentId ? '/bbs/#post-' . $parentId : '/bbs/#bbs-form';

    if ($displayName === '' || mb_strlen($displayName) > 40) {
        flash('error', 'お名前は1文字以上、40文字以内で入力してください。');
        redirect($redirectTarget);
    }
    if ($body === '' || mb_strlen($body) > 2000) {
        flash('error', '本文は1文字以上、2000文字以内で入力してください。');
        redirect($redirectTarget);
    }
    if ($isReply) {
        $parentQuery = db()->prepare(
            "SELECT id FROM bbs_posts
             WHERE id = :id AND parent_id IS NULL AND status = 'visible'
             LIMIT 1"
        );
        $parentQuery->execute(['id' => $parentId]);
        if (!$parentId || !$parentQuery->fetchColumn()) {
            flash('error', '返信先の投稿が見つかりません。');
            redirect('/bbs/');
        }
    }

    $ipHash = bbs_ip_hash();
    $status = classify_bbs_post($body, $honeypot, $startedAt, $ipHash);
    $query = db()->prepare(
        'INSERT INTO bbs_posts (display_name, body, parent_id, status, ip_hash)
         VALUES (:display_name, :body, :parent_id, :status, :ip_hash)'
    );
    $query->execute([
        'display_name' => $displayName,
        'body' => $body,
        'parent_id' => $parentId ?: null,
        'status' => $status,
        'ip_hash' => $ipHash,
    ]);
    unset($_SESSION['bbs_form_started']);

    if ($status === 'visible') {
        flash('success', $isReply ? '返信を公開しました。' : '書き込みを窓辺に置きました。');
    } else {
        flash('success', '書き込みを受け付けました。確認後に表示される場合があります。');
    }
    redirect($redirectTarget);
}

$_SESSION['bbs_form_started'] ??= time();
$flashes = consume_flashes();
$kiribanInput = $_GET['kiriban'] ?? null;
$kiribanMessage = is_string($kiribanInput) && preg_match('/\A\d{1,19}\z/D', $kiribanInput) === 1
    ? 'キリ番「' . $kiribanInput . '」を踏みました！'
    : '';
$posts = db()->query(
    "SELECT id, display_name, body, parent_id, is_admin, created_at
     FROM bbs_posts
     WHERE status = 'visible'
     ORDER BY COALESCE(parent_id, id) DESC, parent_id IS NOT NULL ASC, created_at ASC, id ASC"
)->fetchAll();

$threads = [];
foreach ($posts as $post) {
    if ($post['parent_id'] === null) {
        $post['replies'] = [];
        $threads[(int) $post['id']] = $post;
    } elseif (isset($threads[(int) $post['parent_id']])) {
        $threads[(int) $post['parent_id']]['replies'][] = $post;
    }
}

$menuItems = site_menu_items();
$activePath = '/bbs/';
$pageTitle = 'BBS｜左側の窓';
require $appRoot . '/src/views/header.php';
?>
<main class="content inner-content" id="top">
  <div class="status-line"><span><i aria-hidden="true"></i> bulletin board is open</span><a href="/">home</a></div>
  <header class="page-intro bbs-intro">
    <p class="eyebrow">BULLETIN BOARD SYSTEM</p>
    <h1>BBS</h1>
    <p>通りすがりのひとことや、訪問者とのやり取りに使う場所です。</p>
  </header>

  <section class="bbs-notice" aria-labelledby="bbs-rules-title">
    <p class="card-kicker">HOUSE RULES</p>
    <h2 id="bbs-rules-title">窓辺でのお願い</h2>
    <p>誰かを傷つける内容、個人情報、宣伝だけの投稿はご遠慮ください。疑わしい書き込みは確認後に公開します。</p>
  </section>

  <section class="bbs-composer" id="bbs-form" aria-labelledby="bbs-form-title">
    <p class="card-kicker">LEAVE A MESSAGE</p>
    <h2 id="bbs-form-title">ひとこと書いていく</h2>
    <?php foreach ($flashes as $flash): ?>
      <p class="inline-message <?= $flash['type'] === 'error' ? 'is-error' : 'is-success' ?>" role="status"><?= h((string) $flash['message']) ?></p>
    <?php endforeach; ?>
    <form method="post" action="/bbs/">
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
      <div class="bbs-honeypot" aria-hidden="true"><label>Webサイト<input name="website" tabindex="-1" autocomplete="off"></label></div>
      <label>お名前<input name="display_name" maxlength="40" autocomplete="nickname" required></label>
      <label>本文<textarea name="body" rows="5" maxlength="2000" required><?= h($kiribanMessage) ?></textarea></label>
      <div class="bbs-submit"><small>通常はすぐ公開されます。</small><button type="submit">書き込む</button></div>
    </form>
  </section>

  <section class="bbs-threads" aria-label="BBSの書き込み">
    <?php if (!$threads): ?>
      <p class="empty-state">まだ書き込みはありません。最初の足あとをどうぞ。</p>
    <?php else: ?>
      <?php foreach ($threads as $thread): ?>
        <article class="bbs-thread" id="post-<?= (int) $thread['id'] ?>">
          <header><strong><?= h((string) $thread['display_name']) ?></strong><time><?= h(format_japanese_datetime((string) $thread['created_at'])) ?></time><a href="#post-<?= (int) $thread['id'] ?>">No.<?= (int) $thread['id'] ?></a></header>
          <div class="bbs-body"><?= nl2br(h((string) $thread['body'])) ?></div>
          <?php foreach ($thread['replies'] as $reply): ?>
            <div class="bbs-reply<?= $reply['is_admin'] ? ' is-owner' : '' ?>">
              <header><strong><?= h((string) $reply['display_name']) ?></strong><time><?= h(format_japanese_datetime((string) $reply['created_at'])) ?></time></header>
              <div class="bbs-body"><?= nl2br(h((string) $reply['body'])) ?></div>
            </div>
          <?php endforeach; ?>
          <?php if (!$admin): ?>
            <details class="bbs-reply-form"><summary>この話題に返信する</summary>
              <form method="post" action="/bbs/">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="action" value="visitor_reply">
                <input type="hidden" name="parent_id" value="<?= (int) $thread['id'] ?>">
                <div class="bbs-honeypot" aria-hidden="true"><label>Webサイト<input name="website" tabindex="-1" autocomplete="off"></label></div>
                <label>お名前<input name="display_name" maxlength="40" autocomplete="nickname" required></label>
                <label>返信<textarea name="body" rows="3" maxlength="2000" required></textarea></label>
                <div class="bbs-reply-actions"><small>通常はすぐ公開されます。</small><button type="submit">返信する</button></div>
              </form>
            </details>
          <?php endif; ?>
          <?php if ($admin): ?>
            <details class="bbs-reply-form"><summary>管理者として返信する</summary>
              <form method="post" action="/bbs/">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <input type="hidden" name="action" value="admin_reply">
                <input type="hidden" name="parent_id" value="<?= (int) $thread['id'] ?>">
                <textarea name="body" rows="3" maxlength="2000" required></textarea>
                <button type="submit">返信する</button>
              </form>
            </details>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>
</main>
<?php require $appRoot . '/src/views/footer.php'; ?>
