<?php
declare(strict_types=1);
$projectRoot = dirname(__DIR__, 2);
$appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php';
$menuItems = site_menu_items(); $activePath = '/profile/';
$pageTitle = '左側の女｜左側の窓'; $pageEnglish = 'ABOUT THE PERSON'; $pageHeading = '左側の女';
$pageLead = 'この窓を開けたり閉めたりしている人について。詳しい自己紹介は、少しずつ書き足していきます。';
$pageSections = [
  ['label'=>'PROFILE 01','title'=>'ここにいる人','paragraphs'=>['インターネットでは「左側の女」という名前を使っています。','文章を書いたり、写真を撮ったり、気になったものを眺めたりしています。'],'accent'=>false],
  ['label'=>'PROFILE 02','title'=>'この場所でやりたいこと','paragraphs'=>['流れて消えていくものを、少し立ち止まって置いておける場所にしたいと思っています。'],'accent'=>true],
];
require $appRoot . '/src/views/header.php'; require $appRoot . '/src/views/basic-page.php'; require $appRoot . '/src/views/footer.php';
