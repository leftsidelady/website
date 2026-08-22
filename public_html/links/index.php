<?php
declare(strict_types=1);

$projectRoot = dirname(__DIR__, 2);
$appRoot = is_dir($projectRoot . '/src') ? $projectRoot : $projectRoot . '/_leftwindow_app';
require $appRoot . '/src/bootstrap.php';

$menuItems = site_menu_items();
$activePath = '/links/';
$pageTitle = 'リンク｜左側の窓';
$links = [
    ['name' => '面白法人カヤック', 'url' => 'https://www.kayac.com/', 'domain' => 'kayac.com'],
    ['name' => 'すごいWEB', 'url' => 'https://sugoiweb.nezihiko.com/', 'domain' => 'sugoiweb.nezihiko.com'],
    ['name' => '29g', 'url' => 'https://29g.net/', 'domain' => '29g.net'],
    ['name' => 'オモコロ', 'url' => 'https://omocoro.jp/', 'domain' => 'omocoro.jp'],
    ['name' => '洒落怖超まとめ・人気作', 'url' => 'https://dangi.link/category/%E4%BA%BA%E6%B0%97%E4%BD%9C/', 'domain' => 'dangi.link'],
];
require $appRoot . '/src/views/header.php';
?>
<main class="content inner-content links-content" id="top">
  <div class="status-line"><span><i aria-hidden="true"></i> links are open</span><a href="/">home</a></div>
  <header class="page-intro links-intro">
    <p class="eyebrow">LINKS</p>
    <h1>リンク</h1>
    <p>好きなWebサイトや、ときどき訪れたくなる場所の寄せ集めです。</p>
  </header>

  <section class="bookmark-section" aria-labelledby="bookmark-title">
    <div class="section-heading"><h2 id="bookmark-title">お気に入りリンク集</h2><span>bookmarks</span></div>
    <ol class="bookmark-list">
      <?php foreach ($links as $link): ?>
        <li class="bookmark-item">
          <article>
            <h3><a href="<?= h($link['url']) ?>" target="_blank" rel="noopener noreferrer"><?= h($link['name']) ?> <span aria-hidden="true">↗</span></a></h3>
            <p class="bookmark-domain"><?= h($link['domain']) ?></p>
            <?php if (!empty($link['description'])): ?><p class="bookmark-description"><?= h($link['description']) ?></p><?php endif; ?>
          </article>
        </li>
      <?php endforeach; ?>
    </ol>
  </section>

  <section class="link-policy" aria-labelledby="link-policy-title">
    <p class="card-kicker">LINK POLICY</p>
    <h2 id="link-policy-title">このサイトへのリンク</h2>
    <p>「左側の窓」へのリンクは自由です。公開後、リンク用の小さなバナーも用意する予定です。</p>
  </section>
</main>
<?php require $appRoot . '/src/views/footer.php'; ?>
