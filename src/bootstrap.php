<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Tokyo');

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function app_config(): array
{
    static $config;
    if (is_array($config)) {
        return $config;
    }

    $localPath = dirname(__DIR__) . '/config/database.local.php';
    $config = is_file($localPath)
        ? require $localPath
        : require dirname(__DIR__) . '/config/database.example.php';

    return $config;
}
