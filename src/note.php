<?php
declare(strict_types=1);

const NOTE_RSS_URL = 'https://note.com/leftsidelady/rss';
const NOTE_PROFILE_URL = 'https://note.com/leftsidelady/';
const NOTE_CACHE_TTL_SECONDS = 3600;
const NOTE_FETCH_TIMEOUT_SECONDS = 3;
const NOTE_MAX_ARTICLES = 6;
const NOTE_MAX_RSS_BYTES = 1048576;

/**
 * @return list<array{title: string, article_url: string, published_at: ?string, image_url: ?string}>
 */
function note_latest_articles(): array
{
    try {
        $pdo = db();
        $cached = note_cached_articles($pdo);

        if (note_cache_is_fresh($pdo)) {
            return $cached;
        }

        try {
            note_refresh_cache($pdo);
            return note_cached_articles($pdo);
        } catch (Throwable $exception) {
            error_log('note RSS refresh failed: ' . $exception->getMessage());
            return $cached;
        }
    } catch (Throwable $exception) {
        error_log('note cache unavailable: ' . $exception->getMessage());
        return [];
    }
}

/** @return list<array{title: string, article_url: string, published_at: ?string, image_url: ?string}> */
function note_cached_articles(PDO $pdo): array
{
    $query = $pdo->query(
        'SELECT title, article_url, published_at, image_url
         FROM note_cache
         ORDER BY published_at IS NULL, published_at DESC, id DESC
         LIMIT ' . NOTE_MAX_ARTICLES
    );

    return $query->fetchAll();
}

function note_cache_is_fresh(PDO $pdo): bool
{
    $age = $pdo->query(
        'SELECT TIMESTAMPDIFF(SECOND, MAX(fetched_at), UTC_TIMESTAMP()) FROM note_cache'
    )->fetchColumn();

    return $age !== null && (int) $age >= 0 && (int) $age < NOTE_CACHE_TTL_SECONDS;
}

function note_refresh_cache(PDO $pdo): void
{
    $articles = note_parse_rss(note_fetch_rss());
    if ($articles === []) {
        throw new RuntimeException('RSS に有効な記事がありません。');
    }

    $pdo->beginTransaction();
    try {
        $pdo->exec('DELETE FROM note_cache');
        $insert = $pdo->prepare(
            'INSERT INTO note_cache (article_url, title, published_at, image_url, fetched_at)
             VALUES (:article_url, :title, :published_at, :image_url, UTC_TIMESTAMP())'
        );
        foreach ($articles as $article) {
            $insert->execute($article);
        }
        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}

function note_fetch_rss(): string
{
    if (function_exists('curl_init')) {
        $curl = curl_init(NOTE_RSS_URL);
        if ($curl === false) {
            throw new RuntimeException('cURL を初期化できません。');
        }
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_TIMEOUT => NOTE_FETCH_TIMEOUT_SECONDS,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_USERAGENT => 'leftside-window RSS reader/1.0',
            CURLOPT_HTTPHEADER => ['Accept: application/rss+xml, application/xml, text/xml'],
        ]);
        $rss = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $error = curl_error($curl);
        curl_close($curl);
        if (!is_string($rss) || $status !== 200 || strlen($rss) > NOTE_MAX_RSS_BYTES) {
            throw new RuntimeException('RSS を取得できませんでした。' . ($error !== '' ? ' ' . $error : ''));
        }

        return $rss;
    }

    $context = stream_context_create(['http' => [
        'timeout' => NOTE_FETCH_TIMEOUT_SECONDS,
        'follow_location' => 0,
        'max_redirects' => 0,
        'header' => "Accept: application/rss+xml, application/xml, text/xml\r\nUser-Agent: leftside-window RSS reader/1.0\r\n",
    ]]);
    $stream = @fopen(NOTE_RSS_URL, 'rb', false, $context);
    if ($stream === false) {
        throw new RuntimeException('RSS への接続に失敗しました。');
    }
    $rss = stream_get_contents($stream, NOTE_MAX_RSS_BYTES + 1);
    fclose($stream);
    if (!is_string($rss) || strlen($rss) > NOTE_MAX_RSS_BYTES) {
        throw new RuntimeException('RSS の応答が不正です。');
    }

    return $rss;
}

/** @return list<array{title: string, article_url: string, published_at: ?string, image_url: ?string}> */
function note_parse_rss(string $rss): array
{
    if (preg_match('/<!DOCTYPE|<!ENTITY/i', $rss) === 1) {
        throw new RuntimeException('RSS に許可されない XML 宣言があります。');
    }

    $previousErrors = libxml_use_internal_errors(true);
    try {
        $xml = simplexml_load_string($rss, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA);
        if ($xml === false) {
            throw new RuntimeException('RSS の解析に失敗しました。');
        }

        $items = $xml->channel->item;
        $articles = [];
        foreach ($items as $item) {
            $article = note_article_from_item($item);
            if ($article !== null) {
                $articles[] = $article;
            }
            if (count($articles) === NOTE_MAX_ARTICLES) {
                break;
            }
        }

        return $articles;
    } finally {
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrors);
    }
}

/** @return array{title: string, article_url: string, published_at: ?string, image_url: ?string}|null */
function note_article_from_item(SimpleXMLElement $item): ?array
{
    $title = trim((string) $item->title);
    $articleUrl = trim((string) $item->link);
    if ($title === '' || !note_article_url_is_allowed($articleUrl)) {
        return null;
    }

    $media = $item->children('http://search.yahoo.com/mrss/');
    $imageUrl = '';
    foreach (['content', 'thumbnail'] as $element) {
        if (isset($media->{$element})) {
            $attributes = $media->{$element}->attributes();
            $imageUrl = trim((string) ($attributes['url'] ?? ''));
            if ($imageUrl !== '') {
                break;
            }
        }
    }
    if ($imageUrl === '' && isset($item->enclosure)) {
        $attributes = $item->enclosure->attributes();
        $imageUrl = trim((string) ($attributes['url'] ?? ''));
    }

    return [
        'title' => mb_substr($title, 0, 300),
        'article_url' => $articleUrl,
        'published_at' => note_normalize_date((string) $item->pubDate),
        'image_url' => note_external_url_is_allowed($imageUrl) ? $imageUrl : null,
    ];
}

function note_article_url_is_allowed(string $url): bool
{
    if (!note_external_url_is_allowed($url)) {
        return false;
    }
    $parts = parse_url($url);

    return ($parts['host'] ?? '') === 'note.com'
        && str_starts_with($parts['path'] ?? '', '/leftsidelady/');
}

function note_external_url_is_allowed(string $url): bool
{
    if ($url === '' || strlen($url) > 500 || filter_var($url, FILTER_VALIDATE_URL) === false) {
        return false;
    }
    $parts = parse_url($url);

    return in_array($parts['scheme'] ?? '', ['http', 'https'], true)
        && isset($parts['host'])
        && !isset($parts['user'], $parts['pass']);
}

function note_normalize_date(string $value): ?string
{
    try {
        return (new DateTimeImmutable($value))->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
    } catch (Throwable) {
        return null;
    }
}
