# STEP 05 — REST API compatibility

## Scope and ownership

Core 0.5.0 extends the atomic contract 1.0 claim to content, music, membership and REST. REST requires music and membership, including content and ACF through music. The theme retains the shared track template, standalone page, modal, player JavaScript and Swup. No new public endpoint is registered.

| Location | Responsibility |
| --- | --- |
| `plugins/tuougm-core/includes/rest.php` | Passive detail lookup, authorization, response construction, renderer validation and route registration |
| `plugins/tuougm-core/includes/rest-compat.php` | Global detail and renderer interfaces |
| `plugins/tuougm-core/includes/ownership.php` | Preflight, dependency closure, hook binding and atomic installation |
| `plugins/tuougm-core/tuougm-core.php` | Load passive REST definitions and advertise availability |
| `themes/TUOUGM5pjax/functions.php` | Request the complete claim, register the theme renderer after acceptance, retain legacy fallback |
| `themes/TUOUGM5pjax/inc/music-track-detail.php` | Unchanged legacy lookup and route |
| `themes/TUOUGM5pjax/template-parts/music/track-detail.php` | Unchanged shared HTML and escaping |

The legacy player registration is conditional on rejection or absence of Core. The legacy detail file is loaded only in that case. Preflight rejects missing modules or wrappers, global declaration conflicts, an initialized REST server, an existing Core route hook or renderer filter, and late claims. Repeated identical claims do not install a second hook. Arbitrary third-party callbacks that register the same route later cannot be predicted by preflight; the isolated route inventory contained one registration per route.

## REST contract

- `GET /wp-json/tuougm/v1/player` has no arguments and permits anonymous requests. It returns version, access_level and ordered albums with the existing music formatter, including archive classification and track order. Filtering uses the existing membership level. Successful responses retain `private, no-store, max-age=0`.
- `GET /wp-json/tuougm/v1/track-detail` accepts positive integer track_id and album_id and locale ja or en_US. WordPress validates parameters before the callback, returning 400 for invalid parameters. Missing, mismatched, protected, unpublished or unauthorized content retains the existing 404 response. Callback responses retain the private no-store header. WordPress validation errors do not acquire a new custom header.
- Success retains track_id, album_id, title, html and url. The theme filter `tuougm_core_track_detail_renderer` returns a callable accepting the authorized context. The public Core adapter validates its result. Missing, invalid, empty or failing renderers produce a non-disclosing 503 error with no-store headers only after authorization. Denied requests never invoke the renderer.

## Verification

The development identity was checked before writes. PHP 8.3.37 and WordPress 7.1.5 were used. The running containers retain their original read-only mounts. A temporary, isolated PHP filesystem overlay loaded the proposed source with the existing development database. The active-plugin option was overridden in each test process, not persisted. The original environment and plugin ordering were unchanged. The temporary overlay was removed.

| Check | Result |
| --- | --- |
| Ownership and existing music/membership fixtures | Passed, including missing ACF/module, declaration and hook conflicts, late and initialized REST claims, renderer conflict, atomic rejection and idempotence |
| REST synthetic fixtures | Passed for levels 0–3, unavailable relationships, protected and unpublished records, invalid renderers, no-store and authorization before rendering |
| WordPress runtime | Legacy, accepted Core, rejected Core and subsequent legacy processes returned identical checked response fingerprints; each route registered once |
| Dataset | 12 albums, 64 unique tracks and 68 album-track references; duplicate cross-album references account for the difference |
| Runtime authorization | Guest, missing metadata and levels 0–3; both locales and all track references at level 3, representative restricted cases at lower levels; 400 and 404 validation cases |
| Authentication | WordPress cookie/nonce validation with a disposable session accepted a valid nonce, rejected an invalid nonce with 403 and downgraded a missing nonce to guest |
| Renderer | Identical standalone and modal HTML for both implementations; missing/invalid renderer returned 503 and no-store, with denied requests still 404 and no renderer invocation |
| Audio | All 64 local audio references returned HTTP 206 and an audio/video Content-Type for a byte-range request |

Headless Chrome used the existing isolated frontend with guest REST responses generated in memory by the Core overlay. It verified playback, next/previous, repeat controls, embedded playback, modal navigation, a simulated 503 with retry and standalone link, Japanese/English modal display, Swup continuity and browser back/forward. No JavaScript exceptions were observed. The development CSP generated style, script and image security console messages; the deliberate 503 also generated a network console message. This is a browser integration check with intercepted responses, not an end-to-end HTTP deployment of the new PHP. Authenticated visual and physical-device testing remain unverified.

## Integrity and rollback

Disposable accounts were used only in the isolated development database. Each run removed only its own account and associated user metadata. Fingerprints of existing users, user metadata, posts, post metadata, terms, relationships, role configuration and relevant options matched before and after. The exact active-plugin state and order matched. Across five measured runtime attempts, user and usermeta auto-increment counters advanced by 5 and 83 respectively; the final successful run advanced them by 1 and 19. Counters were not reset. Two early attempts failed because of the temporary overlay path, not application ownership; cleanup and integrity checks passed.

Disable Core or revert this change as a unit to restore the legacy routes and theme lookup. The rejected-claim and subsequent legacy processes confirmed fallback without partial route installation. No data migration or rewrite flush is needed.

## Existing limitations and remaining verification

The existing client-controlled sin_level and direct audio/native REST exposure remain outside this extraction. No authorization policy or delivery mechanism was changed. Production compatibility and physical-device verification remain pending. A full browser run against a deployed HTTP instance of the new PHP remains for an environment with the worktree mounted; this task did not alter running mounts or start duplicate services. No production or reference environment was accessed.


## STEP 05-A — HTTP runtime verification (blocked pending approval)

### Environment and authorization

The reviewed application source is commit `042034265cadab51f0f8de6ef783ca0442ee69cb` on `core/step-05-rest-api`. The running `tuougm_core_dev` WordPress container instead bind-mounts the themes and plugins from `TUOUGM-core-step-01`, currently at the STEP 04 branch. The mounted PHP hashes differ from the reviewed source. No source mount, container, volume or plugin state was changed. No database writes were requested; full data fingerprints were not collected for this read-only investigation.

The development proxy binds only 127.0.0.1:8089. Its fixed target is `http://wordpress/`, with forward proxying off. WordPress and MySQL share the internal `tuougm_core_dev_core_private` network. The proxy also uses `tuougm_core_dev_core_front`. The named volumes are `tuougm_core_dev_core_wordpress` and `tuougm_core_dev_core_db`. Database name, server identity, home URL and active theme matched the approved development environment. Core was inactive. PHP 8.3.37 and WordPress 7.1.5 were observed. No reference or production service was accessed.

### Actual HTTP baseline

Read-only requests to the **currently mounted legacy implementation** returned the following. These are not results for the reviewed STEP 05 PHP.

| Request | HTTP | Cache-Control |
| --- | --- | --- |
| Guest player | 200 | private, no-store, max-age=0 |
| Authorized detail, ja and en_US | 200 | private, no-store, max-age=0 |
| Invalid locale or missing arguments | 400 | absent |
| Invalid REST nonce | 403 | no-cache, must-revalidate, max-age=0, no-store, private |
| Nonexistent detail | 404 | private, no-store, max-age=0 |

The guest player and detail JSON keys matched their legacy contracts. The actual reviewed Core HTTP responses, authenticated levels 0–3, valid/missing nonces, HTTP 503, single route registration, deactivation fallback and browser integration remain unverified in this phase. The earlier STEP 05 process-overlay and intercepted-browser results do not substitute for these tests.

### Renderer exception defect

A standalone PHP fixture executed the exact reviewed theme renderer and Core rendering adapter with a template stub that emitted a sentinel and then threw. The output-buffer level was 1 before invocation and 2 afterward; the partial sentinel remained in the open buffer. Core returned a WP_Error with status 503, but the theme never reached `ob_get_clean()` at `functions.php:361`. Core catches the exception at `includes/rest.php:59` without closing the buffer. This creates a risk of partial HTML contaminating the HTTP JSON response. The fixture is not an HTTP test, and no claim is made about the actual HTTP body until the reviewed source can be served.

Proposed minimal correction, subject to PM/OWNER approval, is to capture the initial buffer level in the theme renderer and use `try/finally` to close all buffers opened above that level on both success and failure. Read the rendered contents before cleanup on success. Let the exception propagate to the existing Core catch, which returns the approved 503. Do not change authorization or response contracts. No application correction has been applied.

### Proposed isolated HTTP procedure — approval required

1. Verify the clean reviewed source, original Compose project identity, database identity, volume names, current plugin ordering, and data fingerprints. Preserve the private original environment file without printing its values. Record the original mounts and pinned images.
2. Prepare a private temporary Compose override changing only the WordPress themes/plugins bind sources to the reviewed STEP 05 worktree, keeping their existing read-only destinations. Keep the original project, volumes, networks, image digests, PHP/Apache settings, MU guards and loopback proxy binding. Validate the merged configuration with `config --quiet` and inspect the resolved mount targets without printing secrets.
3. After OWNER approval, recreate only the development WordPress service using the original Compose file plus the override, the same project name and private environment file, `up -d --no-deps --no-build --pull never wordpress`. This briefly interrupts development HTTP. Check proxy DNS/health; if it cannot reconnect, stop and use the separately approved proxy restart/recreation contingency. Do not restart or recreate the database.
4. Verify mounted file hashes and the environment identity again. Follow STEP 04-A for disposable accounts, fingerprints and counters. Temporarily activate Core, test both routes over real HTTP with cookie nonces and levels 0–3, then restore the exact original plugin state and ordering. Delete only the disposable accounts. Do not alter music or membership data belonging to existing users.
5. To test missing, invalid and throwing renderers over HTTP without changing application files, request approval for a temporary development-only MU test fixture mounted read-only. Gate it on the verified development identity and an ephemeral private token, never commit the token, and remove the fixture after testing. Record buffer levels and check JSON, 503, no-store and authorization precedence without logging private content. Use a clean browser profile against actual HTTP for modal, retry, standalone navigation, playback, language and Swup checks.
6. Roll back by removing the override and fixture from the Compose invocation and recreating only the development WordPress service with the original configuration and same volumes. Check original mounts, proxy health, legacy HTTP behavior, plugin ordering and fingerprints. No volume removal, database restore, rewrite flush or image pull is part of this procedure. Stop on any identity or integrity mismatch.

### Current outcome

No infrastructure or application changes were made, no test accounts were created, and no plugin state was changed. No auto-increment counters were reset. Actual new-code HTTP and browser testing is blocked pending OWNER approval of the environment procedure and renderer correction. Authenticated visual and physical-device verification remain deferred. No merge or deployment was performed.


## STEP 05-A-R1 — Corrected renderer and actual HTTP verification

### Correction and automated regression

The theme renderer now records the initial output-buffer level, captures successful HTML, and uses `finally` to discard only buffers opened above that level. Exceptions propagate to the existing Core handler. Pre-existing buffers and their contents are preserved. Authorization, response schemas, shared templates and player code were not changed.

`plugins/tuougm-core/tests/renderer-buffer-test.php` exercises the actual theme callback and Core response with isolated WordPress stubs. Success, missing/invalid renderers, exceptions before and after output, nested buffers, pre-existing buffers, non-disclosure and authorization before rendering passed. These are synthetic regression tests, separate from the HTTP tests below.

### Approved environment and actual HTTP results

The approved temporary read-only source mounts served the corrected PHP through the isolated WordPress server at localhost:8089. The original project, pinned images, named volumes, internal networks, loopback proxy and outbound safeguards were retained. Only the development WordPress service was recreated. The temporary MU fixture was gated by an ephemeral private token and the development identity, mounted read-only, and had no effect on ordinary requests.

Actual HTTP responses were compared between Legacy and Core on the same dataset, including guest and authenticated levels 0–3, missing membership metadata, valid/invalid/missing nonces, public/restricted content, invalid IDs, relationships and locales, and Japanese/English rendering. Full response values and types matched for the tested cases, including all 12 albums and 64 unique tracks (68 album-track references). Each route had one registered endpoint. Legacy behavior was verified again after deactivation.

| Case | Actual HTTP | Cache-Control |
| --- | --- | --- |
| Guest player/detail success | 200 | private, no-store, max-age=0 |
| Authenticated success | 200 | no-cache, must-revalidate, max-age=0, no-store, private |
| Invalid arguments or locale | 400 | absent in the tested response |
| Invalid REST nonce | 403 | no-cache, must-revalidate, max-age=0, no-store, private |
| Nonexistent, mismatched or unauthorized detail | 404 | matched Legacy for the same request |
| Missing, invalid or throwing renderer | 503 | private, no-store policy; authenticated HTTP headers include WordPress no-cache directives |

The temporary fixture verified missing/invalid renderers and exceptions before output, after partial output and with nested buffers. Each failure returned valid JSON without partial HTML or exception details. Buffer levels and pre-existing contents were preserved. Denied requests retained their 404 behavior and did not invoke the renderer.

### Browser integration

A clean headless Chrome profile used actual HTTP responses without interception. Player initialization, distinct album and track selection, audio Range responses, previous/next, repeat back to the first track, embedded playback, modal navigation, intentional 503 handling, retry after recovery, standalone navigation, English presentation, Swup continuity and browser back/forward passed. The final run observed seven audio 206 responses, five REST 200 responses and one intentional REST 503. There were no JavaScript exceptions; the one network console error was the intentional 503. Earlier test attempts selected the already-playing album or clicked an already-playing track, which toggles playback; the final run selected a distinct album and verified actual track IDs in the audio element.

Authenticated visual review and physical-device verification remain deferred to STEP 08. Production compatibility was not tested.

### Integrity, cleanup and restoration

Three disposable accounts were created across the HTTP test attempts and removed with their associated metadata. User and usermeta auto-increment counters advanced by 3 and 48 respectively; counters were not reset. Existing post, metadata, taxonomy, user, role and relevant option fingerprints and the exact active-plugin state/order matched the pre-test snapshot. No existing accounts or music content were changed.

The original WordPress source mounts and hashes were restored. The database and proxy retained their original container identities and images; the recreated WordPress container retained its original image. Legacy HTTP behavior was checked after restoration. The fixture was no longer loaded, and the private temporary fixture, token and overrides were removed. No reference or production environment was accessed or changed.
