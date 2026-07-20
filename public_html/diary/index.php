<?php
declare(strict_types=1);
$projectRoot = dirname(__DIR__, 2); $appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php'; $menuItems = site_menu_items(); $activePath = '/diary/';
$pageTitle = 'ダイアリー｜左側の窓'; $pageEnglish = 'ONE-PERSON TIMELINE'; $pageHeading = 'ダイアリー';
$pageLead = '左側の女だけが書き込む、一人だけの小さなタイムラインです。';
$pageSections = [
  ['label'=>'LATEST','title'=>'まだ何もありません','paragraphs'=>['管理画面と投稿機能を準備しています。ここには新しいひとりごとから順に並びます。'],'accent'=>true],
  ['label'=>'ABOUT','title'=>'短い日記の置き場','paragraphs'=>['長い文章になる前のことや、その日に見たものを気軽に残します。'],'accent'=>false],
];
require $appRoot . '/src/views/header.php'; require $appRoot . '/src/views/basic-page.php'; require $appRoot . '/src/views/footer.php';
