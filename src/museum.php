<?php
declare(strict_types=1);

function museum_store_upload(array $file, string $storageDirectory): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('画像を受け取れませんでした。');
    }
    if ((int) ($file['size'] ?? 0) < 1 || (int) $file['size'] > 8 * 1024 * 1024) {
        throw new RuntimeException('画像は8MB以内にしてください。');
    }

    $temporaryPath = (string) ($file['tmp_name'] ?? '');
    if (!is_uploaded_file($temporaryPath)) {
        throw new RuntimeException('アップロードされたファイルを確認できません。');
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($extensions[$mime]) || getimagesize($temporaryPath) === false) {
        throw new RuntimeException('JPEG、PNG、WebP形式の画像を選んでください。');
    }

    if (!is_dir($storageDirectory) && !mkdir($storageDirectory, 0755, true) && !is_dir($storageDirectory)) {
        throw new RuntimeException('画像保存場所を準備できませんでした。');
    }

    $filename = bin2hex(random_bytes(20)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($temporaryPath, $storageDirectory . '/' . $filename)) {
        throw new RuntimeException('画像を保存できませんでした。');
    }
    return $filename;
}

function museum_delete_file(string $storageDirectory, string $filename): void
{
    if ($filename !== '' && basename($filename) === $filename) {
        $path = $storageDirectory . '/' . $filename;
        if (is_file($path)) {
            unlink($path);
        }
    }
}

function classify_photo_comment(string $body, string $honeypot, int $startedAt, string $ipHash): string
{
    if ($honeypot !== '') {
        return 'spam';
    }
    $elapsed = time() - $startedAt;
    $urlCount = preg_match_all('~https?://|www\.~iu', $body);
    $spamPhrase = preg_match('/casino|viagra|crypto\s*profit|seo\s*service|フォロワー.{0,8}購入/iu', $body) === 1;
    if ($urlCount >= 5 || $spamPhrase) {
        return 'spam';
    }

    $recent = db()->prepare(
        'SELECT COUNT(*) FROM photo_comments WHERE ip_hash = :ip_hash AND created_at >= DATE_SUB(NOW(), INTERVAL 60 SECOND)'
    );
    $recent->execute(['ip_hash' => $ipHash]);
    if ($elapsed < 3 || $elapsed > 86400 || $urlCount >= 2 || (int) $recent->fetchColumn() > 0) {
        return 'pending';
    }
    return 'visible';
}
