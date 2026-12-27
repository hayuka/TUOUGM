(() => {
  document.documentElement.classList.add('js');
  const header = document.querySelector('.site-header');
  const nav = document.querySelector('.site-nav');
  const toggle = document.querySelector('.menu-toggle');
  const player = document.querySelector('.music-player');
  const playToggle = player.querySelector('.play-toggle');
  const playIcon = playToggle.querySelector('.transport-icon');
  playToggle.addEventListener('click', () => {
    const playing = player.dataset.playerState !== 'playing';
    player.dataset.playerState = playing ? 'playing' : 'paused';
    playIcon.textContent = playing ? 'Ⅱ' : '▶';
    playToggle.setAttribute('aria-label', playing ? '一時停止' : '再生');
  });
  const title = document.querySelector('.track-title');
  const titleText = title.querySelector('.track-title-text');
  function measureTitle() {
    title.classList.toggle('is-overflowing', titleText.scrollWidth > title.clientWidth + 1);
  }
  if ('ResizeObserver' in window) {
    const observer = new ResizeObserver(measureTitle);
    observer.observe(title);
    observer.observe(titleText);
  }
  window.addEventListener('resize', measureTitle);
  measureTitle();
  const desktop = window.matchMedia('(min-width: 64rem)');
  let lastY = window.scrollY;
  let pending = false;

  function closeMenu(restoreFocus = false) {
    nav.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', 'メニューを開く');
    if (restoreFocus) toggle.focus();
  }

  toggle.addEventListener('click', () => {
    if (toggle.getAttribute('aria-expanded') === 'true') {
      closeMenu();
    } else {
      nav.classList.add('is-open');
      toggle.setAttribute('aria-expanded', 'true');
      toggle.setAttribute('aria-label', 'メニューを閉じる');
      nav.querySelector('a').focus();
    }
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') closeMenu(true);
  });
  document.addEventListener('click', (event) => {
    if (!nav.contains(event.target) && !toggle.contains(event.target)) closeMenu();
  });
  desktop.addEventListener('change', () => {
    closeMenu();
    header.classList.remove('is-hidden');
  });

  function update() {
    const y = Math.max(0, window.scrollY);
    header.classList.toggle('is-scrolled', y > 80);
    if (desktop.matches && Math.abs(y - lastY) > 3) {
      header.classList.toggle('is-hidden', y > 100 && y > lastY);
      lastY = y;
    }
    pending = false;
  }
  window.addEventListener('scroll', () => {
    if (!pending) {
      pending = true;
      window.requestAnimationFrame(update);
    }
  }, { passive: true });
  window.addEventListener('resize', update);
  update();
})();
