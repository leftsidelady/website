<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Tokyo');

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/counter.php';
require_once __DIR__ . '/bbs.php';
require_once __DIR__ . '/museum.php';
require_once __DIR__ . '/note.php';

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function site_menu_items(): array
{
    return [
        ['01', '左側の女', '自己紹介', '/profile/'],
        ['02', 'note', '最新記事', '/writing/'],
        ['03', 'ダイアリー', 'ひとりごと', '/diary/'],
        ['04', 'BBS', '訪問者の書き込み', '/bbs/'],
        ['05', 'リンク', '好きなwebサイト', '/links/'],
        ['06', 'ミュージアム', '写真置き場', '/museum/'],
        ['07', 'このサイトについて', 'サイト概要', '/about/'],
    ];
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

function redirect(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function format_japanese_datetime(?string $value): string
{
    if (!$value) {
        return '';
    }

    $utc = new DateTimeZone('UTC');
    $japan = new DateTimeZone('Asia/Tokyo');

    return (new DateTimeImmutable($value, $utc))
        ->setTimezone($japan)
        ->format('Y.m.d H:i');
}

function asset_url(string $path): string
{
    $normalizedPath = '/' . ltrim($path, '/');
    $documentRoot = rtrim((string) ($_SERVER['DOCUMENT_ROOT'] ?? ''), '/');
    $filePath = $documentRoot . $normalizedPath;
    $version = is_file($filePath) ? (string) filemtime($filePath) : '1';

    return $normalizedPath . '?v=' . rawurlencode($version);
}
