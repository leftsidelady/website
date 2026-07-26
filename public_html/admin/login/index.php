<?php
declare(strict_types=1);
$projectRoot = dirname(__DIR__, 3);
$appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php';

if (current_admin()) {
    redirect('/admin/diary/');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = '画面を読み直して、もう一度お試しください。';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if (attempt_admin_login($username, $password)) {
            redirect('/admin/diary/');
        }
        usleep(400000);
        $error = 'ユーザー名またはパスワードが違います。';
    }
}

$pageTitle = '管理画面ログイン｜左側の窓';
require $appRoot . '/src/views/admin-header.php';
?>
<main class="admin-main">
  <section class="admin-panel admin-login">
    <p class="eyebrow">OWNER ONLY</p>
    <h1>窓の内側へ</h1>
    <p>左側の女だけが使う管理画面です。</p>
    <?php if ($error): ?><p class="form-message is-error" role="alert"><?= h($error) ?></p><?php endif; ?>
    <form method="post" action="/admin/login/">
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
      <label>ユーザー名
        <input name="username" value="<?= h((string) ($_POST['username'] ?? 'leftsidelady')) ?>" autocomplete="username" autocapitalize="none" autocorrect="off" spellcheck="false" required>
      </label>
      <label>パスワード
        <input id="admin-password" type="password" name="password" autocomplete="current-password" autocapitalize="none" autocorrect="off" spellcheck="false" required>
      </label>
      <label class="password-toggle">
        <input type="checkbox" data-password-toggle>
        <span>入力したパスワードを表示する</span>
      </label>
      <button type="submit">ログインする</button>
    </form>
  </section>
</main>
<script>
  const toggle = document.querySelector('[data-password-toggle]');
  const password = document.querySelector('#admin-password');
  toggle?.addEventListener('change', () => {
    password.type = toggle.checked ? 'text' : 'password';
  });
</script>
<?php require $appRoot . '/src/views/admin-footer.php'; ?>
