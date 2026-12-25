// Loopback-only synthetic catalog harness. Requires playwright-core and jquery
// on NODE_PATH and a local Chrome binary. No WordPress or Docker is started.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const http = require('node:http');
const { chromium } = require('playwright-core');

const theme = path.resolve(__dirname, '../themes/TUOUGM5pjax');
const footerFile = fs.readFileSync(path.join(theme, 'footer.php'), 'utf8');
const footer = footerFile.slice(footerFile.indexOf('<div class="player">'),
  footerFile.indexOf('</div><!--/player-->') + '</div><!--/player-->'.length)
  .replace(/<\?php echo get_template_directory_uri\(\); \?>/g, '/theme');
const jquery = require.resolve('jquery/dist/jquery.js');
const wav = Buffer.alloc(44 + 8000 * 2 * 12);
wav.write('RIFF', 0); wav.writeUInt32LE(wav.length - 8, 4); wav.write('WAVEfmt ', 8);
wav.writeUInt32LE(16, 16); wav.writeUInt16LE(1, 20); wav.writeUInt16LE(1, 22);
wav.writeUInt32LE(8000, 24); wav.writeUInt32LE(16000, 28); wav.writeUInt16LE(2, 32);
wav.writeUInt16LE(16, 34); wav.write('data', 36); wav.writeUInt32LE(wav.length - 44, 40);

let delay = 0;
let audioRequests = 0;
const mime = { '.js': 'text/javascript', '.css': 'text/css', '.webp': 'image/webp', '.png': 'image/png', '.svg': 'image/svg+xml', '.woff2': 'font/woff2' };
function catalog(member) {
  const album = (id, archive, ids) => ({
    id: String(id), title: 'Album ' + id, artist_name: 'Fixture', archive_only: archive,
    artwork: '/theme/img/sample_skin.webp',
    tracks: ids.map(id => ({ id: String(id), title: 'Track ' + id, src: '/audio.wav?id=' + id, lyrics: '' }))
  });
  return { albums: [album(1, true, [9]), album(2, false, [10, 11]),
    album(3, false, [11, 12]), ...(member ? [album(4, false, [13])] : [])] };
}
function html(url) {
  const top = url.pathname === '/' || url.pathname === '/en/';
  const lang = url.pathname.startsWith('/en/') ? 'en' : 'ja';
  const next = lang === 'ja' ? '/en/?track=12' : '/?track=11';
  return `<!doctype html><html lang="${lang}"><head><meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="/theme/css/module.css"><link rel="stylesheet" href="/theme/css/style.css"><link rel="stylesheet" href="/theme/css/music-track-modal.css"><link rel="stylesheet" href="/theme/vendor/modaal/0.4.4/modaal.min.css">
  </head><body>
  <div id="swup-header"><a href="/other/">Other</a><a href="${next}">Language</a></div>
  <main id="swup"><a id="other" href="/other/">Other</a><a id="language" href="${next}">Language</a>
  <button class="tuougm-track-trigger" data-player-track="12">Embedded track</button>
  <button class="tuougm-album-trigger" data-player-album="1">Archive playback</button>
  <section class="music_page"><div data-detail-album="2"><div class="music_track_list">
  <a class="music_track_title" data-detail-track="10" href="/track/10">Track 10</a>
  <a class="music_track_title" data-detail-track="11" href="/track/11">Track 11</a>
  </div></div></section></main>
  <div id="swup-footer"><a href="/">Home</a></div>${footer}
  <script>window.tuougmPlayerConfig={landingTop:${top}};window.tuougmTrackModalConfig={endpoint:"/wp-json/tuougm/v1/track-detail"};window.fixtureEvents=[];window.gtag=function(){fixtureEvents.push(Array.from(arguments))};</script>
  <script src="/jquery.js"></script>
  <script src="/theme/vendor/swup/4.10.0/Swup.umd.js"></script>
  <script src="/theme/vendor/swup/2.3.1/SwupHeadPlugin.umd.js"></script>
  <script src="/theme/js/pjax.js"></script><script src="/theme/js/accordion.js"></script>
  <script src="/theme/vendor/modaal/0.4.4/modaal.min.js"></script><script src="/theme/js/music-track-modal.js"></script><script src="/theme/js/player-landing.js"></script><script src="/theme/js/audio(5)-track-trigger.js"></script>
  </body></html>`;
}
const server = http.createServer((req, res) => {
  const url = new URL(req.url, 'http://127.0.0.1');
  if (url.pathname === '/wp-json/tuougm/v1/player') {
    const body = JSON.stringify(catalog((req.headers.cookie || '').includes('member=1')));
    return setTimeout(() => { res.writeHead(200, { 'Content-Type': 'application/json', 'Cache-Control': 'no-store' }); res.end(body); }, delay);
  }
  if (url.pathname === '/wp-json/tuougm/v1/track-detail') {
    const id = url.searchParams.get('track_id'), album = url.searchParams.get('album_id');
    res.writeHead(200, { 'Content-Type': 'application/json' });
    return res.end(JSON.stringify({ track_id: Number(id), album_id: Number(album), title: 'Track ' + id,
      html: '<h2 id="music-modal-track-title">Track ' + id + '</h2>' }));
  }
  if (url.pathname === '/audio.wav') {
    audioRequests++;
    const range = /^bytes=(\d+)-(\d*)$/.exec(req.headers.range || '');
    if (range) {
      const start = Number(range[1]), end = Math.min(range[2] ? Number(range[2]) : wav.length - 1, wav.length - 1);
      if (start > end) { res.writeHead(416); return res.end(); }
      res.writeHead(206, { 'Content-Type': 'audio/wav', 'Content-Range': `bytes ${start}-${end}/${wav.length}`, 'Accept-Ranges': 'bytes' });
      return res.end(wav.subarray(start, end + 1));
    }
    res.writeHead(200, { 'Content-Type': 'audio/wav', 'Accept-Ranges': 'bytes' }); return res.end(wav);
  }
  if (url.pathname === '/jquery.js') { res.writeHead(200, { 'Content-Type': 'text/javascript' }); return fs.createReadStream(jquery).pipe(res); }
  if (url.pathname.startsWith('/theme/')) {
    const file = path.resolve(theme, '.' + url.pathname.slice('/theme'.length));
    if (!file.startsWith(theme + path.sep) || !fs.existsSync(file) || !fs.statSync(file).isFile()) { res.writeHead(404); return res.end(); }
    res.writeHead(200, { 'Content-Type': mime[path.extname(file)] || 'application/octet-stream' });
    return fs.createReadStream(file).pipe(res);
  }
  if (url.pathname === '/favicon.ico') { res.writeHead(204); return res.end(); }
  res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' }); res.end(html(url));
});

async function main() {
  await new Promise(resolve => server.listen(0, '127.0.0.1', resolve));
  const base = 'http://127.0.0.1:' + server.address().port;
  let browser;
  try {
    browser = await chromium.launch({
      executablePath: process.env.CHROME_PATH || '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
      headless: true, args: ['--mute-audio', '--disable-background-networking', '--no-first-run']
    });
    async function pageFor(viewport, member = false) {
      const context = await browser.newContext({ viewport });
      if (member) await context.addCookies([{ name: 'member', value: '1', url: base }]);
      await context.addInitScript(() => {
        try { localStorage.setItem('tuougmScreenWakeLockEnabled', 'true'); } catch {}
        window.fixtureAudio = [];
        window.fixtureWakeRequests = 0;
        const AudioOriginal = window.Audio;
        window.Audio = function(...args) {
          const audio = new AudioOriginal(...args);
          audio.muted = true;
          window.fixtureAudio.push(audio);
          return audio;
        };
        if (navigator.wakeLock) {
          navigator.wakeLock.request = function() { window.fixtureWakeRequests++; return Promise.reject(new Error('disabled in test')); };
        }
      });
      const page = await context.newPage();
      page.on('pageerror', error => { throw error; });
      return { page, context };
    }
    async function selected(page, title) {
      await page.waitForFunction(t => document.querySelector('.player_title span')?.textContent === t, title);
    }
    console.log('Chrome ' + browser.version());
    const desktop = { width: 1440, height: 900 }, mobile = { width: 390, height: 844 };
    for (const [route, title, member, viewport, albumTitle] of [
      ['/?track=11&utm_source=test', 'Track 11', false, desktop, 'Album 2'],
      ['/en/?album=3', 'Track 11', false, mobile, 'Album 3'],
      ['/?album=4', 'Track 10', false, desktop, 'Album 2'],
      ['/?album=4', 'Track 13', true, desktop, 'Album 4'],
      ['/?track=13&album=3', 'Track 11', false, desktop, 'Album 3'],
      ['/?track=13&album=3', 'Track 13', true, desktop, 'Album 4'],
      ['/?track=9&album=3', 'Track 11', false, desktop, 'Album 3'],
      ['/?track=11&track=12&album=3', 'Track 11', false, desktop, 'Album 3'],
      ['/?track=9007199254740992&album=2', 'Track 10', false, desktop, 'Album 2'],
      ['/?track=11&album=3', 'Track 11', false, desktop, 'Album 2']
    ]) {
      const { page, context } = await pageFor(viewport, member);
      const before = audioRequests;
      await page.goto(base + route); await selected(page, title);
      assert.equal(await page.locator('.player_album_title').textContent(), albumTitle);
      assert.equal(audioRequests, before, route + ' audio request');
      const state = await page.evaluate(() => ({
        src: fixtureAudio.map(a => a.getAttribute('src')), paused: fixtureAudio.every(a => a.paused),
        expanded: document.querySelector('.menu_toggle').classList.contains('is-active') || document.querySelector('.player').classList.contains('active'),
        events: fixtureEvents.length, wake: fixtureWakeRequests, href: location.href,
        overflow: document.documentElement.scrollWidth > innerWidth
      }));
      assert(state.src.every(x => !x) && state.paused && !state.expanded && !state.events && !state.wake && !state.overflow, JSON.stringify(state));
      assert.equal(state.href, base + route);
      await context.close();
    }
    console.log('JP/EN, desktop/mobile, eligibility, precedence, no audio/events/expansion: PASS');
    const { page, context } = await pageFor(desktop);
    await page.goto(base + '/?track=11&utm_source=test'); await selected(page, 'Track 11');
    // Real media playback is muted both in the element and Chrome process.
    await page.locator('.player_play').dispatchEvent('click');
    await page.waitForFunction(() => fixtureAudio.some(a => !a.paused && a.currentTime > 0));
    assert(audioRequests > 0);
    await page.waitForFunction(() => fixtureEvents.some(e => e[1] === 'music_play'));
    await page.locator('.player_send.pre').dispatchEvent('click');
    await selected(page, 'Track 10');
    await page.locator('.player_send.next').dispatchEvent('click');
    await selected(page, 'Track 11');
    await page.locator('.player_repeat').dispatchEvent('click');
    assert.equal(await page.locator('.player_repeat').getAttribute('aria-pressed'), 'true');
    await page.waitForFunction(() => fixtureAudio.some(a => !a.paused && Number.isFinite(a.duration)));
    await page.evaluate(() => { const a = fixtureAudio.find(a => !a.paused); a.currentTime = a.duration - 0.1; });
    await selected(page, 'Track 10');
    await page.locator('.player_send.next').dispatchEvent('click');
    await selected(page, 'Track 11');
    await page.evaluate(() => { window.savedAudio = fixtureAudio[0]; });
    await page.locator('#language').click();
    await page.waitForFunction(() => location.pathname === '/en/');
    await selected(page, 'Track 11');
    assert(await page.evaluate(() => fixtureAudio.some(a => !a.paused)));
    assert(await page.evaluate(() => savedAudio === fixtureAudio[0]));
    await page.goBack(); await selected(page, 'Track 11');
    assert(await page.evaluate(() => savedAudio === fixtureAudio[0]));
    await page.goForward(); await selected(page, 'Track 11');
    assert(await page.evaluate(() => savedAudio === fixtureAudio[0]));
    await page.goBack(); await selected(page, 'Track 11');
    await page.locator('[data-detail-track="10"]').click();
    await page.locator('#music-modal-track-title').waitFor();
    assert.equal(await page.locator('#music-modal-track-title').textContent(), 'Track 10');
    await page.locator('[data-track-next]').click();
    await page.waitForFunction(() => document.querySelector('#music-modal-track-title')?.textContent === 'Track 11');
    await page.locator('.modaal-close').click();
    await page.locator('.modaal-wrapper').waitFor({ state: 'detached' });
    await page.locator('.tuougm-track-trigger').dispatchEvent('click');
    await selected(page, 'Track 12');
    await page.locator('.tuougm-album-trigger').dispatchEvent('click');
    await selected(page, 'Track 9');
    const events = await page.evaluate(() => fixtureEvents.map(e => e[1]));
    assert(events.includes('music_play') && events.every(e => e === 'music_play'));
    await context.close();
    console.log('Muted manual playback, previous/next, repeat, embedded trigger, Swup and history: PASS');
    delay = 1200;
    const race = await pageFor(desktop);
    await race.page.goto(base + '/?track=12', { waitUntil: 'domcontentloaded' });
    await race.page.locator('.player_play').dispatchEvent('click');
    await selected(race.page, 'Track 10');
    await race.context.close();
    const restored = await pageFor(desktop);
    await restored.page.goto(base + '/?track=12', { waitUntil: 'domcontentloaded' });
    await restored.page.evaluate(() => dispatchEvent(new PageTransitionEvent('pageshow', { persisted: true })));
    await selected(restored.page, 'Track 10');
    await restored.context.close(); delay = 0;
    const fromOther = await pageFor(desktop);
    await fromOther.page.goto(base + '/other/?track=12'); await selected(fromOther.page, 'Track 10');
    await fromOther.page.locator('#language').click();
    await fromOther.page.waitForFunction(() => location.pathname === '/en/');
    await selected(fromOther.page, 'Track 10');
    await fromOther.context.close();
    console.log('Delayed interaction, synthetic BFCache event and non-TOP to TOP Swup: PASS');
  } finally {
    if (browser) await browser.close();
    await new Promise(resolve => server.close(resolve));
  }
}
main().catch(error => { console.error(error); process.exitCode = 1; });
