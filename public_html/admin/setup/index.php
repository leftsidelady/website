<?php
declare(strict_types=1);
$projectRoot = dirname(__DIR__, 3);
$appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
$setupPath = $appRoot . '/config/setup.local.php';

if (!is_file($setupPath)) {
    http_response_code(404);
    exit('Not Found');
}

$setup = require $setupPath;
$providedToken = $_SERVER['HTTP_X_LEFTWINDOW_SETUP'] ?? '';
if (!is_string($providedToken) || !hash_equals((string) ($setup['token'] ?? ''), $providedToken)) {
    http_response_code(404);
    exit('Not Found');
}

require $appRoot . '/src/bootstrap.php';

try {
    initialize_database(
        $appRoot . '/database/schema.sql',
        (string) $setup['username'],
        (string) $setup['password_hash']
    );
    if (!unlink($setupPath)) {
        throw new RuntimeException('一時セットアップファイルを削除できませんでした。');
    }
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'SETUP_OK';
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    echo 'SETUP_FAILED';
}
