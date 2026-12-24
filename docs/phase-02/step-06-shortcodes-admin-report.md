# STEP 06 — Shortcodes and Administration

## Scope and ownership

Core 0.6.0 extends Ownership Contract 1.0 to the atomic content, music,
membership, REST, shortcodes and admin claim. Shortcodes depend on music
and membership; admin depends on membership and shortcodes. The theme
sorts its complete request with `SORT_STRING` before comparing the accepted
list. This corrects the R3 ordering mismatch without accepting partial claims.

| Responsibility | Owner after acceptance |
| --- | --- |
| Music shortcode registration, lookup, validation and context | Core, `includes/shortcodes.php` |
| Button markup and escaped presentation | Theme renderer in `functions.php` |
| Neutral escaped fallback when the renderer is unavailable | Core |
| Editor insertion UI, assets and authenticated AJAX | Core, `includes/admin.php` |
| Profile fields, list columns and save-hook wiring | Core admin and existing membership policy |
| Layout shortcodes and their editor controls | Theme, `inc/tuougm-shortcode-inserter.php` |

The theme retains the layout helpers `url`, `title`, `tmp_dir`, `get_tmp`,
`clear`, `sub`, `wrap` and `block`. Existing music shortcode syntax,
attributes, trigger selectors and access decisions are preserved. The
compatibility files retain callable global entry points. When the full claim
is rejected or Core is inactive, the theme retains the legacy implementations.

## Ownership and renderer

The claim validates dependency closure, implementation and wrapper availability,
existing declarations, registration conflicts and lifecycle timing before
installing hooks. Repeated identical claims do not install again. Theme
presentation is supplied through `tuougm_core_music_shortcode_renderer`;
shortcode fallback escapes titles and labels. Track Detail rendering remains
separate from shortcode fallback.

R3 adds `shortcodes-admin-ownership-test.php` for the original unsorted
comparison, canonical complete claims, repeated claims, missing dependencies,
partial rejection and wrapper declarations. Separate real WordPress bootstrap
checks injected shortcode, AJAX and profile-hook conflicts and confirmed
rejection with legacy ownership, as well as an accepted complete claim.
Missing and invalid shortcode renderers were checked for neutral escaped output.
Existing ownership, membership,
music, REST and renderer fixtures were also run. The REST ownership fixture
was run with each of its eight scenario arguments.

## Runtime verification

Tests used an isolated disposable database clone, a separate loopback HTTP
endpoint and read-only STEP 06 source mounts. No intercepted HTTP responses
were used. Legacy, Core and Core-deactivated fallback were compared against
the same clone. The dataset contained 12 albums and 64 tracks.

- WordPress shortcode output hashes matched for every album and track for
  guests and the disposable account levels, including invalid IDs and layout
  shortcode samples. Existing published content was not edited.
- Authenticated editor screens supported track and album insertion. Generated
  shortcodes survived saving and reopening a disposable draft; preview
  rendering and embedded playback were exercised in Chrome.
- The editor AJAX action returned 200 with a valid nonce and 403 for invalid
  or missing nonces and for an unauthorized subscriber with a valid nonce.
- Actual profile forms preserved independent SIN LEVEL and CLASS values,
  including levels 01–04 and classes 00–03. Authorized updates, missing-input
  defaults and rejected unauthorized updates matched across ownership modes.
  Existing labels and callback priorities were retained.
- Hook counts matched across modes. The editor action had one registration,
  each profile hook retained its two distinct rendering callbacks, and each
  profile-save hook had one persistence callback.
- 73 actual REST cases per mode matched in status, JSON hash and cache
  headers. Cases included guest and authenticated requests, nonce variants,
  Japanese and English locales, restricted content and invalid arguments.
  Synthetic REST fixtures separately cover unavailable and password-protected
  content and renderer failure behavior.
- Chrome checks covered playback, next/previous, repeat toggle, modal
  navigation, Swup continuity, English navigation and back/forward in all
  three modes. Each run observed four HTTP 206 media responses, five REST
  responses and no JavaScript exceptions or console errors.

These are desktop automated browser results. Physical iOS testing, authenticated
visual sign-off on real devices and production compatibility remain deferred.
The existing iOS background automatic-next limitation is outside STEP 06.
Other editor configurations have not been independently verified. Existing
password-protected music edge cases were tested synthetically where no
matching live fixture was available.

## Data integrity and restoration

The R1 investigation identified probable test artifacts. R2 used independent
ownership and dependency checks, a private row-level recovery manifest and a
transaction with exact affected-row guards. The targeted persistent cleanup
removed two confirmed test posts, five associated metadata rows and one
term relationship. No historical snapshot is asserted to be the exact
pre-test state. The initial row-count harness attempt rolled back and the
pre-cleanup fingerprint was checked before the corrected transaction.

Subsequent writes were confined to the disposable clone. Its source snapshot
was consistent and verified before tests; the clone used separate storage,
database identity and loopback access, with outbound safeguards maintained.
Five disposable accounts and a draft were created. Cleanup removed only
those accounts, their 88 metadata rows, the draft and three generated
post/revision records, eight postmeta rows and one term relationship.
An initial cleanup guard rolled back because the harness read the row count
after a marker statement. The corrected transaction checked each affected
count immediately before committing.

Observed source versus clone AUTO_INCREMENT values were posts 993 → 996,
postmeta 5674 → 5681, users 45 → 49 and usermeta 829 → 942. These are reported
metadata observations, not a reset or a guarantee of the next allocated ID.
No counters were reset.

After testing, fingerprints for persistent posts, postmeta, terms,
term taxonomy, relationships, users, usermeta, options, comments,
commentmeta and links matched the post-R2 baseline. This includes the
relevant ACF, Bogo, audio-reference, role and rewrite data stored in those
tables. The original development containers and mounts remained in place,
the original endpoint served a static HTTP 200, and the clone's plugin
ordering was restored before stopping its services. Clone storage and
private recovery evidence remain retained. No reference or production
environment was modified.

## Existing limitations

Membership label inconsistencies and cookie-based access decisions are
existing behavior and were not changed. Security remediation, direct-media
protection, routing, external integration, audio migration and duplicate
content cleanup remain outside this step. No production access or deployment
was performed. Rollback consists of deactivating Core so the complete legacy
theme path resumes. The fallback was verified in the disposable environment.
