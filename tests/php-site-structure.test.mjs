import assert from 'node:assert/strict';
import { readFile, stat } from 'node:fs/promises';
import test from 'node:test';

const read = (path) => readFile(new URL(`../${path}`, import.meta.url), 'utf8');

test('PHP homepage uses safe output and the renamed bulletin board', async () => {
  const [page, bootstrap, header] = await Promise.all([
    read('public_html/index.php'), read('src/bootstrap.php'), read('src/views/header.php'),
  ]);
  assert.match(bootstrap, /'BBS'/);
  assert.doesNotMatch(page + bootstrap, /窓際の掲示板/);
  assert.match(page, /左側の女が<br>窓をひらいています。/);
  assert.match(page, /h\(\$date\)/);
  assert.match(bootstrap, /htmlspecialchars\(.+ENT_QUOTES \| ENT_SUBSTITUTE/s);
  assert.match(header, /<meta charset="utf-8">/);
  assert.match(header, /<html lang="ja">/);
  assert.match(header, /asset_url\('\/assets\/css\/site\.css'\)/);
  assert.match(bootstrap, /function asset_url/);
  assert.match(bootstrap, /filemtime/);
});

test('the window uses gentle rounded edges', async () => {
  const [header, softWindow] = await Promise.all([
    read('src/views/header.php'),
    read('public_html/assets/css/soft-window.css'),
  ]);
  assert.match(header, /soft-window\.css/);
  assert.match(softWindow, /\.window-scene[\s\S]*border-radius: 22px/);
  assert.match(softWindow, /\.weather[\s\S]*border-radius/);
  assert.match(softWindow, /\.sill[\s\S]*border-radius/);
});

test('secrets remain local and HTTPS is enforced', async () => {
  const [ignore, example, htaccess] = await Promise.all([
    read('.gitignore'), read('config/database.example.php'), read('public_html/.htaccess'),
  ]);
  assert.match(ignore, /config\/database\.local\.php/);
  assert.match(example, /'password' => ''/);
  assert.doesNotMatch(example, /password' => '[^']/);
  assert.match(htaccess, /RewriteCond %\{HTTPS\} !=on/);
  assert.match(htaccess, /https:\/\/%\{HTTP_HOST\}/);
});

test('window scene supports time periods, rain and reduced motion', async () => {
  const [script, css] = await Promise.all([
    read('public_html/assets/js/window.js'), read('public_html/assets/css/site.css'),
  ]);
  for (const period of ['morning', 'day', 'sunset', 'night']) assert.match(script, new RegExp(period));
  assert.match(script, /is-raining/);
  assert.match(css, /prefers-reduced-motion:reduce/);
  assert.match(css, /data-period=night/);
});

test('database schema covers every planned persistent feature', async () => {
  const schema = await read('database/schema.sql');
  for (const table of ['admins', 'diary_entries', 'bbs_posts', 'museum_photos', 'photo_comments', 'note_cache', 'site_counter']) {
    assert.match(schema, new RegExp(`CREATE TABLE IF NOT EXISTS ${table}`));
  }
  assert.match(schema, /utf8mb4/);
  assert.match(schema, /password_hash VARCHAR\(255\)/);
});

test('visitor counter is persistent and celebrates kiriban numbers', async () => {
  const [counter, header, footer, schema, css, script, bbs] = await Promise.all([
    read('src/counter.php'),
    read('src/views/header.php'),
    read('src/views/footer.php'),
    read('database/schema.sql'),
    read('public_html/assets/css/counter.css'),
    read('public_html/assets/js/window.js'),
    read('public_html/bbs/index.php'),
  ]);
  assert.match(counter, /UPDATE site_counter SET visitor_count = visitor_count \+ 1/);
  assert.match(counter, /leftwindow_visited/);
  assert.match(counter, /is_kiriban/);
  assert.match(counter, /isPalindrome/);
  assert.match(header, /kiriban-message/);
  assert.match(header, /data-kiriban-celebration/);
  assert.match(header, /role="dialog"/);
  assert.match(header, /visitorCounter\['display'\]/);
  assert.match(css, /\.kiriban-celebration/);
  assert.match(css, /position: fixed/);
  assert.match(script, /data-kiriban-close/);
  assert.match(header, /BBSに足あとを残す/);
  assert.match(header, /\/bbs\/\?kiriban=/);
  assert.match(bbs, /preg_match\('\/\\A\\d\{1,19\}\\z\/D'/);
  assert.match(bbs, /キリ番「/);
  assert.match(bbs, /h\(\$kiribanMessage\)/);
  assert.match(header, /visitorCounter\['display'\]/);
  assert.match(footer, /href="\/admin\/"/);
  assert.match(schema, /CREATE TABLE IF NOT EXISTS site_counter/);
});

test('public footer provides all navigation links and preserves its meta information', async () => {
  const [footer, bootstrap, header, css, adminFooter] = await Promise.all([
    read('src/views/footer.php'), read('src/bootstrap.php'), read('src/views/header.php'),
    read('public_html/assets/css/footer-navigation.css'), read('src/views/admin-footer.php'),
  ]);
  assert.match(footer, /site_menu_items\(\)/);
  assert.match(footer, /\['00', 'ホーム', 'トップページ', '\/'\]/);
  assert.match(footer, /<nav aria-label="フッターメニュー">/);
  assert.match(footer, /footer-navigation-list/);
  assert.match(footer, /aria-current="page"/);
  assert.match(footer, /いまここ/);
  assert.match(footer, /© 2026 左側の女/);
  assert.match(footer, /best viewed with curiosity/);
  assert.match(footer, /href="\/admin\/"/);
  assert.match(footer, /href="#top"/);
  for (const label of ['左側の女', 'note', 'ダイアリー', 'BBS', 'リンク', 'ミュージアム', 'このサイトについて']) {
    assert.match(bootstrap, new RegExp(`'${label}'`));
  }
  assert.match(header, /footer-navigation\.css/);
  assert.match(css, /grid-template-columns: repeat\(4, minmax\(0, 1fr\)\)/);
  assert.match(css, /grid-template-columns: repeat\(2, minmax\(0, 1fr\)\)/);
  assert.match(css, /min-height: 46px/);
  assert.doesNotMatch(adminFooter, /footer-navigation/);
});

test('writing page securely caches and renders the six newest note articles', async () => {
  const [bootstrap, helper, page, css] = await Promise.all([
    read('src/bootstrap.php'), read('src/note.php'), read('public_html/writing/index.php'),
    read('public_html/assets/css/inner-pages.css'),
  ]);
  assert.match(bootstrap, /require_once __DIR__ \. '\/note\.php'/);
  assert.match(bootstrap, /\['02', 'note', '最新記事', '\/writing\/'\]/);
  assert.match(helper, /NOTE_CACHE_TTL_SECONDS = 3600/);
  assert.match(helper, /NOTE_FETCH_TIMEOUT_SECONDS = 3/);
  assert.match(helper, /CURLOPT_FOLLOWLOCATION => false/);
  assert.match(helper, /CURLOPT_TIMEOUT => NOTE_FETCH_TIMEOUT_SECONDS/);
  assert.match(helper, /LIBXML_NONET/);
  assert.match(helper, /<!DOCTYPE\|<!ENTITY/);
  assert.match(helper, /note_article_url_is_allowed/);
  assert.match(helper, /\$parts\['host'\].*=== 'note\.com'/s);
  assert.match(helper, /str_starts_with\(\$parts\['path'\].*'\/leftsidelady\/'/s);
  assert.match(helper, /return \$cached/);
  assert.match(helper, /error_log\('note RSS refresh failed:/);
  assert.match(page, /note_latest_articles\(\)/);
  assert.match(page, /NOTE_PROFILE_URL/);
  assert.match(page, /target="_blank" rel="noopener"/);
  assert.match(page, /note-fallback/);
  assert.match(page, /noteですべての記事を見る/);
  assert.match(css, /\.note-grid/);
  assert.match(css, /grid-template-columns: 1fr/);
});

test('public note labels and profile image follow the approved presentation', async () => {
  const [home, writing, profile, bootstrap, image] = await Promise.all([
    read('public_html/index.php'), read('public_html/writing/index.php'), read('public_html/profile/index.php'),
    read('src/bootstrap.php'), stat(new URL('../public_html/assets/images/profile-window.jpg', import.meta.url)),
  ]);
  assert.match(home, /<h2>note<\/h2>/);
  assert.match(home, /href="\/writing\/"/);
  assert.doesNotMatch(home + writing + bootstrap, /書いたやつ/);
  assert.match(writing, /\$pageTitle = 'note｜左側の窓'/);
  assert.match(writing, /<p class="eyebrow">NOTE<\/p>/);
  assert.match(profile, /profile-window\.jpg/);
  assert.match(profile, /width="1254" height="1254"/);
  assert.match(profile, /あなたの左に、左側。左側の女です！/);
  assert.ok(image.size > 200000);
});

test('profile publishes the approved biography, lists, history, and BBS invitation', async () => {
  const [profile, css] = await Promise.all([
    read('public_html/profile/index.php'), read('public_html/assets/css/inner-pages.css'),
  ]);
  for (const text of [
    '書きたがりスト', '左側、ひだり', '沖縄', '福岡', '夫と男児3人',
    '沖縄出身、福岡在住。書きたがりエッセイストの左側の女です。',
    '夫と3人の男児と私、合わせて5人で、幸せでドタバタな毎日を過ごしています。',
    'エッセイの題材は、私生活や思い出を切り取った日常のお話がほとんど。ためになるようでならない話、恥ずかしい話や真面目な話など、いろいろ綴っていきます。',
    '平成のインターネット黎明期。私にとっての「インターネット大航海時代」を思わせる、なんだかちょっぴり懐かしいWebサイトを作りたいと思ったからです。',
    'BBSへの書き込み、リアルタイムな日記、個人サイトならではの豊富すぎないボリューム感。ここで、平成のインターネットをもう一度つくっていきたいです。',
    'キリ番を踏んだら、ぜひBBSへひとことお願いします！',
  ]) assert.match(profile, new RegExp(text));
  for (const text of ['文章を書くこと', '手紙を書くこと', 'インターネットを泳ぐこと', '動画を見ること', '興味のない話を聞くこと']) {
    assert.match(profile, new RegExp(`<li>${text}</li>`));
  }
  const history = ['厨二病丸出しのチャット経験', '携帯電話で作った自作サイト', '学内インターネットでのブログ', 'Twitterやmixiの黎明期', 'GRAVITY'];
  let previous = -1;
  for (const item of history) {
    const index = profile.indexOf(item);
    assert.ok(index > previous, `${item} must retain its approved order`);
    previous = index;
  }
  assert.match(profile, /<dl class="profile-facts">/);
  assert.match(profile, /<ol>/);
  assert.match(profile, /href="\/bbs\/"/);
  assert.match(css, /\.profile-preferences/);
  assert.match(css, /@media \(max-width: 700px\)/);
});

test('links page keeps the five approved external bookmarks in order', async () => {
  const [page, css] = await Promise.all([
    read('public_html/links/index.php'), read('public_html/assets/css/inner-pages.css'),
  ]);
  const bookmarks = [
    ['面白法人カヤック', 'https://www.kayac.com/'],
    ['すごいWEB', 'https://sugoiweb.nezihiko.com/'],
    ['29g', 'https://29g.net/'],
    ['オモコロ', 'https://omocoro.jp/'],
    ['洒落怖超まとめ・人気作', 'https://dangi.link/category/%E4%BA%BA%E6%B0%97%E4%BD%9C/'],
  ];
  let previous = -1;
  for (const [name, url] of bookmarks) {
    const index = page.indexOf(name);
    assert.ok(index > previous, `${name} must retain its approved order`);
    previous = index;
    assert.match(page, new RegExp(`'url' => '${url.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')}'`));
  }
  assert.match(page, /target="_blank" rel="noopener noreferrer"/);
  assert.match(page, /<ol class="bookmark-list">/);
  assert.match(page, /bookmark-domain/);
  assert.match(page, /if \(!empty\(\$link\['description'\]\)\)/);
  assert.match(page, /このサイトへのリンク/);
  assert.match(page, /「左側の窓」へのリンクは自由です。公開後、リンク用の小さなバナーも用意する予定です。/);
  assert.match(css, /\.bookmark-list/);
  assert.match(css, /bookmark-item:nth-child\(even\)/);
});

test('public palette uses coral, turquoise, ivory and mint tokens', async () => {
  const [site, bbs, counter, museum] = await Promise.all([
    read('public_html/assets/css/theme.css'), read('public_html/assets/css/bbs.css'),
    read('public_html/assets/css/counter.css'), read('public_html/assets/css/museum.css'),
  ]);
  for (const color of ['#FFF9ED', '#DCE8E4', '#303536', '#F07878', '#E26669', '#2A9F9B', '#177F7C', '#F9D8D3', '#CFE8E5', '#344B61', '#858B88']) {
    assert.match(site, new RegExp(color));
  }
  assert.match(bbs, /var\(--orange\)/);
  assert.match(counter, /kiriban-bbs-link/);
  assert.match(museum, /var\(--pink\)/);
});

test('every navigation destination has a PHP page', async () => {
  const routes = ['profile', 'writing', 'links', 'about'];
  for (const route of routes) {
    const page = await read(`public_html/${route}/index.php`);
    assert.match(page, route === 'about' ? /basic-page\.php/ : /views\/header\.php/);
    assert.match(page, new RegExp(`activePath = '/${route}/'`));
  }
});

test('museum stores private images and moderates public comments', async () => {
  const [page, admin, media, helper, database] = await Promise.all([
    read('public_html/museum/index.php'), read('public_html/admin/museum/index.php'),
    read('public_html/media/museum/index.php'), read('src/museum.php'), read('src/database.php'),
  ]);
  assert.match(admin, /museum_store_upload/);
  assert.match(admin, /storage\/uploads\/museum/);
  assert.match(admin, /enctype="multipart\/form-data"/);
  assert.match(page, /classify_photo_comment/);
  assert.match(page, /INSERT INTO photo_comments/);
  assert.match(media, /status = 'published'/);
  assert.match(media, /X-Content-Type-Options/);
  assert.match(helper, /is_uploaded_file/);
  assert.match(helper, /8 \* 1024 \* 1024/);
  assert.match(helper, /image\/jpeg/);
  assert.match(database, /ALTER TABLE photo_comments/);
});

test('BBS publishes normal posts and holds suspicious submissions for moderation', async () => {
  const [page, helper, admin, schema, database] = await Promise.all([
    read('public_html/bbs/index.php'),
    read('src/bbs.php'),
    read('public_html/admin/bbs/index.php'),
    read('database/schema.sql'),
    read('src/database.php'),
  ]);
  assert.match(page, /classify_bbs_post/);
  assert.match(page, /verify_csrf_token/);
  assert.match(page, /bbs-honeypot/);
  assert.match(page, /admin_reply/);
  assert.match(page, /visitor_reply/);
  assert.match(page, /この話題に返信する/);
  assert.match(page, /parent_id, status, ip_hash/);
  assert.match(page, /status = 'visible'/);
  assert.match(helper, /return 'pending'/);
  assert.match(helper, /urlCount >= 5/);
  assert.match(helper, /return 'spam'/);
  assert.match(helper, /DATE_SUB\(NOW\(\), INTERVAL 60 SECOND\)/);
  assert.match(helper, /hash_hmac\('sha256'/);
  assert.match(admin, /\['visible', 'pending', 'hidden', 'spam'\]/);
  assert.match(admin, /DELETE FROM bbs_posts/);
  assert.match(admin, /action === 'bulk'/);
  assert.match(admin, /まとめて公開/);
  assert.match(admin, /class="quick-publish"/);
  assert.match(schema, /ENUM\('visible','pending','hidden','spam'\)/);
  assert.match(schema, /is_admin TINYINT\(1\)/);
  assert.match(database, /information_schema\.COLUMNS/);
  assert.match(database, /ALTER TABLE bbs_posts/);
});

test('diary has a public timeline and an authenticated owner workflow', async () => {
  const [diary, admin, auth, database, workflow] = await Promise.all([
    read('public_html/diary/index.php'),
    read('public_html/admin/diary/index.php'),
    read('src/auth.php'),
    read('src/database.php'),
    read('.github/workflows/heteml-deploy.yml'),
  ]);
  assert.match(diary, /FROM diary_entries/);
  assert.match(diary, /status = 'published'/);
  assert.match(diary, /if \(\$admin\)/);
  assert.match(diary, /require_admin\(\)/);
  assert.match(diary, /verify_csrf_token/);
  assert.match(diary, /OWNER'S QUICK POST/);
  assert.match(diary, /INSERT INTO diary_entries/);
  assert.match(admin, /require_admin\(\)/);
  assert.match(admin, /verify_csrf_token/);
  assert.match(admin, /INSERT INTO diary_entries/);
  assert.match(admin, /UPDATE diary_entries/);
  assert.match(admin, /DELETE FROM diary_entries/);
  assert.match(auth, /password_verify/);
  assert.match(auth, /session_regenerate_id\(true\)/);
  assert.match(auth, /'httponly' => true/);
  assert.match(auth, /'samesite' => 'Strict'/);
  const login = await read('public_html/admin/login/index.php');
  assert.match(login, /autocapitalize="none"/);
  assert.match(login, /data-password-toggle/);
  assert.match(database, /PDO::ATTR_EMULATE_PREPARES => false/);
  assert.match(workflow, /HETEML_DB_PASSWORD/);
  assert.match(workflow, /LEFTWINDOW_ADMIN_PASSWORD/);
  assert.match(workflow, /X-Leftwindow-Setup/);
});

test('inner pages share accessible navigation and responsive styles', async () => {
  const [bootstrap, header, template, css, navigation, script] = await Promise.all([
    read('src/bootstrap.php'), read('src/views/header.php'),
    read('src/views/basic-page.php'), read('public_html/assets/css/inner-pages.css'),
    read('public_html/assets/css/navigation.css'), read('public_html/assets/js/window.js'),
  ]);
  assert.match(bootstrap, /function site_menu_items/);
  assert.match(header, /aria-current="page"/);
  assert.match(header, /data-menu-toggle/);
  assert.match(header, /aria-controls="site-menu"/);
  assert.match(header, /id="site-menu"/);
  assert.match(header, /navigation\.css/);
  assert.match(template, /<main class="content inner-content" id="top">/);
  assert.match(css, /@media \(max-width: 580px\)/);
  assert.match(navigation, /menu-toggle\[aria-expanded="false"\] \+ \.nav-list/);
  assert.match(navigation, /grid-template-columns: 1fr/);
  assert.match(script, /matchMedia\('\(max-width: 880px\)'\)/);
  assert.match(script, /setAttribute\('aria-expanded'/);
});

test('database timestamps stay in UTC and are displayed in Japan time', async () => {
  const [bootstrap, database, schema] = await Promise.all([
    read('src/bootstrap.php'), read('src/database.php'), read('database/schema.sql'),
  ]);
  assert.match(database, /SET time_zone = '\+00:00'/);
  assert.match(schema, /SET time_zone = '\+00:00'/);
  assert.match(bootstrap, /new DateTimeZone\('UTC'\)/);
  assert.match(bootstrap, /new DateTimeZone\('Asia\/Tokyo'\)/);
  assert.match(bootstrap, /->setTimezone\(\$japan\)/);
});
