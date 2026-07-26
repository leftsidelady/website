<?php
declare(strict_types=1);
$projectRoot = dirname(__DIR__, 2); $appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php'; $menuItems = site_menu_items(); $activePath = '/bbs/';
$pageTitle = 'BBS｜左側の窓'; $pageEnglish = 'BULLETIN BOARD SYSTEM'; $pageHeading = 'BBS';
$pageLead = '通りすがりのひとことや、訪問者とのやり取りに使う場所です。';
$pageSections = [
  ['label'=>'NOTICE','title'=>'BBSは準備中です','paragraphs'=>['書き込み、管理者からの返信、迷惑投稿対策を整えてから開放します。'],'accent'=>true],
  ['label'=>'HOUSE RULES','title'=>'窓辺でのお願い','paragraphs'=>['誰かを傷つける書き込みや個人情報の投稿はご遠慮ください。穏やかに話せる場所を目指します。'],'accent'=>false],
];
require $appRoot . '/src/views/header.php'; require $appRoot . '/src/views/basic-page.php'; require $appRoot . '/src/views/footer.php';
