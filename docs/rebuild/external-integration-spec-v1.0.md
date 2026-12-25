# TUOUGM External Music Integration — Specification v1.0

Status: OWNER decisions recorded for PM specification review. Implementation requires separate OWNER approval. TASK EXT-000-A changes documentation only.

## Baseline and ownership

The reviewed local main and fetched origin/main are `520dd56bdd03191a4321248a1744464533885311`. Core is 0.7.0, Ownership Contract 1.0, with theme `themes/TUOUGM5pjax/`. No production or runtime verification was performed.

Core owns the public route, eligibility and cache invalidation. The theme owns initial TOP URL selection and player presentation. External applications own random selection and referral URL construction. Existing player authorization remains authoritative at landing time.

## Source findings

- `plugins/tuougm-core/includes/music.php` lines 5–23 resolves `track_audio` from an ACF array, attachment ID or URL. Lines 25–73 and 77–108 check published, unprotected albums and tracks and preserve `album_tracks` order. Lines 111–141 order albums by menu order ascending, then ID descending.
- `includes/rest.php` lines 65–73 filters the catalog by `required_level` and returns private, no-store responses. `includes/membership.php` lines 75–81 resolves player access from `membership_level` for logged-in users and 0 for guests. The public endpoint must not use the current user's level.
- The music data layer casts `required_level` to integer and `archive_only` to boolean. `themes/TUOUGM5pjax/js/audio(5)-track-trigger.js` lines 520–524 excludes archive-only albums from normal selection. The existing casts alone are insufficient to distinguish malformed data from valid zero values.
- `themes/TUOUGM5pjax/functions.php` lines 657–665 enqueues the player. The script at lines 1074–1098 loads the authorized catalog and selects the first normal album without autoplay. `setAlbum` at lines 576–590 calls playback only when its autoplay argument is true. `js/pjax.js` lines 72–95 handles page views and UI reinitialization.
- The player sends `music_play` on the audio `playing` event with per-load deduplication. `docs/audio-player.md` records unverified consent and analytics delivery. The existence of `gtag` alone does not establish consent.

## EXT-01 — Public tracks

Proposed endpoint `GET /wp-json/tuougm/v1/public-tracks`. Return a JSON array of objects with only a positive integer `id` and string `title`. Return `[]` when no tracks qualify. Use the canonical stored title decoded consistently with the music data layer, independent of request locale. Deduplicate IDs in existing album and relationship order, keeping the first eligible occurrence. No audio URLs, lyrics, HTML, membership information or other metadata may be returned.

### Eligibility matrix

| Condition | Public API | Landing selection |
| --- | --- | --- |
| Published, unprotected, normal album at level 0 with published, unprotected track and usable audio reference | Include once | Allow if in current player catalog |
| Normal album with valid restricted level | Exclude | Allow only if present in current user's authorized player catalog |
| Archive-only album | Exclude | Exclude, even for authorized users |
| Unpublished or password-protected album or track | Exclude | Exclude |
| Missing or invalid relationship or unavailable audio reference | Exclude | Exclude |
| Ambiguous or malformed eligibility values | Exclude | Exclude |
| Track in both restricted and eligible public albums | Include through the public relationship only | Choose first eligible normal album in catalog order |

Reuse existing player semantics where conclusive. An unset value may be treated as public only when the existing ACF field definition and normal-catalog semantics conclusively establish the default. For example, a known optional false archive flag follows the existing false default. A known unset level follows the existing zero default only if the field's absence is confirmed to mean public. Do not turn arbitrary strings, corrupt values, missing field definitions or unavailable ACF into public access through integer casts. Verify actual field conventions in isolated fixtures before enabling such defaults. Do not rewrite stored metadata.

Resolve audio references using the existing array, attachment ID and URL conventions without building the full player catalog or fetching remote URLs. Reject absent, malformed or unresolved references. A metadata-valid URL does not prove the remote file is reachable. Define and test attachment availability with the existing storage conventions.

### CORS and caching

Allow all origins for this endpoint only, with GET, HEAD and OPTIONS. Return `Access-Control-Allow-Origin: *` without `Access-Control-Allow-Credentials`. HEAD returns headers without a response body. OPTIONS supports browser preflight without exposing private data. Preserve other REST routes' existing CORS and authentication behavior. External clients should omit credentials and nonces. Standard WordPress authentication errors remain errors.

Server TTL is 3600 seconds. Invalidate immediately after relevant changes using a shared generation token or equivalent atomic cache invalidation. A rebuild must not publish an obsolete generation after a concurrent edit. Cache only successful public results.

Invalidate on the following changes, including add, update and delete operations where applicable

- Album or track creation, title changes, publication status, password, trash, restore or deletion.
- Album ordering or `album_tracks` relationship changes.
- `required_level`, `archive_only` and their relevant ACF field definitions or defaults.
- `track_audio` changes and referenced attachment URL, file, status, deletion or storage mapping changes.
- ACF saves after values persist, direct WordPress post/meta updates, and changes affecting title or audio resolution through supported integrations.

Use post-save/status/delete hooks and relevant post-meta hooks as appropriate, including ACF writes. Verify coverage for programmatic updates and multi-worker caches. Direct SQL or external storage changes may bypass hooks; document an explicit invalidation procedure and verify it after such changes. If invalidation cannot be established, bypass the server cache until corrected.

HTTP TTL is 300 seconds. The OWNER accepts up to 300 seconds of stale public identifiers after a change. Do not add stale-while-revalidate or stale-if-error windows. Errors must use no-store and must not be cached. Verify actual WordPress, proxy and browser headers, including authenticated requests. The existing private player endpoint is unchanged and rechecks access at landing time.

## EXT-02 — Initial TOP selection

Supported URLs are `/?album=123`, `/?track=456`, `/en/?album=123` and `/en/?track=456`. Apply only once per full TOP document initialization, after the existing authorized player catalog is ready. Do not run on Swup page views, history restoration or UI rerender. Preserve unrelated query parameters including UTM values. The landing implementation must not redirect or rewrite the URL. Standard WordPress canonical redirects remain in effect.

Parse with `URLSearchParams.getAll`. Accept exactly one positive decimal safe integer per parameter. Reject signs, whitespace, decimals, exponent notation and overflow. Reject duplicates for that parameter when they are still present in the browser URL. Standard WordPress canonical redirects may normalize duplicates before JavaScript runs, so duplicate rejection is not guaranteed for the original request. External applications must use URLSearchParams.set() when constructing landing URLs to prevent duplicate parameters. A valid authorized track takes precedence. An invalid, unavailable or unauthorized track falls back to a valid authorized album. Otherwise retain normal initialization. Resolve IDs against the current authorized catalog, excluding archive-only albums even for members. For tracks in multiple eligible albums, select the first normal album in catalog order.

Use the existing non-playing selection path, such as `setAlbum(id, index, false)`, after verifying it does not assign audio src, call load/play, expand the player or navigate. Do not synthesize clicks. Preserve current playback and user actions if a delayed catalog response races with interaction. Failed catalog requests retain existing behavior. Article-based archive playback remains unchanged.

### Analytics

Preserve `music_play` and its actual-playing semantics. Introduce `music_landing` only after successful parameter-based selection, once per initial document. Proposed fields are `target_type` (album or track), `album_id` and `track_id` as strings, with an empty track ID for album-only selection. Do not send raw URLs, UTM values or private data. Use the existing consent and initialization mechanism if it can be verified. If safe integration cannot be established, defer the event without blocking landing selection. Never infer consent from `gtag` availability alone.

## EXT-03 — Verification and compatibility

Acceptance requires isolated, separately authorized testing before implementation release

1. Compare guest and authenticated public responses and types. Exercise every eligibility row, shared tracks, missing and malformed ACF values, audio resolution and deterministic deduplication.
2. Verify GET, HEAD, OPTIONS, wildcard CORS without credentials, unchanged CORS for other routes, no-store errors, 3600-second server expiry and immediate invalidation for each trigger. Exercise concurrent rebuilds and the accepted 300-second HTTP stale window.
3. Verify JP/EN TOP URLs, normal restricted selections for authorized and unauthorized users, archive exclusion, precedence, duplicates visible to the validator, standard canonical normalization, invalid parameters, fallback, UTM preservation and catalog failures.
4. Verify selection causes no audio request, playback, expansion or navigation. Check Swup, history, rerenders, desktop/mobile, existing playback and article archive behavior.
5. Verify consent-gated `music_landing` if supported and unchanged `music_play`. Test external app empty/error states and URL encoding.

## Proposed implementation impact

| Area | Files | Scope |
| --- | --- | --- |
| Core | `plugins/tuougm-core/includes/rest.php` | Register route under existing REST ownership and scoped response headers. |
| Core | `plugins/tuougm-core/includes/music.php` | Narrow public eligibility and data access helpers; preserve existing catalog behavior. |
| Core | Bootstrap/ownership files if necessary | Install invalidation hooks only after ownership acceptance; preserve atomic fallback and Contract 1.0. |
| Theme | `themes/TUOUGM5pjax/js/audio(5)-track-trigger.js` | One-time non-playing selection after catalog initialization. |
| Theme | `themes/TUOUGM5pjax/functions.php` if necessary | Supply verified TOP or consent context without exposing secrets. |
| Tests | Core tests and isolated browser fixtures | Eligibility, headers, invalidation, ownership, selection and playback regression. |

No application changes, stored metadata normalization, new diagnostics, database writes or environment recreation are authorized by this specification. Versioning and release of future implementation require separate approval. Remaining technical verification includes ACF defaults, offloaded audio behavior, actual consent integration, and hosting cache headers.
