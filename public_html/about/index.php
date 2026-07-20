<?php
declare(strict_types=1);
$projectRoot = dirname(__DIR__, 2); $appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php'; $menuItems = site_menu_items(); $activePath = '/about/';
$pageTitle = 'このサイトについて｜左側の窓'; $pageEnglish = 'ABOUT THIS SITE'; $pageHeading = 'このサイトについて';
$pageLead = '「左側の窓」は、少し昔の個人サイトを思い出す要素を、いまの読みやすさで作り直す場所です。';
$pageSections = [
  ['label'=>'CONCEPT','title'=>'窓の名前','paragraphs'=>['Webサイトを表示するwindowと、外を眺める窓。運営者の名前「左側の女」を重ねて、「左側の窓」と名付けました。'],'accent'=>true],
  ['label'=>'INFORMATION','title'=>'利用について','paragraphs'=>['掲載する文章や写真の権利は、それぞれの作者に帰属します。掲示板とコメントの利用上の注意は、機能公開時に掲載します。'],'accent'=>false],
];
require $appRoot . '/src/views/header.php'; require $appRoot . '/src/views/basic-page.php'; require $appRoot . '/src/views/footer.php';
