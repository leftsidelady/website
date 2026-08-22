<?php
declare(strict_types=1);

$footerItems = array_merge([
    ['00', 'ホーム', 'トップページ', '/'],
], site_menu_items());
$footerActivePath = $activePath ?? '/';
?>
      <footer class="site-footer">
        <section class="footer-navigation" aria-labelledby="footer-navigation-title">
          <div class="footer-navigation-heading">
            <div>
              <p class="card-kicker">WINDOW TO WINDOW</p>
              <h2 id="footer-navigation-title">窓から窓へ</h2>
            </div>
          </div>
          <nav aria-label="フッターメニュー">
            <ul class="footer-navigation-list">
              <?php foreach ($footerItems as [$number, $label, $detail, $href]): ?>
                <?php $isCurrent = $footerActivePath === $href; ?>
                <li>
                  <a href="<?= h($href) ?>"<?= $isCurrent ? ' class="is-current" aria-current="page"' : '' ?>><span class="footer-navigation-number"><?= h($number) ?></span><span><?= h($label) ?></span><?php if ($isCurrent): ?><small>いまここ</small><?php endif; ?></a>
                </li>
              <?php endforeach; ?>
            </ul>
          </nav>
        </section>
        <div class="footer-meta">
          <p>© 2026 左側の女</p>
          <p>best viewed with curiosity</p>
          <a class="owner-link" href="/admin/">owner login</a>
          <a href="#top">窓の上へ ↑</a>
        </div>
      </footer>
    </div>
  </div>
  <p class="outside-note">この窓は、ときどき曇ります。</p>
</div>
</body>
</html>
