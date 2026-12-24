# STEP 08 — Final integration verification

## Scope and result

Baseline `2e8143efb58def9e00ec2c1d4839f26a6734b684` integrates Core 0.7.0 with Ownership Contract 1.0. This step verifies the existing implementation. It makes no application, schema, URL, rewrite, or production changes. The acceptance results below apply to the isolated local runtime. Production compatibility and physical iOS remain deferred.

## Environment and method

A fresh disposable database and separate WordPress volume were provisioned from a consistent read-only snapshot of the existing Core development database. The database identity, credentials, storage and internal network were separate. The proxy was bound to loopback, source mounts were read-only, and the existing outbound HTTP, mail, update, indexing and browser safeguards remained in effect. Media was copied to the disposable volume for real HTTP and Range checks. No database URL replacement, rewrite flush, counter reset, volume removal or destructive cleanup was performed.

The original development services, mounts and database were preserved. The reference and production environments were not accessed. An initial WordPress image bootstrap attempted to write to read-only source mounts. Only the new disposable service was corrected to initialize core files outside those mounts. A temporary renderer fixture was mounted read-only from private storage and gated by the disposable database identity, loopback host, request path and an ephemeral token. It was installed after ownership preflight. Ordinary requests were unaffected.

Tests used real WordPress HTTP responses, authenticated sessions for disposable accounts, and Chrome with `--mute-audio` plus muted, zero-volume media elements. No REST response interception was used. Screenshots, credentials, fixture material, database evidence and private browser profiles remain outside Git. The disposable services were stopped and their storage retained.

## Ownership and routing

- All seven domains were claimed together, in canonical order, with dependency validation and idempotent repeat claims. The PHP fixtures covered incomplete, incompatible, missing-dependency, collision and late claims. Rejected claims did not install partial ownership.
- Actual WordPress bootstrap comparisons covered Legacy, Core, deactivated fallback and Core again. The same registered post types, taxonomies, selected hooks, shortcodes, rewrite fingerprint and single REST registrations were observed. The runtime inventory included 9 non-builtin post types and 6 taxonomies, including registrations from installed plugins.
- 170 actual HTTP routes per mode matched for status, redirects, language, title, headings, canonical/hreflang, metadata and links. This included Japanese and English home, MUSIC, STORY categories and details, TRACK details, archives and invalid paths. Fourteen representative routes also matched with Bogo unavailable.
- Deactivating Core restored the legacy path without a data restore or rewrite flush.

## Music, REST and media

- All 12 albums and 64 tracks, including 68 album-track references, matched across ownership modes. Catalog values, ordering, relationship and audio-reference resolution were compared.
- All 136 localized detail responses per mode matched in status, JSON value and cache headers. The earlier 80-case REST matrix per mode also covered guest and authenticated nonces, invalid arguments and unavailable content.
- All 63 distinct local audio URLs returned HTTP 206, an audio MIME type and Content-Range for a byte-range request. The first test harness did not percent-encode a Japanese filename. Encoding it correctly resolved the sole failed request; the source file was present throughout.
- Actual HTTP checks returned 400 for invalid arguments, 404 for unavailable or restricted content, and 503 for missing, invalid, throwing and nested-buffer renderers. Error JSON contained no partial HTML or exception details and carried private, no-store headers. Restricted requests did not invoke the renderer. Synthetic buffer tests separately verified preservation of pre-existing buffers.
- Browser testing exercised the 503 error UI and retry after renderer recovery. Normal rendering and modal navigation continued to work.

## Membership and administration

- Disposable accounts covered all 16 combinations of LEVEL 01–04 and CLASS 00–03, plus an administrator and missing/empty metadata. Presentation and restricted-track responses matched between modes. Independent level and class values, initialization, all four valid codes, invalid codes, default and cookie-based registration, and profile persistence were exercised.
- Authorized profile saves persisted both values independently. Unauthorized submissions redirected to MEMBERS and left the target metadata unchanged. Existing label inconsistencies were preserved.
- Track and album shortcode output was compared for all published content across representative access levels. Layout shortcode samples and invalid IDs matched. Editor insertion, saving, reopening, preview and AJAX nonce/capability checks passed. Callback counts matched and the transferred REST routes were registered once.

## Browser and visual results

- Legacy, Core and fallback passed actual muted desktop playback, embedded shortcode and modal playback, pause/resume, seek, next/previous, automatic next and repeat wrap. The player and audio element persisted through Japanese/English Swup navigation and back/forward. Media currentTime advanced approximately 1.16–1.25 seconds per observation window. Six HTTP 206 media responses were observed per mode. No JavaScript exceptions or console errors were recorded; the Core 503 was intentional.
- Desktop 1440px and mobile 390px viewport comparisons covered Japanese and English TOP, MUSIC, MEMBERS, STORY, gallery, archives, PRESS, story and track details, the player and Track Detail modal. Layout metrics and overflow checks matched. The only initial pixel difference was 1.296% on the Japanese desktop MEMBERS lock screen. After the boot animation settled, that comparison matched. No structural difference was found.
- Authenticated membership comparisons covered 18 disposable accounts at both widths and languages. In total, 122 Legacy/Core viewport pairs had identical measured layout. Two initial images differed by 1.296% and 0.241% of pixels above the comparison threshold. Both matched after a 5.5-second settling interval. Private screenshots are retained outside Git.

## Integrity and restoration

All 11 persistent development table fingerprints matched before and after testing, including after services stopped. Existing IDs, slugs, ACF values, Bogo metadata, audio references, taxonomy relationships, users, roles, rewrite rules and plugin configuration were preserved.

The disposable clone retained test accounts and drafts. The existing ordering plugin's `hicpo_refresh` on an admin request incremented `menu_order` by one for 59 existing clone posts after draft creation. No other existing post columns changed. Clone transients and the cached user count changed as expected. The original serialized active-plugin option and ordering were restored exactly. No persistent data was repaired or migrated. All disposable services are stopped and storage is retained.

## Limitations and checks

The existing client-controlled `sin_level` cookie, native REST exposure, direct media URL access and membership label inconsistencies remain unchanged. These are pre-existing security and presentation limitations, not new Core behavior. Physical iOS, background automatic-next on iOS, additional editor configurations and production runtime compatibility remain unverified. No security remediation, audio migration, new theme, external API or deployment was performed.

PHP lint passed for 28 Core and relevant theme files. No PHP fatal, parse, warning or notice lines were found in the captured WordPress container logs. Twenty-one standalone PHP fixture runs passed. The isolated Compose configuration passed validation. The root Compose syntax was checked with placeholder environment values without starting services. Git whitespace checks are recorded with the final commit.
