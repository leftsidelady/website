(() => {
  const kiribanCelebration = document.querySelector('[data-kiriban-celebration]');
  const kiribanClose = document.querySelector('[data-kiriban-close]');

  if (kiribanCelebration && kiribanClose) {
    kiribanClose.addEventListener('click', () => kiribanCelebration.remove());
    kiribanCelebration.addEventListener('click', (event) => {
      if (event.target === kiribanCelebration) kiribanCelebration.remove();
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') kiribanCelebration.remove();
    });
    kiribanClose.focus();
  }

  const menuToggle = document.querySelector('[data-menu-toggle]');
  const menu = document.querySelector('#site-menu');

  if (menuToggle && menu) {
    const mobileMenu = window.matchMedia('(max-width: 880px)');
    const setMenuState = (expanded) => {
      menuToggle.setAttribute('aria-expanded', String(expanded));
    };

    setMenuState(!mobileMenu.matches);
    menuToggle.addEventListener('click', () => {
      setMenuState(menuToggle.getAttribute('aria-expanded') !== 'true');
    });
    menu.addEventListener('click', (event) => {
      if (mobileMenu.matches && event.target.closest('a')) setMenuState(false);
    });
    mobileMenu.addEventListener('change', (event) => setMenuState(!event.matches));
  }

  const scene = document.querySelector('[data-window-scene]');
  const label = document.querySelector('[data-weather-label]');
  const date = document.querySelector('#current-date');
  if (!scene || !label) return;

  const now = new Date();
  const hour = now.getHours();
  const period = hour < 6 ? 'night' : hour < 10 ? 'morning' : hour < 16 ? 'day' : hour < 19 ? 'sunset' : 'night';
  const labels = { morning: '朝の窓', day: '昼の窓', sunset: '夕暮れの窓', night: '夜の窓' };
  scene.dataset.period = period;
  label.textContent = labels[period];

  const todayKey = `${now.getFullYear()}-${now.getMonth() + 1}-${now.getDate()}`;
  const rainSeed = [...todayKey].reduce((sum, char) => sum + char.charCodeAt(0), 0);
  if (rainSeed % 7 === 0) {
    scene.classList.add('is-raining');
    label.textContent += '・雨';
  }

  if (date) {
    date.dateTime = todayKey;
    date.textContent = new Intl.DateTimeFormat('ja-JP', { year: 'numeric', month: '2-digit', day: '2-digit', weekday: 'short' }).format(now);
  }
})();
