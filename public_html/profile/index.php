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
    <p>この窓を開けたり閉めたりしている人について。詳しい自己紹介は、少しずつ書き足していきます。</p>
  </header>
  <section class="profile-feature" aria-labelledby="profile-feature-title">
    <figure class="profile-photo"><img src="<?= h(asset_url('/assets/images/profile-window.jpg')) ?>" alt="窓辺にいる左側の女" width="1254" height="1254"></figure>
    <div class="profile-copy">
      <p class="card-kicker">PROFILE 01</p>
      <h2 id="profile-feature-title">ここにいる人</h2>
      <p>インターネットでは「左側の女」という名前を使っています。</p>
      <p>文章を書いたり、写真を撮ったり、気になったものを眺めたりしています。</p>
    </div>
  </section>
  <section class="profile-section">
    <p class="card-kicker">PROFILE 02</p>
    <h2>この場所でやりたいこと</h2>
    <p>流れて消えていくものを、少し立ち止まって置いておける場所にしたいと思っています。</p>
  </section>
</main>
<?php require $appRoot . '/src/views/footer.php'; ?>
