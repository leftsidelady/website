<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <title><?= h($pageTitle ?? '管理画面｜左側の窓') ?></title>
  <link rel="stylesheet" href="<?= h(asset_url('/assets/css/admin.css')) ?>">
</head>
<body class="admin-body">
<a class="skip-link" href="#main">本文へ移動</a>
<div class="admin-shell" id="main">
  <a class="admin-brand" href="/"><strong>左側の窓</strong><small>owner's room</small></a>
