<?php
declare(strict_types=1);
$projectRoot = dirname(__DIR__, 2);
$appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php';

redirect(current_admin() ? '/admin/diary/' : '/admin/login/');
