# EXT-04 — Music Access Policy Hardening

## Scope and baseline

Based on `aadf5c0eae5c442d40c1c3f74949fa493f45d4e3` (Core 0.8.0, Ownership Contract 1.0). This change hardens application-level music authorization only. No stored metadata is migrated. Core version, membership registration, access codes, account UI and LEVEL/CLASS definitions remain unchanged.

## Authorization inventory

| Path | Enforcement |
| --- | --- |
| Core Music / Legacy music-data | Validate the ACF select definition and raw required_level before constructing an album. Skip invalid albums and malformed relationship IDs. |
| Player REST / catalog | Filter the validated album level against the current music access level. Existing response shape and private no-store policy remain. |
| Track Detail REST / standalone page | Validate each published, password-free album and its relationship before returning a track. A shared track can be accessed through an independently authorized album. The standalone page uses this same decision. |
| Track and album shortcodes | Track buttons require an authorized album relationship. Album buttons use the validated album data and current music level. Archive-only material remains playable through authorized article embeds. |
| Public tracks | Existing public-only eligibility policy remains in place, using strict level and relationship checks. No new caching. |
| Music page | Uses the same access-level resolver; the defensive fallback is guest level zero. |
| Legacy fallback | Theme equivalents apply the same validation when Core is inactive or ownership is rejected. |

## Policy matrix

| Input | Album required_level | Music user membership_level |
| --- | --- | --- |
| Integer or canonical string 0–3 | Preserve exact level | Preserve exact level for authenticated user |
| Missing album value | Public only if the compatible select has a zero choice, is optional and explicitly defaults to zero; otherwise deny | Missing user value resolves to guest level 0 |
| Empty stored value, negative, out of range, overflow, fractional, exponent or nonnumeric text | Deny album | Level 0 |
| Array, object, boolean or other unexpected type | Deny album | Level 0 |
| Missing/incompatible ACF definition | Deny album | Not applicable |
| Anonymous | Not applicable | Level 0 regardless of metadata |

An invalid user value cannot elevate access, although public level-zero material remains available. Previously permissive integer conversions could turn malformed values into a public album or an elevated user level. Those cases now deliberately differ from the old Legacy behavior. Missing optional zero defaults are retained only under the existing ACF definition contract. Invalid relationship IDs are rejected instead of being coerced to another track.

## Verification

A retained isolated EXT-03 WordPress/MySQL environment was checked for project identity, loopback binding, internal network, named storage and read-only source mounts before use. Only synthetic posts and disposable accounts in that environment were written. The official environment was not activated, reconfigured or written to.

* Actual HTTP: Core → Legacy → Core comparison covered 180 detail/standalone matrix entries per mode, valid levels 0–3, guest, shared tracks, Japanese/English detail, restricted and archive cases, and malformed album values. Core public results excluded restricted, malformed and archive-only fixtures. Eight missing/malformed user cases resolved to level zero. A malformed relationship was excluded in both modes. Separate standalone checks returned 200 for authorized controls and 404 for denied controls.
* Article-embedded track controls were checked in actual page responses. Denied detail responses contained no fixture lyrics or audio field. This is application-path verification and does not establish protection of direct media URLs or native WordPress REST exposure.
* Ownership fixture and actual HTTP catalog parity passed across seven-domain acceptance, repeated claims and deactivation/reactivation. Existing PHP test suite, changed-file PHP lint, JavaScript landing tests and git diff --check passed.
* Chrome ran with audio muted. Actual media time progressed after manual playback, including an authorized restricted article shortcode and an archive-only shortcode. Landing selection made no media request, autoplay or playback event. JP/EN, desktop/mobile, restricted selection, navigation continuity and browser-history checks passed. Physical iOS was not tested.
* Official database fingerprints were collected read-only before and after across all 19 tables. No table hash changed. Isolated WordPress, MySQL and proxy were stopped with exit status 0; their volumes and evidence were retained. Temporary synthetic data remains only in the isolated environment.

## Limitations and readiness

The test dataset includes synthetic malformed values and a local audio fixture. File availability for remote audio references and production behavior were not independently verified. Existing direct-media access, native REST exposure, client-controlled membership state and unrelated membership security remain outside scope. This change does not normalize data or change valid access decisions. No production access or deployment occurred.

Ready for PM review. No merge or deployment is authorized.
