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
