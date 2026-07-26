<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="左側の女が文章や日記、写真を置いている小さな個人サイトです。">
  <meta name="theme-color" content="#f4f0e7">
  <title><?= h($pageTitle ?? '左側の窓') ?></title>
  <link rel="stylesheet" href="<?= h(asset_url('/assets/css/site.css')) ?>">
  <link rel="stylesheet" href="<?= h(asset_url('/assets/css/soft-window.css')) ?>">
  <link rel="stylesheet" href="<?= h(asset_url('/assets/css/inner-pages.css')) ?>">
  <script src="<?= h(asset_url('/assets/js/window.js')) ?>" defer></script>
</head>
<body>
<a class="skip-link" href="#top">本文へ移動</a>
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
          <ul class="nav-list">
            <?php foreach ($menuItems as [$number, $label, $detail, $href]): ?>
              <?php $isCurrent = ($activePath ?? '') === $href; ?>
              <li><a href="<?= h($href) ?>"<?= $isCurrent ? ' class="is-current" aria-current="page"' : '' ?>><span><?= h($number) ?></span><strong><?= h($label) ?><small><?= h($detail) ?></small></strong></a></li>
            <?php endforeach; ?>
          </ul>
        </nav>
        <div class="counter"><span>you are visitor</span><strong>0 0 0 0 0 1</strong><small>since 2026.07.19</small></div>
      </aside>
