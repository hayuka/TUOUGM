# Phase B-09 — Official local integration

## Result

Core 0.7.0, Ownership Contract 1.0, is active in the official local site at `http://localhost:8088/`. The application source is the approved `main` revision `b8ada675f59ef0eac458e8d52d9b471e98f3d260`. This phase changes no application behavior, database schema, URLs, media or production environment. The documentation branch is `core/phase-b09-official-local-integration`.

## Preflight and application

- Verified Compose project `tuougm-site`, its WordPress and MySQL containers, the `tuougm_site_wordpress_data` and `tuougm_site_db_data` volumes, and the theme/plugin bind mounts under the official repository. Port 8088 returned HTTP 200. The separate Core development project on 8089 was not used or modified.
- Runtime: PHP 8.3.37, WordPress 7.1.5, ACF 6.8.12, Bogo 3.9.3, CF7 6.2.6 and Classic Editor 1.7.0. The active theme remained `TUOUGM5pjax`.
- The original worktree was on `core/phase-01-baseline` at `9c0ba2bfbb1d416af1eb9ec3e26f9424b8f8a001`. Its tracked tree was clean. Its unique commit contained four documents already identical to approved main. No incoming tracked path collided with an existing untracked or ignored file. The original branch remains available.
- Preserved `matereal/`, `package-lock.json`, and `themes/twentytwentyfive/`. Created the dedicated branch directly from the verified `origin/main` with `git switch --no-overwrite-ignore -c`; the existing bind mounts immediately exposed the approved source. No container recreation or third-party plugin changes were needed.
- Activated `tuougm-core/tuougm-core.php` using the WordPress plugin API. No rewrite flush, URL replacement, schema change, media move or content migration was performed. The application tree matches the approved revision.

## Private backup and recovery

Before switching source, a consistent single-transaction SQL dump, an archive of the existing active theme and relevant local configuration, and the WordPress configuration were saved in a private directory outside the repository under `~/.local/share/tuougm-official-integration/`. The private `checksums.json` records sizes and SHA-256 values. All five recorded files were rehashed successfully, the SQL dump contained all 19 tables, and the archive was opened and checked. The directory also holds private before/after fingerprints and browser evidence. No backup or credentials are committed.

| Backup | Bytes | SHA-256 |
| --- | ---: | --- |
| SQL dump | 4746305 | `a351b93ee50869abed50ac91caaaf4bdc112c5232719c409fba51db8a3290a4f` |
| Application/config archive | 366143910 | `af54e069115b48ebfa905a8d1172e1e54d49d09a9aad38b9b76903dab0fff1be` |

For rollback, first deactivate Core through the WordPress plugin API and verify the theme takes its Legacy path. The previous source remains in the original branch and private archive. If full source rollback is required, preserve any subsequent changes, verify the original branch and untracked paths, then switch back with `git switch --no-overwrite-ignore core/phase-01-baseline`. Compare the original active-plugin list and ordering against the private backup and restore only that option through WordPress if necessary. Verify the site and fingerprints. A full database restore is not part of routine rollback and requires separate approval.

## Ownership and compatibility

The runtime claim was accepted for `admin`, `content`, `membership`, `music`, `rest`, `routing`, and `shortcodes` together. Both Track Detail and music-shortcode theme renderer filters were present. Core and Legacy registered matching post types, taxonomies and shortcodes. Each REST endpoint had one registration. Administration hook counts matched; Core consolidated two legacy REST registration callbacks into one.

Read-only bootstraps with and without Core compared the complete catalog and track data hashes, guest Player JSON, and 24 localized Track Detail cases. All matched for 12 albums and 64 tracks. The official HTTP Player and Track Detail endpoints returned 200 with private/no-store headers, and invalid detail arguments returned 400. All 34 distinct local guest-catalog audio URLs returned 206 with audio MIME and Content-Range.

Core was briefly deactivated and reactivated through the WordPress plugin API for actual HTTP rollback verification. Legacy served Player and PRESS successfully, and the guest Player JSON matched after reactivation. The original 11 plugins retained their relative order. Core is active at the end.

## HTTP, visual and playback checks

- Japanese and English TOP, MUSIC, MEMBERS, STORY and PRESS, Japanese gallery, both TRACK routes and a representative album returned 200. The advertised `/en/gallery/` returned 404 in both Legacy and Core. This is a pre-existing gallery language-link limitation, recorded without changing routing.
- All 14 successful representative pages emitted one self-referencing canonical. TOP, MUSIC, MEMBERS, PRESS, STORY and gallery archive emitted Japanese and English hreflang. TRACK and album pages did not emit hreflang in the observed output.
- Muted Chrome checked 14 pages at 1440px and 390px. All had the fixed player and canonical, and no horizontal overflow was measured. Private screenshots include desktop/mobile samples. The browser used `--mute-audio` and forced media volume to zero. External requests and write requests were blocked in the test browser. Console messages in the classified run were blocked requests; no application exceptions were observed.
- Actual embedded playback advanced from 3.62s to 5.45s through Swup navigation with the same media element. The Track Detail modal opened and rendered. A media HTTP 206 was observed. The first playback attempt in a repeat run occurred before initialization; the check passed after waiting for initialization.
- Existing editor/profile/AJAX hook registrations were inspected without saving content or creating users. Authenticated official visual testing, physical iOS, and official persistent-write editor tests were not performed. STEP 08 contains the isolated authenticated and write-test evidence.

## Data integrity

The official database contained 19 tables, including eight plugin-specific tables in addition to the 11-table development baseline. All 19 were fingerprinted. Eighteen tables were byte-identical at the row level. Within `wp_options`, only `active_plugins` and the WordPress runtime `_transient_doing_cron` differed. The original plugin order was preserved with Core added. Posts, metadata, users, terms and relationships, Bogo and ACF values, audio references, rewrite options and other plugin settings were unchanged. No test users, drafts or other persistent test records were created.

PHP lint passed for 72 Core/theme PHP files. `docker compose config --quiet` and Git whitespace checks passed. The official site remains running with Core active. No production or reference environment was accessed.

## OWNER iPhone review

Physical iOS testing remains outstanding. Check Japanese/English navigation, login and membership visibility, player controls, Track Detail modal, Swup playback continuity, and screen-lock/background playback. The existing iOS automatic-next issue remains deferred.

The official port is loopback-only. iPhone access would require explicitly enabling the existing `docker-compose.iphone.yml` LAN override and its URL/CSS conversion safeguards through the iPhone start/stop scripts. This can recreate the official WordPress service and expose a selected private LAN address. No LAN configuration was enabled here. Obtain OWNER approval before doing so.
