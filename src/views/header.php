<?php
declare(strict_types=1);
$visitorCounter = visitor_counter();
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="左側の女が文章や日記、写真を置いている小さな個人サイトです。">
  <meta name="theme-color" content="#2A9F9B">
  <title><?= h($pageTitle ?? '左側の窓') ?></title>
  <link rel="stylesheet" href="<?= h(asset_url('/assets/css/site.css')) ?>">
  <link rel="stylesheet" href="<?= h(asset_url('/assets/css/soft-window.css')) ?>">
  <link rel="stylesheet" href="<?= h(asset_url('/assets/css/inner-pages.css')) ?>">
  <link rel="stylesheet" href="<?= h(asset_url('/assets/css/counter.css')) ?>">
  <link rel="stylesheet" href="<?= h(asset_url('/assets/css/bbs.css')) ?>">
  <link rel="stylesheet" href="<?= h(asset_url('/assets/css/museum.css')) ?>">
  <link rel="stylesheet" href="<?= h(asset_url('/assets/css/navigation.css')) ?>">
  <link rel="stylesheet" href="<?= h(asset_url('/assets/css/theme.css')) ?>">
  <link rel="stylesheet" href="<?= h(asset_url('/assets/css/footer-navigation.css')) ?>">
  <script src="<?= h(asset_url('/assets/js/window.js')) ?>" defer></script>
</head>
<body>
<a class="skip-link" href="#top">本文へ移動</a>
<?php if ($visitorCounter['is_kiriban']): ?>
  <section class="kiriban-celebration" role="dialog" aria-modal="true" aria-labelledby="kiriban-title" data-kiriban-celebration>
    <div class="kiriban-card">
      <p class="kiriban-sparkles" aria-hidden="true">✦　°　。　✧</p>
      <p class="kiriban-kicker">CONGRATULATIONS</p>
      <h2 id="kiriban-title">キリ番です！</h2>
      <strong class="kiriban-number"><?= h((string) $visitorCounter['display']) ?></strong>
      <p>窓辺へようこそ。<br>ちょっといいことがありますように。</p>
      <p class="kiriban-invitation">キリ番の記念に、窓辺へ足あとを残しませんか？</p>
      <div class="kiriban-actions">
        <a class="kiriban-bbs-link" href="/bbs/?kiriban=<?= (int) $visitorCounter['count'] ?>">BBSに足あとを残す</a>
        <button type="button" data-kiriban-close>窓を閉じる</button>
      </div>
    </div>
  </section>
<?php endif; ?>
<div class="page-shell">
  <div class="browser-window">
    <header class="titlebar">
      <span class="titlebar-dots" aria-hidden="true"><i></i><i></i><i></i></span>
      <span>leftside - window</span><span aria-hidden="true">✦</span>
    </header>
    <div class="site-grid">
      <aside class="sidebar">
        <a class="brand" href="/" aria-label="左側の窓 ホーム"><strong>左側の窓</strong><small>leftside - window</small></a>
        <nav aria-label="メインメニュー">
          <p class="nav-label">MENU</p>
          <button class="menu-toggle" type="button" aria-expanded="true" aria-controls="site-menu" data-menu-toggle>
            <span>MENU</span>
            <span class="menu-toggle-icon" aria-hidden="true"><i></i><i></i></span>
          </button>
          <ul class="nav-list" id="site-menu">
            <?php foreach ($menuItems as [$number, $label, $detail, $href]): ?>
              <?php $isCurrent = ($activePath ?? '') === $href; ?>
              <li><a href="<?= h($href) ?>"<?= $isCurrent ? ' class="is-current" aria-current="page"' : '' ?>><span><?= h($number) ?></span><strong><?= h($label) ?><small><?= h($detail) ?></small></strong></a></li>
            <?php endforeach; ?>
          </ul>
        </nav>
        <div class="counter">
          <span>you are visitor</span>
          <strong><?= h((string) $visitorCounter['display']) ?></strong>
          <small>since 2026.07.19</small>
          <?php if ($visitorCounter['is_kiriban']): ?>
            <p class="kiriban-message" role="status">✦ キリ番です！<br>窓辺へようこそ。</p>
          <?php endif; ?>
        </div>
      </aside>
