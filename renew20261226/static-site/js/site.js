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
    setPlayerState(playing);
  });
  // Public catalog labels and local artwork for the visual preview only.
  const albums = [
  {
    "title": "It’s In Your Hands",
    "art": "assets/images/single-hands.webp",
    "tracks": [
      "It’s In Your Hands",
      "Cut The Wrong Part",
      "It’s In Your Hands — Jazz-Funk Version"
    ]
  },
  {
    "title": "STACKISM",
    "art": "assets/images/stackism.webp",
    "tracks": [
      "Stackism",
      "BUILD NOTHING! MAKE EVERYTHING!",
      "家族の恨み買っても買う",
      "RX-78",
      "ガンプラ作りは来世で本気だす",
      "Something Else"
    ]
  },
  {
    "title": "Until Official Bandai Notices Us",
    "art": "assets/images/single-bandai.webp",
    "tracks": [
      "Until official Bandai notices us",
      "Forgot The Glue"
    ]
  },
  {
    "title": "THE ULTIMATE SIN OF UNBUILT GUNPLA MOUNTAIN",
    "art": "assets/images/unbuilt-gunpla.webp",
    "tracks": [
      "IS THIS EVOLVED OR WRECKED？",
      "いまどきのガンプラ情報量エグい",
      "仕事する暇あっらガンプラ作れ",
      "NO EXCUSE",
      "8UN674",
      "Ever since 1981",
      "ニッパー片手に",
      "色もついてるし、スナップフィットだから接着剤もパテも塗料もガンプラには必要ないってよ",
      "ガンプラ系YouTuberの憂鬱",
      "THE ULTIMATE SIN OF UNBUILT GUNPLA MOUNTAIN",
      "PAYBACK",
      "積みプラは罪？",
      "魔改造中毒",
      "Just picture a world ruled by Gunpla",
      "Chase the Ideal Mobile Suit"
    ]
  },
  {
    "title": "BANNED",
    "art": "assets/images/single-banned.webp",
    "tracks": [
      "BANNED"
    ]
  }
];
  const library = player.querySelector('.music-library');
  const selector = library.querySelector('.album-selector');
  const options = library.querySelector('.album-options');
  const tracks = library.querySelector('.library-track-list');
  const albumArt = library.querySelector('.album-artwork');
  const albumTitle = library.querySelector('.album-title');
  const playerArt = player.querySelector('.player-artwork');
  const previewTitle = player.querySelector('.track-title-text');
  let albumIndex = 0;
  let trackIndex = 0;

  function setPlayerState(playing) {
    player.dataset.playerState = playing ? 'playing' : 'paused';
    playIcon.textContent = playing ? 'Ⅱ' : '▶';
    playToggle.setAttribute('aria-label', playing ? '一時停止' : '再生');
  }

  function renderTracks() {
    const album = albums[albumIndex];
    tracks.replaceChildren();
    album.tracks.forEach((name, index) => {
      const item = document.createElement('li');
      const button = document.createElement('button');
      const number = document.createElement('span');
      button.type = 'button';
      number.className = 'track-number';
      number.textContent = String(index + 1).padStart(2, '0');
      button.append(number, document.createTextNode(name));
      if (index === trackIndex) {
        item.classList.add('is-selected');
        button.setAttribute('aria-current', 'true');
      }
      button.addEventListener('click', () => {
        trackIndex = index;
        previewTitle.textContent = name;
        playerArt.src = album.art;
        setPlayerState(true);
        renderTracks();
        tracks.querySelector('.is-selected button').focus();
      });
      item.append(button);
      tracks.append(item);
    });
  }

  function selectAlbum(index) {
    albumIndex = index;
    trackIndex = 0;
    const album = albums[index];
    albumArt.src = album.art;
    albumTitle.textContent = album.title;
    playerArt.src = album.art;
    previewTitle.textContent = album.tracks[0];
    selector.open = false;
    renderTracks();
    selector.querySelector('summary').focus();
  }

  albums.forEach((album, index) => {
    const label = document.createElement('label');
    const radio = document.createElement('input');
    const image = document.createElement('img');
    const name = document.createElement('span');
    radio.type = 'radio';
    radio.name = 'preview-album';
    radio.checked = index === albumIndex;
    image.src = album.art;
    image.alt = '';
    name.textContent = album.title;
    radio.addEventListener('change', () => selectAlbum(index));
    label.append(radio, image, name);
    options.append(label);
  });
  renderTracks();
  const librarySummary = library.querySelector(':scope > summary');
  const libraryBody = library.querySelector('.library-body');
  const libraryPanel = library.querySelector('.library-panel');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let libraryTimer = 0;
  let libraryChange = 0;
  library.classList.add('has-height-animation');

  function measureLibrary() {
    if (library.open) {
      const maximum = parseFloat(window.getComputedStyle(libraryPanel).maxHeight);
      const height = Math.min(libraryBody.getBoundingClientRect().height, maximum);
      library.style.setProperty('--library-content-height', height + 'px');
    }
  }
  if ('ResizeObserver' in window) {
    new ResizeObserver(measureLibrary).observe(libraryBody);
  }
  libraryBody.addEventListener('toggle', measureLibrary, true);
  window.addEventListener('resize', measureLibrary);

  function openLibrary() {
    window.clearTimeout(libraryTimer);
    const change = ++libraryChange;
    library.open = true;
    measureLibrary();
    if (reducedMotion.matches) {
      library.classList.add('is-expanded');
      return;
    }
    // Commit the zero-height panel before starting the expansion.
    library.offsetHeight;
    window.requestAnimationFrame(() => {
      if (change === libraryChange) library.classList.add('is-expanded');
    });
  }

  function closeLibrary() {
    ++libraryChange;
    window.clearTimeout(libraryTimer);
    library.classList.remove('is-expanded');
    if (reducedMotion.matches) {
      library.open = false;
    } else {
      libraryTimer = window.setTimeout(() => { library.open = false; }, 250);
    }
  }

  librarySummary.addEventListener('click', event => {
    event.preventDefault();
    if (library.open && library.classList.contains('is-expanded')) closeLibrary();
    else openLibrary();
  });
  library.addEventListener('keydown', event => {
    if (event.key !== 'Escape' || !library.open) return;
    event.preventDefault();
    if (selector.open) {
      selector.open = false;
      selector.querySelector('summary').focus();
    } else {
      closeLibrary();
      librarySummary.focus();
    }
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
  const desktop = window.matchMedia('(min-width: 50rem)');
  let lastY = window.scrollY;
  let pending = false;
  let menuScrollY = null;

  function openMenu() {
    menuScrollY = window.scrollY;
    document.body.style.setProperty('--menu-scroll-offset', `-${menuScrollY}px`);
    document.body.classList.add('menu-open');
    nav.classList.add('is-open');
    nav.scrollTop = 0;
    toggle.setAttribute('aria-expanded', 'true');
    toggle.setAttribute('aria-label', 'メニューを閉じる');
    nav.querySelector('a').focus({ preventScroll: true });
  }

  function closeMenu(restoreFocus = false) {
    nav.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', 'メニューを開く');
    if (menuScrollY !== null) {
      const y = menuScrollY;
      menuScrollY = null;
      document.body.classList.remove('menu-open');
      document.body.style.removeProperty('--menu-scroll-offset');
      window.scrollTo({ top: y, behavior: 'instant' });
    }
    if (restoreFocus) toggle.focus({ preventScroll: true });
  }

  toggle.addEventListener('click', () => {
    if (toggle.getAttribute('aria-expanded') === 'true') {
      closeMenu();
    } else {
      openMenu();
    }
  });
  document.addEventListener('keydown', (event) => {
    if (toggle.getAttribute('aria-expanded') !== 'true') return;
    if (event.key === 'Escape') closeMenu(true);
    if (event.key === 'Tab') {
      const items = [toggle, ...nav.querySelectorAll('a')];
      const index = items.indexOf(document.activeElement);
      event.preventDefault();
      items[(index + (event.shiftKey ? -1 : 1) + items.length) % items.length].focus();
    }
  });
  nav.addEventListener('click', event => {
    if (event.target.closest('a') && toggle.getAttribute('aria-expanded') === 'true') closeMenu();
  });
  document.addEventListener('click', (event) => {
    if (menuScrollY !== null && !nav.contains(event.target) && !toggle.contains(event.target)) closeMenu();
  });
  window.addEventListener('pagehide', () => { if (menuScrollY !== null) closeMenu(); });
  desktop.addEventListener('change', () => {
    closeMenu();
    header.classList.remove('is-hidden');
    lastY = window.scrollY;
  });

  function update() {
    const y = Math.max(0, window.scrollY);
    if (desktop.matches) {
      if (Math.abs(y - lastY) > 3) {
        const scrollingDown = y > lastY;
        // Keep the current background while hiding. Apply it before showing.
        if (!scrollingDown || y <= 80) header.classList.toggle('is-scrolled', y > 80);
        header.classList.toggle('is-hidden', y > 100 && scrollingDown);
        lastY = y;
      }
    } else {
      header.classList.toggle('is-scrolled', y > 80);
      lastY = y;
    }
    pending = false;
  }
  header.classList.toggle('is-scrolled', lastY > 80);
  window.addEventListener('scroll', () => {
    if (!pending) {
      pending = true;
      window.requestAnimationFrame(update);
    }
  }, { passive: true });
  window.addEventListener('resize', update);
  update();

  // Visual preview only. WordPress supplies the real authentication state.
  const membersPreview = document.querySelector('#members-authenticated-preview');
  if (membersPreview && new URLSearchParams(window.location.search).get('members-preview') === 'authenticated') {
    membersPreview.before(membersPreview.content.cloneNode(true));
    document.querySelector('.member-links').hidden = true;
  }

  const editorial = document.querySelector('.editorial');
  if (editorial) {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let editorialFrame = 0;

    function updateEditorial() {
      editorialFrame = 0;
      if (reducedMotion.matches) {
        editorial.classList.remove('has-parallax');
        editorial.style.removeProperty('--editorial-offset');
        editorial.style.removeProperty('--editorial-travel');
        editorial.style.removeProperty('--editorial-fade');
        return;
      }
      editorial.classList.add('has-parallax');
      const bounds = editorial.getBoundingClientRect();
      const viewport = window.innerHeight;
      const clamp = value => Math.max(0, Math.min(1, value));
      const pinned = Math.max(0, Math.min(-bounds.top, bounds.height - viewport));
      const speed = window.innerWidth > 1023 ? .2 : .1;
      const fade = clamp((viewport - bounds.top) / (viewport * .85)) * clamp(bounds.bottom / (viewport * .9));
      // Match the ABOUT page's relative image movement at 20% / 10% of scroll.
      editorial.style.setProperty('--editorial-travel', `${Math.max(0, bounds.height - viewport) * (1 - speed)}px`);
      editorial.style.setProperty('--editorial-offset', `${pinned * speed}px`);
      editorial.style.setProperty('--editorial-fade', String(fade));
    }

    function scheduleEditorial() {
      if (!editorialFrame) editorialFrame = window.requestAnimationFrame(updateEditorial);
    }

    window.addEventListener('scroll', scheduleEditorial, { passive: true });
    window.addEventListener('resize', scheduleEditorial);
    reducedMotion.addEventListener('change', scheduleEditorial);
    scheduleEditorial();
  }
})();
