# STEP 05-A-R1 — Final verification

## Scope and status

Reviewed commit: `8109fc056b8f1c00c66d0824537cbfaa6f8c9c4f`. Draft PR #48 remains pending OWNER approval. This review made no application changes and did not deploy or merge.

## Authenticated visual and access verification

The isolated localhost:8089 environment was temporarily served from the reviewed read-only source mounts using the previously approved procedure. A disposable account was logged in through the normal WordPress form. Legacy and Core were tested at membership levels 0, 1, 2 and 3, at 1440px and 390px in clean headless Chrome. No existing account was used. Test-only membership metadata was set on the disposable account.

- Music and MEMBERS viewport screenshots were captured for each mode, level and width (32 PNGs). Private evidence is stored outside the repository in a local temporary directory. These images may show restricted content and must remain private.
- Pixel comparison at a maximum RGB-channel difference greater than 16 found 0% changed pixels for all eight Music pairs. MEMBERS pairs ranged from 0.008% to 0.094%, localized to the lower viewport around the fixed player and overlapping content. Manual inspection of representative desktop and mobile pairs found no apparent layout regression. Playback/time-dependent UI can vary between captures; exact cause of every differing pixel was not established.
- All 16 browser runs returned HTTP 200 for the player, matched expected catalog visibility and detail authorization, and reported zero JavaScript exceptions. The dataset contains albums at required levels 0 and 3, with no distinct level-1 or level-2 album fixtures. Levels 1 and 2 were verified against the available public and level-3 restricted content.
- A separate browser pass confirmed the WordPress logged-in cookie by name only. The initial screenshot harness used the admin bar as a login indicator, which is not reliable for subscribers. The separate pass confirmed authenticated sessions at levels 0 and 3 in both modes. No cookie values were recorded.
- For both modes, the level-3 restricted album was absent from the level-0 player response and UI, and its detail returned 404. At level 3 it was visible, detail returned 200, and the actual audio element entered playing state for the selected restricted track. No access controls were bypassed.

The visual comparison is viewport-based Chromium emulation. Full-page visual review, physical iPhone behavior and authenticated production behavior were not tested.

## Read-only production comparison

Public HTTPS responses were fetched without login. The following values are externally reported, not authenticated server configuration evidence.

| Property | Local isolated HTTP | Production public HTTPS |
| --- | --- | --- |
| WordPress generator | 7.1.5 | 7.2 |
| X-Powered-By | PHP/8.3.37 | PHP/8.3.38 |
| Server header | Apache/2.4.71 (Debian) | Apache |
| Transport | Loopback HTTP | HTTPS |
| Guest player / detail | 200 / 200 | 200 / 200 |
| Guest Cache-Control, both endpoints | private, no-store, max-age=0 | private, no-store, max-age=0 |

The sampled public player, album, track and detail field names and observed types matched. Nullable fields can vary by record. The Core minimums (PHP 8.3 and WordPress 7.1.5) are satisfied by the advertised production versions. The PHP patch difference and newer WordPress version appear compatible at the declared version boundary, but actual execution on production PHP/WordPress was not tested. Production plugin versions, server configuration, cache layers, authentication, and Core activation cannot be established from public headers. HTTPS, production caching and mobile Safari behavior remain deployment risks. Existing client-controlled membership cookie and direct audio exposure are unchanged security limitations.

## Restoration and data integrity

The original source mounts were restored after each run. Core was deactivated and the original plugin ordering restored. Existing-data fingerprints and relevant options matched before and after each run. Across the verification attempts, three disposable users were created and removed; the combined user and usermeta auto-increment advances were 3 and 50 respectively. Counters were not reset. No production writes, reference environment changes, database restores or deployments were performed.

## Applicability of LEVEL 04 and CLASS 01–02

The MEMBERS template distinguishes the `sin_level` unlock levels from the `membership_level` clearance classes. They are independent values.

- LEVEL 04 is a valid MEMBERS unlock level. The template defines four unlock codes and compares `sin_level` with levels 1–4. The admin SIN LEVEL field accepts numeric values. STEP 05 player and detail authorization instead uses `membership_level`; LEVEL 04 alone does not grant music clearance.
- CLASS 01 and CLASS 02 are applicable membership classes. The MEMBERS template labels values 1 and 2 MEMBER and SUPPORTER, with CLASS 01 and CLASS 02 content. The admin select uses different display labels for values 2 and 3 (ARCHIVIST and KEEPER). These existing labels were preserved.
- The visual runs covered membership values 0–3 with matching test `sin_level` values. CLASS 01–02 presentation was included in those viewport captures. Independent combinations and the LEVEL 04 unlock flow were verified in the subsequent membership coverage closure below.
- No distinct level-1 or level-2 music albums were present in the tested dataset. Access at those levels was checked against public and level-3 restricted albums. No level-4 album or membership class was established by the dataset or the class selector. The implementation accepts integer membership values, but value 4 has no named class in these UI mappings. Testing a future level-4 music entitlement would require an approved fixture or suitable existing content.

## Local access for OWNER review

- Development site: http://localhost:8089/
- Music: http://localhost:8089/music/
- MEMBERS: http://localhost:8089/members/

The original environment and source mounts are restored. These URLs currently serve the original mounted implementation. Reviewing the PR implementation requires the previously approved isolated read-only source-mount procedure and subsequent restoration. No environment changes were made for this documentation update.

An iPhone cannot use the Mac's localhost address. Use an explicitly approved LAN test configuration or an approved HTTPS test environment for device access. Confirm the device is on the intended private network and use only normal authorized accounts. No LAN exposure is enabled by this report.

## OWNER physical iPhone checklist

1. Use an explicitly approved test environment and a normal authorized account. Keep production unchanged until separately approved. Confirm Safari version, device model and network in the test record.
2. Verify Japanese and English Music and MEMBERS layouts, login/logout and the expected membership level. Check portrait and landscape without horizontal overflow.
3. Confirm a public track plays. With a lower-level account, verify a restricted album and track are absent and direct detail access is denied. With an authorized level-3 account, verify the restricted track plays through the normal player.
4. Check play/pause, next/previous, repeat, seek and track detail open/close. Test a modal retry and standalone navigation only in an approved test environment.
5. Navigate via Swup, switch languages and use back/forward while audio plays. Confirm playback continues and the fixed player remains present.
6. Switch to another app and lock the screen. Check track completion, next track and lock-screen controls, then return to Safari. Record any failure and time without sharing cookies or credentials.
7. Record results and obtain OWNER approval before merge or deployment. Recheck public HTTPS and production-specific behavior only after an independently approved release.


## Membership coverage closure

The isolated HTTP comparison now covers all 12 combinations of SIN LEVEL 01–04 and named membership classes 01–03, plus four class-zero boundary cases, in both Legacy and Core. Test metadata was set only on a disposable account. Each combination checked the rendered lock states, class sections, and restricted Track Detail authorization. The rendered section text and reference fingerprints matched between modes for all 16 combinations.

- LEVEL 04 was independently unlocked through the normal access-code form in both modes. The cookie and persisted SIN level changed to 4 while membership class remained 1. An invalid submission preserved both values. The level-4 partial currently contains placeholder text, so this verifies the unlock and rendering path, not a substantive level-4 asset.
- CLASS 01 and 02 were checked independently of SIN level. Class-zero boundary behavior and CLASS 03 were also checked. Restricted music returned 404 in the 12 lower-class cases and 200 in the four class-3 cases per mode.
- Locked LEVEL 02 and 03 sections contain preview text and links. In the tested responses, their references did not overlap with the corresponding unlocked section references. LEVEL 04 returned its locked placeholder until unlocked. This comparison does not prove that every underlying media URL is protected.
- Existing limitations remain. The legacy guest SIN level can be read from a client-controlled cookie, and direct media URLs may be publicly accessible. No cookie manipulation or direct restricted-media retrieval was performed. Full server-side media protection and a security redesign remain outside this task.

The original plugin ordering, source mounts and existing-data fingerprints were restored and verified. Four disposable accounts across test attempts were removed; user and usermeta auto-increment counters advanced by 4 and 68. Counters were not reset. No application code was changed. Physical iPhone verification remains pending.

## Remaining decisions

No regression was found in the tested scenarios. See the membership coverage closure for access-control limitations. Production runtime execution and physical-device checks remain unverified. PR #48 remains draft pending OWNER approval. No STEP 06 work was started.
