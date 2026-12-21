# TASK 002 — Runtime verification audit

## Scope and evidence

Branch `core/phase-01-baseline`. This report supplements the two unchanged TASK 001 reports. All checks target the local Compose project. No production access, configuration edits, SQL writes, user changes, rewrite flushes or plugin operations were performed. Normal HTTP requests may trigger WordPress background activity; database changes were not independently audited.

**VERIFIED_RUNTIME** means observed in the running containers, database, HTTP responses or browser. **VERIFIED_SOURCE** identifies code inspection. **INFERRED** identifies interpretation. **UNVERIFIED** marks missing evidence. No credentials or personal user records are included.

## 1. Environment and versions

VERIFIED_RUNTIME — Compose reports the WordPress and database services running, with the database healthy. WordPress is available at `http://localhost:8088/` and returned HTTP 200. The port is bound to 127.0.0.1:8088. The container's WordPress version file reports 7.1.5, PHP CLI reports 8.3.37, and SQL `SELECT VERSION()` reports MySQL 8.0.46. PHP web SAPI version was not independently queried. The active stylesheet and template options both specify TUOUGM5pjax. Two MU plugin files are present, for LAN URL handling and local sync safety.

The sandbox could not reach Docker or localhost directly. Read-only Docker and HTTP checks were run with host access. Browser checks used a separate local tab.

## 2. Database and WordPress configuration

VERIFIED_RUNTIME — `permalink_structure` is `/%postname%/`, `WPLANG` is `ja`, `blog_public` is 0. Upload path is empty and year/month folders are enabled. WordPress REST lists the site types `story`, `music_album`, `music_track`, and the taxonomies `story_category`, `story_timeline`, `story_type`, `related_character`, `related_location`. The database also contains gallery posts and gallery-cat terms. Their absence from the public REST type/taxonomy lists does not prove they are unregistered.

Published posts include 11 stories, 30 galleries, 12 albums, 64 tracks, 22 pages and 57 standard posts. Album types stored are 8 Album, 1 EP and 3 Single. Album required levels are eight 0 and four 3. These are local counts, not production counts.

Read-only SQL used the local `wp_` prefix. Representative queries, with no user identifiers, are shown below.

```sql
SELECT VERSION();
SELECT option_name, option_value FROM wp_options
WHERE option_name IN ('template','stylesheet','permalink_structure','active_plugins','blog_public','WPLANG');
SELECT post_type, post_status, COUNT(*) FROM wp_posts GROUP BY post_type, post_status;
SELECT taxonomy, COUNT(*) FROM wp_term_taxonomy GROUP BY taxonomy;
SELECT meta_value, COUNT(*) FROM wp_postmeta WHERE meta_key='album_type' GROUP BY meta_value;
SELECT meta_value, COUNT(*) FROM wp_postmeta WHERE meta_key='required_level' GROUP BY meta_value;
SELECT meta_key, COUNT(*) FROM wp_usermeta
WHERE meta_key IN ('sin_level','membership_level') GROUP BY meta_key;
```

Stored rewrite rules were read without flushing. First matching patterns for the tested paths were the Bogo language-prefixed story rules, the unprefixed story rules, and the custom `^en/tracks/([^/]+)/?$` for English tracks. The request filter in `functions.php:541–593` can subsequently rewrite query vars. Pattern matching alone does not establish the final WP_Query result.

## 3. Active plugins

VERIFIED_RUNTIME — `active_plugins` option and installed plugin headers give the following. These are the site's configured active plugins, not a list of all installed plugins.

| Plugin | Version |
| --- | --- |
| `advanced-custom-fields/acf.php` | 6.8.12 |
| `ai-seo-assistant/ai-seo-assistant.php` | 0.1.0 |
| `all-in-one-wp-migration/all-in-one-wp-migration.php` | 7.112 |
| `autoptimize/autoptimize.php` | 3.1.17 |
| `bogo/bogo.php` | 3.9.3 |
| `classic-editor/classic-editor.php` | 1.7.0 |
| `contact-form-7/wp-contact-form-7.php` | 6.2.6 |
| `custom-post-type-permalinks/custom-post-type-permalinks.php` | 3.6.0 |
| `duplicate-page/duplicatepage.php` | 4.5.9 |
| `intuitive-custom-post-order/intuitive-custom-post-order.php` | 3.2.0 |
| `post-views-counter/post-views-counter.php` | 1.8.2 |

## 4. ACF field groups

VERIFIED_RUNTIME — Six published field groups and 40 fields were read from `acf-field-group` and `acf-field` posts. Group location rules are stored with the groups. History_sub_ttl targets story plus history, timeline and RELATED target story, キャラクター詳細 targets story plus characters, and album詳細 and track詳細 target the respective music post types. No gallery-specific or membership group appeared in this inventory.

| Group | Group key |
| --- | --- |
| History_sub_ttl | `group_6a7906974edc9` |
| timeline | `group_6a79095595d6d` |
| RELATED | `group_6a7bd4c47192f` |
| キャラクター詳細 | `group_6a894937961a6` |
| album詳細 | `group_6acb49ec3333d` |
| track詳細 | `group_6acc758d8806f` |

The table records the stored field settings. A dash means the setting is absent or not applicable. Conditional logic was empty on the inspected definitions. Group subfields repeat under their respective parent fields.

| Group or parent | Field | Key | Type | Required | Return / choices |
| --- | --- | --- | --- | --- | --- |
| History_sub_ttl | `subttl` | `field_6a79069738028` | text | No | — |
| timeline | `timeline_year` | `field_6a79095595d6d` | text | No | — |
| timeline | `timeline_order` | `field_6a79097872f2a` | text | No | — |
| RELATED | `related1` | `field_6a7bd4c41a09c` | group | No | — |
| RELATED | `related2` | `field_6a7e51862e878` | group | No | — |
| RELATED | `related3` | `field_6a7e51932e87b` | group | No | — |
| RELATED | `related4` | `field_6a7e519e2e87e` | group | No | — |
| RELATED | `related5` | `field_6a7e51ac2e881` | group | No | — |
| RELATED / related1 | `link` | `field_6a7e51526a040` | text | No | — |
| RELATED / related1 | `linktext` | `field_6a7e516f6a041` | text | No | — |
| RELATED / related1 | `blank` | `field_6a7e51c42e884` | true_false | No | — |
| RELATED / related2 | `link` | `field_6a7e51862e879` | text | No | — |
| RELATED / related2 | `linktext` | `field_6a7e51862e87a` | text | No | — |
| RELATED / related2 | `blank` | `field_6a7e51ff2e885` | true_false | No | — |
| RELATED / related3 | `link` | `field_6a7e51932e87c` | text | No | — |
| RELATED / related3 | `linktext` | `field_6a7e51932e87d` | text | No | — |
| RELATED / related3 | `blank` | `field_6a7e52122e886` | true_false | No | — |
| RELATED / related4 | `link` | `field_6a7e519f2e87f` | text | No | — |
| RELATED / related4 | `linktext` | `field_6a7e519f2e880` | text | No | — |
| RELATED / related4 | `blank` | `field_6a7e52252e887` | true_false | No | — |
| RELATED / related5 | `link` | `field_6a7e51ac2e882` | text | No | — |
| RELATED / related5 | `linktext` | `field_6a7e51ac2e883` | text | No | — |
| RELATED / related5 | `blank` | `field_6a7e52482e889` | true_false | No | — |
| キャラクター詳細 | `mainpic` | `field_6a89780ca828d` | image | No | id |
| キャラクター詳細 | `full_name` | `field_6a894935a54f1` | text | No | — |
| キャラクター詳細 | `type` | `field_6a894f51873f2` | text | No | — |
| キャラクター詳細 | `role` | `field_6a894f62873f3` | text | No | — |
| album詳細 | `artist_name` | `field_6ae57396348cb` | text | No | — |
| album詳細 | `archive_only` | `field_6ae5739c348cc` | true_false | No | — |
| album詳細 | `album_title_en` | `field_6acb49ecbcbd4` | text | No | — |
| album詳細 | `album_type` | `field_6acb4a3bd7734` | select | Yes | value / Album, EP, Single |
| album詳細 | `album_tracks` | `field_6acb4a8ecc5df` | relationship | No | object / music_track |
| album詳細 | `required_level` | `field_6acb4ad8eb7b4` | select | Yes | value / 0, 2, 3 |
| album詳細 | `album_description_ja` | `field_6adb74c336a9d` | textarea | No | — |
| album詳細 | `album_description_en` | `field_6adb74d136a9e` | textarea | No | — |
| track詳細 | `track_title_en` | `field_6acc758e4ca54` | text | No | — |
| track詳細 | `track_audio` | `field_6acc75d74ca55` | file | No | url |
| track詳細 | `track_credit` | `field_6acc763e4ca56` | text | No | — |
| track詳細 | `track_description_ja` | `field_6adc2aab6c327` | wysiwyg | No | — |
| track詳細 | `track_description_en` | `field_6adc2abc6c328` | wysiwyg | No | — |

The relationship field `album_tracks` returns objects and selects music_track. `track_audio` is a file field returning URL, while `inc/music-data.php:83–99` also accepts IDs and arrays. The stored meta contains attachment IDs. `required_level` choices are 0, 2 and 3. No ACF definition for `track_type` or `track_external_url` was found in these groups, although the data formatter reads them. Check whether these are intentionally absent before changing the API.

```sql
SELECT ID, post_parent, post_name, post_excerpt, post_content
FROM wp_posts WHERE post_type IN ('acf-field-group','acf-field');
```

The query was processed locally to extract field settings only. No field values were edited.

## 5. Content and relationships

VERIFIED_RUNTIME — Album 533 stores an ordered relationship to track 529 and subsequent tracks. Track 529 stores attachment ID 530 in `track_audio`. The album relationship is serialized in post meta, not represented by `post_parent`. All 64 track records reference existing attachment records. There are 63 distinct referenced attachment IDs, so at least one is shared. The audio MIME check found 64 audio references.

STORY has five pairs sharing an `_original_post` value, with five `ja`, five `en_US` and one missing `_locale`. The unassigned story is ID 435. The observed `_original_post` values were nonnumeric URL-shaped values. Bogo's `includes/post.php:133–195` queries by the stored value, so matching pairs can still be found, but the value differs from the expected original post ID convention. Review provenance and translation behavior before migration. Do not normalize it during this task.

## 6. Audio and Media Library

VERIFIED_RUNTIME — 63 audio attachments have 63 distinct `_wp_attached_file` paths, all present under the local uploads directory. All 63 are referenced by the 64 tracks. No missing or unreferenced audio attachment was found in that set. The table uses relative upload URLs under `/wp-content/uploads/`; it checks physical existence, not HTTP playback of every file.

VERIFIED_SOURCE and local file scan — 44 MP3s exist under `themes/TUOUGM5pjax/audio/`. All 44 basenames appear literally in theme PHP, JS or HTML; four source files contain `/audio/`. Literal matches do not prove that the corresponding markup is active. Theme audio and Media Library files are separate storage locations. No files were copied or moved.

```sql
SELECT p.ID, m.meta_value FROM wp_posts p
LEFT JOIN wp_postmeta m ON m.post_id=p.ID AND m.meta_key='_wp_attached_file'
WHERE p.post_type='attachment' AND p.post_mime_type LIKE 'audio/%';
SELECT t.ID, m.meta_value, a.ID FROM wp_posts t
LEFT JOIN wp_postmeta m ON m.post_id=t.ID AND m.meta_key='track_audio'
LEFT JOIN wp_posts a ON a.ID=CAST(m.meta_value AS UNSIGNED)
WHERE t.post_type='music_track';
```

| Attachment ID | Upload path / URL suffix | Physical file |
| --- | --- | --- |
| 530 | `2026/10/track01_01.mp3` | Present |
| 536 | `2026/10/track01_02.mp3` | Present |
| 539 | `2026/10/track01_03.mp3` | Present |
| 542 | `2026/10/track01_04.mp3` | Present |
| 545 | `2026/10/track01_05.mp3` | Present |
| 548 | `2026/10/track01_06.mp3` | Present |
| 551 | `2026/10/track01_07.mp3` | Present |
| 555 | `2026/10/track01_08.mp3` | Present |
| 558 | `2026/10/track01_09.mp3` | Present |
| 561 | `2026/10/track01_10.mp3` | Present |
| 564 | `2026/10/track01_11.mp3` | Present |
| 567 | `2026/10/track01_12.mp3` | Present |
| 570 | `2026/10/track01_13.mp3` | Present |
| 573 | `2026/10/track01_14.mp3` | Present |
| 576 | `2026/10/track01_15.mp3` | Present |
| 581 | `2026/10/track04_01.mp3` | Present |
| 584 | `2026/10/track04_02.mp3` | Present |
| 587 | `2026/10/track04_03.mp3` | Present |
| 590 | `2026/10/track04_04.mp3` | Present |
| 593 | `2026/10/track04_05.mp3` | Present |
| 598 | `2026/10/track03_11.mp3` | Present |
| 601 | `2026/10/track03_01.mp3` | Present |
| 604 | `2026/10/track03_02.mp3` | Present |
| 607 | `2026/10/track02_13.mp3` | Present |
| 610 | `2026/10/track03_03.mp3` | Present |
| 613 | `2026/10/track03_04.mp3` | Present |
| 616 | `2026/10/track03_05.mp3` | Present |
| 619 | `2026/10/track03_06.mp3` | Present |
| 622 | `2026/10/track03_07.mp3` | Present |
| 625 | `2026/10/track03_08.mp3` | Present |
| 628 | `2026/10/track03_09.mp3` | Present |
| 631 | `2026/10/track03_10.mp3` | Present |
| 636 | `2026/10/track02_01.mp3` | Present |
| 639 | `2026/10/track02_02.mp3` | Present |
| 642 | `2026/10/track02_03.mp3` | Present |
| 645 | `2026/10/track02_04.mp3` | Present |
| 648 | `2026/10/track02_05.mp3` | Present |
| 651 | `2026/10/track02_06.mp3` | Present |
| 654 | `2026/10/track02_07.mp3` | Present |
| 656 | `2026/10/track02_08.mp3` | Present |
| 659 | `2026/10/track02_09.mp3` | Present |
| 662 | `2026/10/track02_10.mp3` | Present |
| 665 | `2026/10/track02_11.mp3` | Present |
| 668 | `2026/10/track02_12.mp3` | Present |
| 733 | `2026/10/哀戦士.mp3` | Present |
| 749 | `2026/10/BUILD-NOTHING-MAKE-EVERYTHING.mp3` | Present |
| 804 | `2026/11/NEVERSAYDIE.mp3` | Present |
| 806 | `2026/11/NEVERSAYDIE_1.mp3` | Present |
| 808 | `2026/11/NEVERSAYDIE_2.mp3` | Present |
| 813 | `2026/11/we-shall-over-come.wav` | Present |
| 817 | `2026/11/king-of-jump.wav` | Present |
| 819 | `2026/11/dead-eye.wav` | Present |
| 821 | `2026/11/brain.wav` | Present |
| 883 | `2026/11/Forgot-The-Glue.mp3` | Present |
| 930 | `2026/11/Plastic-Bought-and-Sold.mp3` | Present |
| 932 | `2026/11/Where-are-we-going.mp3` | Present |
| 935 | `2026/11/Should-I-build-or-should-I-stack.mp3` | Present |
| 938 | `2026/11/Make-It-Real.mp3` | Present |
| 939 | `2026/11/Cut-The-Wrong-Part.mp3` | Present |
| 941 | `2026/11/Gunpla-Is-Not-Dead.mp3` | Present |
| 943 | `2026/11/Its-In-Your-Hands.mp3` | Present |
| 945 | `2026/11/BUILD-NOTHING-MAKE-EVERYTHING-English-Ver.mp3` | Present |
| 951 | `2026/11/Its-In-Your-Hands-1.mp3` | Present |

## 7. Membership

VERIFIED_RUNTIME — Both `sin_level` and `membership_level` have three user-meta rows. Each key has one row at level 1, one at 2 and one at 3. These are aggregate counts only. No user accounts were used for authenticated testing.

VERIFIED_SOURCE — `page-members.php:29–60` reads `sin_level` for the gate. Anonymous visitors can supply the cookie; a logged-in user with empty metadata can have the cookie value persisted. The form can update the level. `page-request-access.php` initializes sin_level from the cookie or 1. In contrast, `tuougm_player_access_level` in `functions.php:1092–1098` uses logged-in `membership_level`, with anonymous access 0. The profile save hook writes both values and checks manage_options. Display names in the admin column and profile selector differ for levels 2 and 3. The cookie is client-controlled and should receive a separate authorization review.

## 8. REST API checks

VERIFIED_RUNTIME — Anonymous HTTP requests were made without cookies or credentials.

| Request | Result |
| --- | --- |
| `GET /wp-json/tuougm/v1/player` | 200, access_level 0, 8 albums, version 1. |
| `GET /wp-json/tuougm/v1/track-detail?track_id=529&album_id=533&locale=ja` | 200, track_id, album_id, title, html, url. |
| Same detail with `track_id=0` | 400, rest_invalid_param. No custom Cache-Control header observed for validation failure. |
| Same detail with `track_id=999999` | 404, tuougm_track_unavailable. |
| `track_id=597&album_id=595&locale=ja` | 404 for an existing track in a level-3 album. |

Successful player/detail responses and callback 404s included `Cache-Control: private, no-store, max-age=0`. Player album keys were id, title, artist_name, archive_only, title_en, type, artwork, release_date, description, required_level, tracks. Track keys were id, title, title_en, type, src, lyrics, external_url. The response was inspected in memory and audio URLs and lyrics were not copied into the report.

VERIFIED_SOURCE — `functions.php:1100–1122` filters albums by required_level. `inc/music-track-detail.php` checks publication, password, level and track membership in the album. Authenticated responses at different levels remain UNVERIFIED because authorized test credentials were not provided. Native REST and direct file access require a separate exposure review.

## 9. Bogo and routing

VERIFIED_RUNTIME — HTTP 200 with one H1 and one canonical was observed for `/story/history/`, `/story/history/origin/`, `/en/story/history/`, `/en/story/history/origin/` and `/en/tracks/stackism/`. No redirect was observed for those paths. Story pages emitted ja/en-US alternate links. The English track page had no hreflang in the inspected response. Browser navigation from STORY to EN reached `/en/story/`. The track detail link on the English music page opened its modal.

VERIFIED_SOURCE — Bogo 3.9.3 defaults to post/page in `plugins/bogo/includes/post.php:82`; the theme adds story. The custom track route uses a single post and English ACF fields. Actual story translation grouping is described above. A full verification of every translation link and browser refresh for every pair remains UNVERIFIED. HTTP requests above exercised direct loads.

## 10. Swup and player

VERIFIED_RUNTIME — In Chrome at 1383px, the homepage displayed all three Swup containers and the player. The STORY link navigated to `/story/`, and browser back/forward returned to the expected pages. A homepage single was played, then navigation to STORY preserved the player display and its elapsed time advanced. The English MUSIC page opened the Stackism detail modal. Next displayed the following track and Close dismissed the modal. Playback was paused after the check. The browser reported no warning or error logs in the inspected interval.

This confirms a representative navigation and playback path. DOM object identity was not instrumented. Mobile viewport, actual iOS background behavior, all failed network requests, and all navigation combinations remain UNVERIFIED. No browser console errors observed does not establish that every resource loaded successfully.

## 11. Differences from TASK 001

- TASK 001 could not inspect the database. ACF return formats, required settings, actual album types and user-level counts are now verified.
- The 44 theme MP3s coexist with 63 Media Library audio files. A preliminary check used the wrong meta key and reported no physical matches. Rechecking `_wp_attached_file` found all 63.
- Local REST type exposure excludes gallery even though gallery posts exist. Source registration and public REST exposure must be distinguished.
- The observed nonnumeric Bogo original-post values and one missing story locale require review. Five matching pairs were found.
- Source expects `track_type` and `track_external_url`; the current ACF groups do not define them.

## 12. Unresolved issues and risks

- No authenticated level-by-level API or MEMBERS test was performed. No users or metadata were changed.
- No complete mobile viewport or browser network trace was captured.
- The actual runtime registration list of non-REST types was not extracted from a bootstrapped WordPress process. Source registration and database content are available.
- Full media HTTP and Range checks, direct-file protection and native REST access at each level remain unverified.
- No production comparison was performed. Local search visibility is disabled through blog_public.
- The observed Bogo original-post values need investigation before changing translation data. Do not change existing values as part of extraction.

## 13. Recommendations for the next phase

1. Preserve current CPT/taxonomy keys, ACF field keys and return formats, shortcode names, REST schemas and routing behavior.
2. Separate registration and access policy from presentation while retaining theme templates and persistent player markup.
3. Review cookie trust, native REST visibility and direct media access before assigning new authorization ownership.
4. Use authorized test accounts for level-specific checks and record mobile, refresh and network behavior in a later verification pass.
5. Keep one owner per hook and plan any future rewrite flush and rollback explicitly. No Core implementation has been started.
