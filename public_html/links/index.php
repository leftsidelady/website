<?php
declare(strict_types=1);
$projectRoot = dirname(__DIR__, 2); $appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php'; $menuItems = site_menu_items(); $activePath = '/links/';
$pageTitle = 'リンク｜左側の窓'; $pageEnglish = 'LINKS'; $pageHeading = 'リンク';
$pageLead = '好きなWebサイトや、ときどき訪れたくなる場所の寄せ集めです。';
$pageSections = [
  ['label'=>'BOOKMARKS','title'=>'ただいま選定中','paragraphs'=>['紹介したいWebサイトを少しずつ集めています。リンク先への敬意を忘れずに掲載します。'],'accent'=>true],
  ['label'=>'LINK POLICY','title'=>'このサイトへのリンク','paragraphs'=>['「左側の窓」へのリンクは自由です。公開後、リンク用の小さなバナーも用意する予定です。'],'accent'=>false],
];
require $appRoot . '/src/views/header.php'; require $appRoot . '/src/views/basic-page.php'; require $appRoot . '/src/views/footer.php';
