<?php
declare(strict_types=1);
$projectRoot = dirname(__DIR__, 2);
$appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php';
$menuItems = site_menu_items(); $activePath = '/writing/';
$pageTitle = '書いたやつ｜左側の窓'; $pageEnglish = 'WRITING'; $pageHeading = '書いたやつ';
$pageLead = 'noteで公開している文章への入口です。記事一覧の自動表示は、これからこのページに追加します。';
$pageSections = [
  ['label'=>'NOTE','title'=>'noteを読む','paragraphs'=>['いま公開している記事は、noteのプロフィールから読むことができます。'],'link'=>['href'=>'https://note.com/leftsidelady','label'=>'左側の女のnote','external'=>true],'accent'=>true],
  ['label'=>'COMING NEXT','title'=>'記事一覧を準備中','paragraphs'=>['タイトル、公開日、見出し画像を取得して、この窓の中に並べる予定です。'],'accent'=>false],
];
require $appRoot . '/src/views/header.php'; require $appRoot . '/src/views/basic-page.php'; require $appRoot . '/src/views/footer.php';
