# EXT-02 — Player landing parameters

## Implementation

The theme marks a full WordPress TOP document with `landingTop` in the existing player configuration. The player captures its initial URL and resolves parameters once after the authorized player catalog loads. The resolver accepts exactly one canonical positive safe integer per parameter. A normal-catalog track wins, using the first matching album in catalog order. An unavailable track falls back to an eligible album. Archive-only entries are excluded. The existing player catalog remains authoritative.

Selection uses `setAlbum(id, index, false)`. It does not call the audio loading or playback path. The URL and UTM parameters remain untouched. Early player interaction, navigation, page hiding or history restoration cancels pending selection. Existing player state is preserved. The normal first-album initialization remains the fallback. The landing resolver is not called from Swup, history or UI refresh handlers.

## Analytics

The current player sends `music_play` on the audio `playing` event. That code is unchanged. Repository inspection found the Site Kit/gtag configuration in the static HTML and the existing playback event, but no verified consent interface for a new event. `music_landing` is deferred. No new tracking, consent bypass or analytics initialization was added.

## Verification

- Node resolver tests passed for precedence, shared tracks, archive exclusion, unknown IDs, fallback, duplicates, malformed values and overflow.
- PHP lint, JavaScript syntax checks, read-only Compose configuration validation and `git diff --check` passed.
- A loopback-only synthetic HTTP harness ran actual theme player, footer player markup, jQuery, Swup, accordion, modal and Modaal code in Chrome 159.0.8154.113. Chrome and the media element were muted. A silent WAV fixture supported real media playback and Range requests.
- Desktop 1440px and mobile 390px runs covered JP/EN document URLs, authorized and unauthorized catalog fixtures, shared-track ordering, unchanged query strings, no audio requests or source assignment before manual playback, no expansion, no wake-lock request and no analytics event on selection.
- Manual playback, previous/next, repeat completion, embedded and archive triggers, Track Detail modal navigation, Swup language navigation and back/forward preserved the audio element. Only the existing `music_play` event was observed after playback.
- Delayed catalog responses with intervening player interaction canceled the landing. A synthetic persisted `pageshow` event and Swup navigation from a non-TOP document did not reapply selection.

The browser harness uses synthetic authorized catalog and detail responses and a synthetic BFCache event. It does not verify WordPress/Bogo's live TOP detection, real authenticated catalogs, production analytics consent or physical iOS behavior. Full WordPress integration remains a separate verification step. The existing iOS background automatic-next limitation remains deferred.

## Environment

No Docker services were started. The retained EXT-01 Playground database and source copies were inspected only and were not reused or modified. The approved browser harness ran on an ephemeral loopback port with temporary Node dependencies. No official 8088 database, production environment, or Core API was modified. EXT-01 MySQL and multi-worker verification remains mandatory during EXT-03 before release.

## Reproduction

Run `node --test tests/ext-02-player-landing.test.cjs`. For the browser harness, provide `playwright-core` and `jquery@3.7.1` on `NODE_PATH` and set `CHROME_PATH` to a local Chrome executable if the macOS default is unavailable. Run `node tests/ext-02-player-landing-browser.cjs`. The server binds to 127.0.0.1 on an ephemeral port and closes after testing.
