<?php
declare(strict_types=1);

function is_kiriban(int $number): bool
{
    if ($number < 10) {
        return false;
    }

    $digits = (string) $number;
    $isRepeated = count(array_unique(str_split($digits))) === 1;
    $isPalindrome = $number >= 101 && $digits === strrev($digits);
    $isRoundHundred = $number % 100 === 0;

    return $isRepeated || $isPalindrome || $isRoundHundred;
}

function visitor_counter(): array
{
    static $result;
    if (is_array($result)) {
        return $result;
    }

    $cookieName = 'leftwindow_visited';
    $userAgent = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
    $isBot = preg_match('/bot|crawler|spider|slurp|preview|monitor|curl|wget|github/i', $userAgent) === 1;
    $isNewVisitor = empty($_COOKIE[$cookieName]) && !$isBot;

    try {
        $pdo = db();
        $pdo->beginTransaction();
        $pdo->exec('INSERT IGNORE INTO site_counter (id, visitor_count) VALUES (1, 0)');
        if ($isNewVisitor) {
            $pdo->exec('UPDATE site_counter SET visitor_count = visitor_count + 1 WHERE id = 1');
        }
        $count = (int) $pdo->query('SELECT visitor_count FROM site_counter WHERE id = 1')->fetchColumn();
        $pdo->commit();

        if ($isNewVisitor) {
            setcookie($cookieName, '1', [
                'expires' => time() + 31536000,
                'path' => '/',
                'secure' => true,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
    } catch (Throwable $exception) {
        if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log($exception->getMessage());
        $count = 0;
        $isNewVisitor = false;
    }

    $digits = str_pad((string) $count, 6, '0', STR_PAD_LEFT);
    $result = [
        'count' => $count,
        'display' => implode(' ', str_split($digits)),
        'is_kiriban' => $isNewVisitor && is_kiriban($count),
    ];

    return $result;
}
