<?php
declare(strict_types=1);

function bbs_ip_hash(): string
{
    $database = app_config()['database'] ?? [];
    $key = (string) ($database['ip_hash_key'] ?? $database['password'] ?? '');
    $address = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');

    return hash_hmac('sha256', $address, $key);
}

function classify_bbs_post(string $body, string $honeypot, int $startedAt, string $ipHash): string
{
    if ($honeypot !== '') {
        return 'spam';
    }

    $elapsed = time() - $startedAt;
    $urlCount = preg_match_all('~https?://|www\.~iu', $body);
    $hasLongRepeat = preg_match('/(.)\1{9,}/u', $body) === 1;
    $hasSpamPhrase = preg_match('/casino|viagra|crypto\s*profit|seo\s*service|フォロワー.{0,8}購入/iu', $body) === 1;

    if ($urlCount >= 5 || $hasSpamPhrase) {
        return 'spam';
    }

    $recent = db()->prepare(
        'SELECT COUNT(*) FROM bbs_posts
         WHERE ip_hash = :ip_hash AND created_at >= DATE_SUB(NOW(), INTERVAL 60 SECOND)'
    );
    $recent->execute(['ip_hash' => $ipHash]);

    $duplicate = db()->prepare(
        'SELECT COUNT(*) FROM bbs_posts
         WHERE ip_hash = :ip_hash AND body = :body AND created_at >= DATE_SUB(NOW(), INTERVAL 1 DAY)'
    );
    $duplicate->execute(['ip_hash' => $ipHash, 'body' => $body]);

    if (
        $elapsed < 3
        || $elapsed > 86400
        || $urlCount >= 2
        || $hasLongRepeat
        || (int) $recent->fetchColumn() > 0
        || (int) $duplicate->fetchColumn() > 0
    ) {
        return 'pending';
    }

    return 'visible';
}

function bbs_status_label(string $status): string
{
    return match ($status) {
        'visible' => '公開',
        'pending' => '保留',
        'hidden' => '非表示',
        'spam' => '迷惑投稿',
        default => '不明',
    };
}
