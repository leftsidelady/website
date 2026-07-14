const menuItems = [
  ["左側の女", "自己紹介", "#profile"],
  ["書いたやつ", "noteの記事", "#writing"],
  ["ダイアリー", "ひとりごと", "#diary"],
  ["窓際の掲示板", "訪問者の書き込み", "#bbs"],
  ["リンク", "好きなwebサイト", "#links"],
  ["ミュージアム", "写真置き場", "#museum"],
  ["このサイトについて", "サイト概要", "#about"],
] as const;

const updates = [
  ["2026.07.14", "この場所をつくりはじめました。", "NEW"],
  ["2026.07.12", "『左側の窓』という名前を決めました。", ""],
  ["2026.07.10", "インターネットの片隅を探しています。", ""],
] as const;

export default function Home() {
  return (
    <main className="page-shell">
      <div className="browser-window">
        <header className="titlebar">
          <div className="traffic-lights" aria-hidden="true">
            <span />
            <span />
            <span />
          </div>
          <p>leftside - window</p>
          <span className="titlebar-mark">✦</span>
        </header>

        <div className="site-grid">
          <aside className="sidebar">
            <a className="brand" href="#top" aria-label="左側の窓 ホーム">
              <span className="brand-ja">左側の窓</span>
              <span className="brand-en">leftside - window</span>
            </a>

            <nav aria-label="メインメニュー">
              <p className="nav-label">MENU</p>
              <ul className="nav-list">
                {menuItems.map(([label, detail, href], index) => (
                  <li key={label}>
                    <a href={href}>
                      <span className="nav-number">0{index + 1}</span>
                      <span>
                        <strong>{label}</strong>
                        <small>{detail}</small>
                      </span>
                    </a>
                  </li>
                ))}
              </ul>
            </nav>

            <div className="counter" aria-label="アクセスカウンター 000128">
              <span>you are visitor</span>
              <strong>0 0 0 1 2 8</strong>
              <small>since 2026.07.14</small>
            </div>
          </aside>

          <section className="content" id="top">
            <div className="status-line">
              <span><i /> window is open</span>
              <span>Tue. 14 Jul. 2026</span>
            </div>

            <section className="hero" aria-labelledby="hero-title">
              <div className="hero-copy">
                <p className="eyebrow">WELCOME TO MY PERSONAL WEB SITE</p>
                <h1 id="hero-title">
                  インターネットの左側に、
                  <br />小さな窓をひらきました。
                </h1>
                <p className="intro">
                  左側の女が、文章を書いたり、日記をつけたり、
                  写真を並べたりしています。たまに窓を開けて、
                  誰かと話すための場所です。
                </p>
                <a className="enter-link" href="#updates">中をのぞく <span>→</span></a>
              </div>

              <div className="window-scene" aria-label="夕暮れの窓辺のイラスト">
                <div className="curtain curtain-left" />
                <div className="curtain curtain-right" />
                <div className="sky">
                  <span className="sun" />
                  <span className="cloud cloud-one" />
                  <span className="cloud cloud-two" />
                  <span className="horizon" />
                </div>
                <div className="window-frame vertical" />
                <div className="window-frame horizontal" />
                <div className="sill">
                  <span className="plant">♧</span>
                  <span className="cup">▱</span>
                </div>
              </div>
            </section>

            <section className="updates" id="updates" aria-labelledby="updates-title">
              <div className="section-heading">
                <h2 id="updates-title">窓辺からのお知らせ</h2>
                <span>what&apos;s new?</span>
              </div>
              <div className="update-list">
                {updates.map(([date, text, badge]) => (
                  <article key={date + text}>
                    <time>{date}</time>
                    <p>{text}</p>
                    {badge && <span className="new-badge">{badge}!</span>}
                  </article>
                ))}
              </div>
            </section>

            <section className="room-grid" aria-label="コンテンツの紹介">
              <article className="room-card" id="writing">
                <span className="card-icon" aria-hidden="true">✎</span>
                <p className="card-kicker">RECENT WRITING</p>
                <h2>書いたやつ</h2>
                <p>noteに書いた文章を、ここから読めるようにする予定です。</p>
                <a href="#writing">記事を見にいく →</a>
              </article>
              <article className="room-card diary-card" id="diary">
                <span className="card-icon" aria-hidden="true">☁</span>
                <p className="card-kicker">LATEST DIARY</p>
                <h2>ダイアリー</h2>
                <blockquote>今日は窓をつくりはじめた。まだ何もないのが、いちばん楽しい。</blockquote>
                <a href="#diary">つづきを読む →</a>
              </article>
              <article className="room-card small-card" id="bbs">
                <span className="card-icon" aria-hidden="true">▣</span>
                <p className="card-kicker">BULLETIN BOARD</p>
                <h2>窓際の掲示板</h2>
                <p>通りすがりに、ひとことどうぞ。</p>
              </article>
              <article className="room-card small-card museum-card" id="museum">
                <span className="card-icon" aria-hidden="true">▧</span>
                <p className="card-kicker">PHOTO ROOM</p>
                <h2>ミュージアム</h2>
                <p>見たもの、残しておきたいもの。</p>
              </article>
            </section>

            <div className="anchor-targets" aria-hidden="true">
              <span id="profile" /><span id="links" /><span id="about" />
            </div>

            <footer>
              <p>© 2026 左側の女</p>
              <p>best viewed with curiosity</p>
              <a href="#top">窓の上へ ↑</a>
            </footer>
          </section>
        </div>
      </div>
      <p className="outside-note">この窓は、ときどき曇ります。</p>
    </main>
  );
}
