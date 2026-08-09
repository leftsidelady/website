<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $database = app_config()['database'] ?? [];
    foreach (['host', 'name', 'user', 'password'] as $key) {
        if (!array_key_exists($key, $database)) {
            throw new RuntimeException('データベース設定が不足しています。');
        }
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $database['host'],
        (int) ($database['port'] ?? 3306),
        $database['name'],
        $database['charset'] ?? 'utf8mb4'
    );

    $pdo = new PDO($dsn, $database['user'], $database['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec("SET time_zone = '+00:00'");

    return $pdo;
}

function initialize_database(string $schemaPath, string $username, string $passwordHash): void
{
    $schema = file_get_contents($schemaPath);
    if ($schema === false) {
        throw new RuntimeException('データベース定義を読み込めません。');
    }

    $statements = preg_split('/;\s*(?:\r?\n|$)/', $schema) ?: [];
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if ($statement !== '') {
            db()->exec($statement);
        }
    }

    $columnQuery = db()->prepare(
        "SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'bbs_posts' AND COLUMN_NAME = 'is_admin'"
    );
    $columnQuery->execute();
    if ((int) $columnQuery->fetchColumn() === 0) {
        db()->exec('ALTER TABLE bbs_posts ADD COLUMN is_admin TINYINT(1) NOT NULL DEFAULT 0 AFTER status');
    }
    db()->exec(
        "ALTER TABLE bbs_posts
         MODIFY status ENUM('visible','pending','hidden','spam') NOT NULL DEFAULT 'visible'"
    );
    db()->exec(
        "ALTER TABLE photo_comments
         MODIFY status ENUM('visible','pending','hidden','spam') NOT NULL DEFAULT 'visible'"
    );

    $query = db()->prepare(
        'INSERT INTO admins (username, password_hash)
         VALUES (:username, :password_hash)
         ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)'
    );
    $query->execute([
        'username' => $username,
        'password_hash' => $passwordHash,
    ]);
}
