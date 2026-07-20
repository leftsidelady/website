<?php declare(strict_types=1); ?>
<main class="content inner-content" id="top">
  <div class="status-line">
    <span><i aria-hidden="true"></i> <?= h($statusText ?? 'window is open') ?></span>
    <a href="/">home</a>
  </div>
  <header class="page-intro">
    <p class="eyebrow"><?= h($pageEnglish) ?></p>
    <h1><?= h($pageHeading) ?></h1>
    <p><?= h($pageLead) ?></p>
  </header>
  <div class="page-sections">
    <?php foreach ($pageSections as $section): ?>
      <section class="page-section<?= !empty($section['accent']) ? ' has-accent' : '' ?>">
        <?php if (!empty($section['label'])): ?><p class="card-kicker"><?= h($section['label']) ?></p><?php endif; ?>
        <h2><?= h($section['title']) ?></h2>
        <?php foreach ($section['paragraphs'] as $paragraph): ?><p><?= h($paragraph) ?></p><?php endforeach; ?>
        <?php if (!empty($section['link'])): ?>
          <a class="page-link" href="<?= h($section['link']['href']) ?>"<?= !empty($section['link']['external']) ? ' target="_blank" rel="noopener"' : '' ?>><?= h($section['link']['label']) ?> →</a>
        <?php endif; ?>
      </section>
    <?php endforeach; ?>
  </div>
</main>
