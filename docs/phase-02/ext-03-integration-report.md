# EXT-03 — Integration and release acceptance

## Scope and result

Baseline: `b77840918177eb1939a3f780a2474906b11ef8ac`, Core 0.8.0, Ownership Contract 1.0. The integration was exercised against a private, consistent snapshot of the official local database, with a small subset of real audio files and additional synthetic fixtures. No production access, official database writes, deployment or official source replacement was performed.

**Result: integration checks passed with the EXT-03-A canonical behavior decision.** Release remains subject to PM review of the pre-existing malformed-metadata limitation and the unverified items below. No version or ownership contract change was made.

## Environment and evidence

- Official environment: `tuougm-site`, port 8088. The separate worktree was used for all source changes.
- Disposable project: `tuougm_ext03_20261225a`, bound only to `127.0.0.1:18093`. The database and WordPress share an internal network. A fixed-target proxy provides loopback ingress; forward proxying is disabled. Source and private media mounts are read-only. The WordPress guard blocks outbound HTTP and mail, disables cron and indexing; image pulls were disabled.
- WordPress 7.1.5, PHP 8.3.37, MySQL 8.0.46. Existing compatible images were reused. Six concurrent HTTP requests reached six distinct Apache/PHP processes and six MySQL connections in approximately 0.55 seconds using a token-protected, private probe. No public diagnostic endpoint was added to the application.
- Private snapshot: 4,441,299 bytes, SHA-256 `e8d5e7f5dde344ddddeca0ac6396f3a56534f273b197e615516dc7edfe48ace8`. Snapshot and test credentials remain outside Git in a restricted directory. The copy initially contained five audio files, with five more added for playback verification.
- Measured Docker volume usage: database 243.3 MB, WordPress 95.5 MB, proxy anonymous volume 0 B. Private host directory measured 24,656 KiB. Shared image layers are excluded. This is not a measurement of Docker virtual-disk reclamation.
- The three disposable services were stopped with exit code 0 after verification. An earlier simultaneous stop returned 137; the isolated database was restarted, reached healthy state, and was subsequently stopped cleanly. Storage was retained.

## EXT-01 acceptance

| Check | Evidence and result |
| --- | --- |
| GET, HEAD, OPTIONS | Actual HTTP 200; HEAD had no body, OPTIONS used no-store. |
| Public projection | Actual response contained only positive integer IDs and string titles, with unique IDs. |
| Authentication | Real WordPress logins at levels 0–3 returned the same public data with valid nonces. Invalid nonce returned 403 with no-store. |
| CORS and caching | Public route returned wildcard origin without credentials, anonymous max-age 300, authenticated no-store. Existing player/detail routes retained their origin behavior. |
| Eligibility | Actual HTTP with synthetic WordPress posts and ACF metadata covered public/shared tracks, restricted, archive, draft, password, malformed/missing levels and overflowing audio references. Shared IDs appeared once. Existing ACF definitions were used. |
| Changes and concurrency | Concurrent reads were stable; requests started after completed level updates excluded the affected tracks immediately. Restored fixture levels returned the prior result. |
| Server cache | No generation or transient option writes were observed. Projection is rebuilt at origin; HTTP caches may remain fresh for up to 300 seconds. File existence is checked for local attachments; remote URL syntax does not prove remote availability. |
| Failure paths | Existing standalone public-track fixtures passed. A live database failure and production hosting cache behavior were not tested in this run. |

## EXT-02 acceptance

| Check | Evidence and result |
| --- | --- |
| JP/EN TOP | Real WordPress/Bogo pages selected the expected track or album at 1440px and 390px. |
| Invalid parameters | Duplicate, malformed, overflowing and unknown IDs, track precedence and album fallback were exercised. Duplicate query parameters originally disappeared during WordPress canonical redirects. EXT-03-A removes the custom redirect filter and retains standard WordPress behavior. The validator rejects only duplicates still visible in the browser URL. External applications must use URLSearchParams.set() to prevent duplicates. |
| Selection only | No media source, audio request, playback, expansion, wake-lock request or observed analytics event before manual play. Query strings and UTM parameters remained intact. |
| Authorized catalogs | Guest and real authenticated levels 0–3 were checked in the browser. Restricted selection occurred only for the authorized fixture after separating malformed-metadata fixtures. |
| Non-TOP, delay, history | Non-TOP parameters did not select a track. A delayed real catalog plus intervening player interaction canceled selection. A real Chrome back navigation produced a persisted pageshow (BFCache). |
| Stale link | After a completed eligibility change, a previously public track disappeared from the API and its landing URL fell back without selecting the unauthorized track. |
| Playback | Muted Chrome media currentTime advanced after manual play. Swup language navigation, back/forward and audio-element identity were checked. |

## External-origin client

A loopback client on a different port fetched the real endpoint without credentials, validated the schema, selected a random track and generated an English TOP URL with UTM parameters. The browser selected the track without playback, then played it manually with audio muted. The client also handled empty data, timeout, network failure, invalid schema and HTTP 503 using controlled client-side test endpoints. These are simulated failure conditions, not failures of the production API. No external application was deployed.

## Existing Core and theme

- The complete seven-domain claim and repeated reversed-order claim succeeded in the disposable WordPress runtime. Core → Legacy → Core was verified with identical player responses; the public route disappeared while Core was inactive. Existing ownership rejection and collision fixtures passed.
- Real player and detail endpoints were checked for guest and levels 0–3, both locales, authorized 200 and denied 404, and private no-store headers. Missing detail arguments returned 400. Existing audio was delivered and muted playback progressed.
- Browser checks covered the Track Detail modal, archive article shortcode playback, previous/next, automatic progression, album repeat, Media Session availability, Swup continuity and JP/EN PRESS mobile layout. The editor fixture verified insertion, valid/invalid AJAX nonces, and draft save/reopen in the disposable database.
- Existing Core PHP fixtures passed across 10 test files, including all 10 REST ownership and 5 membership ownership scenarios. PHP lint, Node landing tests, JavaScript syntax checks, the real HTTP canonical regression and Git whitespace checks passed.

## Data integrity and limitations

The official database had 19 tables. Before/after table fingerprints matched for 18. The only change in `wp_options` was the existing `_transient_doing_cron` runtime lock; comparison found no added or removed options. No official content, users or membership data changed. The snapshot preserved IDs and relationships. All test writes were confined to the disposable database.

Synthetic malformed or missing required-level metadata can be cast to zero by the existing player catalog. A deliberately shared restricted track was therefore present through an ambiguously configured normal album in both Legacy and Core. The public API excludes ambiguous eligibility, but landing uses the existing authorized catalog as specified. The original 12 albums had explicit levels 0 or 3 in the inspected snapshot. This pre-existing data-policy risk requires PM review before relying on malformed catalog entries; no security policy or stored production metadata was changed.

Physical iOS playback, production hosting/CDN caching, production analytics consent, remote/offloaded audio availability and exhaustive browser/device combinations were not verified. `music_landing` remains deferred. The existing iOS background automatic-next limitation remains out of scope. The isolated uploads mount caused existing Autoptimize cache-write warnings and CLI bootstraps produced Bogo missing-host warnings; these did not prevent the tested HTTP flows. No new application exception was observed in the browser checks.

## Retained cleanup inventory

All items below are stopped or private; deletion requires separate approval.

- Containers: `tuougm_ext03_20261225a-wordpress-1`, `tuougm_ext03_20261225a-proxy-1`, `tuougm_ext03_20261225a-db-1`.
- Volumes: `tuougm_ext03_20261225a_wp_data`, `tuougm_ext03_20261225a_db_data`, and proxy anonymous volume `088715f6455bf8321d2b338bcee42dfda83f5d486dcd29428f3f134b0a49c82a`.
- Networks: `tuougm_ext03_20261225a_isolated`, `tuougm_ext03_20261225a_ingress`.
- Private snapshot, media, credentials and test evidence: `/private/tmp/tuougm-ext03-t_lkl1vq`. Treat as sensitive; do not publish.
- Separate worktree: `/private/tmp/tuougm-ext03-worktree`, branch `core/ext-03-integration`. Shared images and all existing environments were retained.

No merge or deployment was performed.

## EXT-03-A — Standard canonical behavior

The OWNER-approved change removes the custom `redirect_canonical` filter. WordPress may redirect a duplicate-key request to a URL with a single value before the player runs. The unchanged JavaScript validator rejects duplicates only when they remain visible in the final URL. External clients must use `URLSearchParams.set()` to prevent duplicates.

Using the same isolated WordPress/MySQL project, the revised HTTP regression verified standard 301 normalization on both TOP languages, a single remaining key, UTM preservation and a successful final response. Valid direct URLs returned 200. The existing Node validator tests passed for visible duplicates, malformed and unsafe IDs. Real Chrome tests passed for JP/EN selection, invalid-ID fallback, guest and levels 0–3, no audio source or request before manual playback, and muted playback and Swup continuity. History restoration produced a persisted pageshow. The PHP lint and whitespace checks passed. All three isolated services were stopped afterward and storage was retained.

No membership policy changes were made. The malformed required-level observation remains a separate PM review item.
