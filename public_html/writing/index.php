<?php
declare(strict_types=1);

$projectRoot = dirname(__DIR__, 2);
$appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php';

$menuItems = site_menu_items();
$activePath = '/writing/';
$pageTitle = 'note｜左側の窓';
$articles = note_latest_articles();
require $appRoot . '/src/views/header.php';
?>
<main class="content inner-content writing-content" id="top">
  <div class="status-line"><span><i aria-hidden="true"></i> note is open</span><a href="/">home</a></div>
  <header class="page-intro writing-intro">
    <p class="eyebrow">NOTE</p>
    <h1>note</h1>
    <p>noteで公開している文章への入口です。最新の記事を、この窓から読めます。</p>
  </header>

  <section class="note-feed" aria-labelledby="note-feed-title">
    <div class="section-heading"><h2 id="note-feed-title">最新の記事</h2><span>latest 6 notes</span></div>
    <?php if ($articles): ?>
      <div class="note-grid">
        <?php foreach ($articles as $article): ?>
          <article class="note-card">
            <?php if ($article['image_url']): ?>
              <img src="<?= h((string) $article['image_url']) ?>" alt="" loading="lazy" referrerpolicy="no-referrer">
            <?php endif; ?>
            <div class="note-card-copy">
              <p class="card-kicker">NOTE ARTICLE</p>
              <h3><a href="<?= h((string) $article['article_url']) ?>" target="_blank" rel="noopener"><?= h((string) $article['title']) ?></a></h3>
              <?php if ($article['published_at']): ?><time datetime="<?= h(gmdate('Y-m-d', strtotime((string) $article['published_at']))) ?>"><?= h(format_japanese_datetime((string) $article['published_at'])) ?></time><?php endif; ?>
              <a class="note-read-link" href="<?= h((string) $article['article_url']) ?>" target="_blank" rel="noopener">noteで読む <span aria-hidden="true">↗</span></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="note-fallback">
        <p>いまは記事一覧を読み込めません。noteのプロフィールから、公開中の文章をご覧いただけます。</p>
      </div>
    <?php endif; ?>
    <p class="note-profile-link"><a href="<?= h(NOTE_PROFILE_URL) ?>" target="_blank" rel="noopener">noteですべての記事を見る <span aria-hidden="true">↗</span></a></p>
  </section>
</main>
<?php require $appRoot . '/src/views/footer.php'; ?>
