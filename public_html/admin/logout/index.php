<?php
declare(strict_types=1);
$projectRoot = dirname(__DIR__, 3);
$appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf_token($_POST['csrf_token'] ?? null)) {
    http_response_code(405);
    exit('Method Not Allowed');
}

logout_admin();
redirect('/admin/login/');
