<?php
declare(strict_types=1);
$projectRoot = dirname(__DIR__, 2); $appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php'; $menuItems = site_menu_items(); $activePath = '/museum/';
$pageTitle = 'ミュージアム｜左側の窓'; $pageEnglish = 'PHOTO ROOM'; $pageHeading = 'ミュージアム';
$pageLead = '見たもの、残しておきたいものを並べる、小さな写真置き場です。';
$pageSections = [
  ['label'=>'GALLERY','title'=>'展示準備中','paragraphs'=>['管理者だけが写真を追加できる仕組みを準備しています。写真が増えたら、ここに静かに並びます。'],'accent'=>true],
  ['label'=>'COMMENTS','title'=>'写真のそばで話す','paragraphs'=>['公開した写真には、訪問者が短いコメントを残せるようにする予定です。'],'accent'=>false],
];
require $appRoot . '/src/views/header.php'; require $appRoot . '/src/views/basic-page.php'; require $appRoot . '/src/views/footer.php';
