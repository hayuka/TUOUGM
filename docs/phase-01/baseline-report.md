# TUOUGM current system baseline

## Scope and evidence

Branch: `core/phase-01-baseline`. Source baseline: `010c900dd40b47b54a95e12069836cc7cd813dfd`. This is a source/configuration audit, not a production inspection. Paths below are relative to `themes/TUOUGM5pjax/` unless stated otherwise. Line numbers refer to this baseline.

The local Compose query returned no running containers. No database or production configuration was inspected. ACF definitions, active plugins, actual posts/users, deployment configuration, HTTP responses and browser behavior therefore remain unverified. Repository presence does not imply runtime activation. Existing documentation is background only; the current source takes precedence. No audio was moved or copied.

## Architecture

WordPress loads the active theme's `functions.php`, which registers post types, taxonomies, rewrites, shortcodes, admin hooks, REST routes and frontend assets. It includes `inc/music-data.php`, `inc/music-track-detail.php`, `inc/tuougm-track-inserter.php` and `inc/tuougm-shortcode-inserter.php` (functions.php:1050–1051,1124–1125). This couples content registration and access policy to the active theme. Presentation lives in templates, template parts, CSS and JS. `style.css` identifies the theme; most visual styles are in `css/style.css`.

`header.php` emits the document head, SEO metadata, navigation and `#swup-header`; `footer.php` emits `#swup-footer` and the persistent player outside the replaced containers. `js/pjax.js` configures Swup with `#swup-header`, `#swup`, `#swup-footer`; the head plugin retains scripts/styles, updates language attributes and replaces other head content. The page:view hook calls page and members initializers and player button state synchronization. The persistent player is not re-created by container replacement. Direct navigation and PJAX have different initialization paths.

### Template responsibilities

| Files | Responsibility |
| --- | --- |
| `front-page.php`, `en-page.php` | Home presentation; language-specific home template exists, but assignment of the latter is not verified. |
| `page.php`, `page-press.php`, `template-parts/press-{ja,en}.php` | Generic page rendering and dedicated PRESS presentation/content. |
| `page-members.php`, `memberbody*.php`, `page-request-access.php`, `page-login.php`, `page-recover-credentials.php`, `page-upgrade-access.php` | Membership screens, registration/login and legacy body variants. Verify which body variants are included before moving. |
| `archive-story.php`, `story.php`, `story_top.php`, `story_history.php`, `story_characters.php`, `story_single.php`, `single-story.php` | Story archive, category and article presentation. Some are explicitly included rather than selected by the WP hierarchy. |
| `taxonomy-story_category.php`, `taxonomy-story_type.php` | Story taxonomy views. |
| `page-music.php`, `single-music_track.php`, `template-parts/music/track-detail.php` | Music display and track detail; detail part also rendered by REST. |
| `index.php`, `single.php`, `archive.php`, `404.php` | WordPress fallback views. |
| `functions_old.php`, `inc/tuougm-music-migration.php` | Historical code; not included by current functions.php. Do not execute or delete without ownership review. |

### Assets and lifecycle

`functions.php:1128–1164` enqueues WordPress jQuery, bundled Modaal 0.4.4, Swup 4.10.0 and Swup Head Plugin 2.3.1, common/PJAX scripts, player, track modal and carousel scripts. Stackism assets are conditional on the front page; check navigation into the home page when changing enqueue ownership. `js/common.js` owns page UI and members initialization; `js/accordion.js` handles accordion behavior; `js/lyric.js`, `js/home-singles-carousel.js`, `js/music-track-modal.js`, `js/stackism-feature.js` provide page features. `js/audio(5)-track-trigger.js` is the active persistent player; `js/audio.js`, `js/audio_old.js`, `js/audio(5)-track-trigger_old*.js`, `js/tuougm-track-trigger.js` are not enqueued by the current enqueue block. The vendor bundles are local; other external dependencies include site analytics and externally hosted media/fonts. Inspect actual network traffic before migration.

## Content and routing

| Registration | Source | Observed behavior |
| --- | --- | --- |
| `post` archive customization | functions.php:333–363 | Archives rewrite/visibility adjustments. |
| `gallery`, `gallery-cat` | functions.php:364–402 | Public gallery archive and hierarchical category; no explicit REST exposure for the taxonomy. |
| `story` | functions.php:403–462 | Public, archive, REST, `story` rewrite without front. |
| `story_category` | functions.php:489–534 | Hierarchical, public, REST, `story` rewrite. Shares URL namespace with stories. |
| `story_timeline`, `story_type` | functions.php:607–675 | Hierarchical taxonomies, public/REST, timeline/type rewrites. |
| `related_character`, `related_location` | functions.php:687–762 | Public/REST non-hierarchical taxonomies, character/location rewrites. |
| `music_album`, `music_track` | functions.php:769–828 | Public REST-enabled CPTs, archives with albums/tracks rewrites. Album-to-track relationship is stored in ACF, not a native parent relationship. |

Registration arguments determine visibility; the installed rewrite table and plugin filters are not verified. Native REST exposure of published CPTs is separate from the custom player endpoint's access checks.

Bogo is extended to localize `story` (functions.php:65–74); the switcher also handles track URLs (76–120). Track translations use a single track with English fields and a language-prefixed URL, rather than separate Bogo track posts. A custom rewrite for `/en/tracks/{slug}/` and a versioned rewrite flush are at 128–147. The story request filter (541–593) parses the request path, strips a recognized language prefix, retains language query vars and resolves story posts before categories. It uses `get_page_by_path` without a language constraint: duplicate slugs, category/post collisions and translated posts require regression tests. Bogo behavior depends on active plugin/version and rewrite ordering. Never flush rules as a side effect of an audit.

## ACF and stored data

No local ACF JSON definitions or PHP field-group registrations were found in the theme. Field types/choices below are inferred from consumers, **not verified field settings**. Obtain field groups and return formats from the local ACF UI/database before migration; do not change values.

| Field | Consumer / expected shape |
| --- | --- |
| `album_description_ja`, `album_description_en` | Localized album description used by front-page.php:174 and page-music.php:55. |
| `artist_name`, `album_title_en` | Album text; artist has a default in inc/music-data.php:24–32. |
| `album_type` | Album classification; frontend uses Album/EP/Single values. Actual choice/return settings unknown. |
| `archive_only`, `required_level` | Boolean-like display flag and numeric access threshold; distinct concepts. |
| `album_tracks` | Ordered relationship array of IDs or WP_Post objects; inc/music-data.php:44–60. |
| `track_audio` | File value accepted as array with URL, attachment ID, or URL string; inc/music-data.php:83–99. |
| `track_title_en`, `track_type`, `track_external_url` | Track text/classification/link; inc/music-data.php:103–119. |
| `track_description_ja`, `track_description_en` | Localized track description; inc/music-track-detail.php:42. |
| `subttl`, `related1`…`related5` | Presentation-related story fields; related groups are read as link/text/target data. Confirm group definitions. |
| `timeline_year`, `timeline_order` | Timeline metadata used for sorting/display; field origin and types need confirmation. |

Titles, body, thumbnails and menu_order are native WordPress fields. `tuougm_seo_title` is page metadata, not evidence of an ACF group. User metadata includes `membership_level` and `sin_level`; `sin_level` is also used as a cookie. Additional DB-only fields cannot be enumerated from source.

## Audio and player

The repository scan found 44 MP3 files under `audio/` in the active theme (220,149,079 bytes). No audio was found in the scanned other theme/plugin source directories; uploads and Docker volumes were not inspected. Some older page/member markup references direct `audio/trackXX_XX.mp3` paths, including front-page.php and memberbody_pre3.php. Whether each legacy reference is reachable is unverified.

Current music data is attachment/ACF driven: `tuougm_get_track_data` resolves `track_audio` array URL, numeric attachment ID via `wp_get_attachment_url`, or a string. `tuougm_get_album_data` walks `album_tracks` in stored order, omitting unpublished/password-protected or wrong-type records. A track can be associated with more than one album; the detail lookup validates membership in the requested album. No actual attachment-to-file inventory is available without DB/uploads access.

### REST contract

| Endpoint | Contract |
| --- | --- |
| `GET /wp-json/tuougm/v1/player` | functions.php:1100–1122. Public permission callback; derives level from logged-in `membership_level` (anonymous 0), returns `version: 1`, `access_level`, `albums`. Published passwordless albums ordered `menu_order ASC, ID DESC`; filters required_level <= level. Response `Cache-Control: private, no-store, max-age=0`. |
| `GET /wp-json/tuougm/v1/track-detail` | inc/music-track-detail.php:45–72. Required positive `track_id`, `album_id`, locale enum `ja`/`en_US`; checks published/passwordless track and album, access level and relationship. Returns IDs, title, rendered HTML and URL or 404; same no-store header. |

Album objects contain ID, normalized title, English title, artist, type, artwork, date, filtered description, archive flag, level and tracks. Track objects contain ID, normalized title, English title, type, src, stripped lyrics and external URL. The detail HTML uses the theme template part. `js/music-track-modal.js` fetches details and coordinates modal navigation. Player JS fetches the catalog with WordPress REST nonce when available, stores playback state in the persistent document and uses a single Audio element. It sets src, loads and plays tracks, handles ended/next/repeat, Media Session, wake lock and optional diagnostics. Browser policy and mobile background behavior cannot be proven by source inspection. Track URLs are returned to authorized clients; application-level filtering alone does not protect directly accessible media or other public REST routes.

## Membership

`tuougm_player_access_level` (functions.php:1092–1098) uses user meta, not the cookie. The player/admin display map at 923–939 is 1 MEMBER, 2 SUPPORTER, 3 PREMIUM, with MEMBER fallback. The profile selector at 997–1008 instead labels 2 ARCHIVIST and 3 KEEPER; this is a naming inconsistency, not evidence of different stored numeric levels. `tuougm_save_user_levels` (1025–1043) writes both user meta fields for users with manage_options. `page-members.php` uses `sin_level` for its gate and may initialize it from a cookie; request-access writes level data. A client-controlled cookie must not be treated as a security boundary. Audit effective authorization separately before moving it; actual user values and registration settings were not inspected.

## Shortcodes and administration

`functions.php:207–269` registers `url`, `title`, `tmp_dir`, `get_tmp`, `clear`, `sub`, `wrap`, `block`. Most are presentation helpers; `get_tmp` includes template parts and warrants review for safe attribute handling. `inc/tuougm-track-inserter.php:595,641` registers `tuougm_track` and `tuougm_album`; the former renders player triggers, the latter checks album level. The editor inserter and AJAX list require edit_posts; `inc/tuougm-shortcode-inserter.php` adds editor controls. PRESS templates use the track shortcode and CF7; header uses Bogo's switcher. Actual shortcode usage in database post bodies is unknown. WordPress, Bogo, ACF and CF7 implement their own APIs; plugin installation/activation must be checked in a running instance.

## Risks and unknowns

- Theme switch currently changes content registration and routes. Preserve CPT/taxonomy names, rewrite slugs, capability behavior, hook order, shortcode names, response schemas and existing templates during extraction.
- ACF group definitions and Bogo translation metadata may be database-only. Inventory actual field keys, formats, active plugins, rewrite rules and representative data before migration.
- Public REST CPTs and direct media URLs may bypass player catalog filtering; evaluate exposure independently. Never rely on cookie level for authorization.
- SEO description/title logic in header.php uses page metadata and excerpts; Bogo/WordPress head output and Swup replacement need live duplicate/canonical checks.
- Some legacy files and direct audio references may still be used by stored templates/content. No removal is authorized.
- Docker Compose declares WordPress/PHP and database images and mounts theme/plugins; running versions and active plugin list were not verified. Review `docker-compose.yml` and optional iPhone overlay for environment-specific behavior without exposing secrets.

## Repository asset inventory

The following inventory lists files in the active theme, grouped by directory. Binary assets are listed by name only; presence does not establish runtime use. The repository also contains plugin directories for ACF, Bogo, CF7, Autoptimize, Site Kit, WP Mail SMTP, intuitive custom post order and other utilities, plus the site-specific AI SEO Assistant. Their activation and settings require a running WordPress instance. Do not extract third-party plugin internals into Core.

### theme root

- `.DS_Store`
- `404.php`
- `admin_post.css`
- `archive-story.php`
- `archive.php`
- `editor-style.css`
- `en-page.php`
- `footer.php`
- `front-page.php`
- `functions.php`
- `functions_old.php`
- `header.php`
- `index.html`
- `index.php`
- `memberbody1.php`
- `memberbody2.php`
- `memberbody3.php`
- `memberbody4.php`
- `memberbody_pre1.php`
- `memberbody_pre2.php`
- `memberbody_pre3.php`
- `memberlogoff.html`
- `page-login.php`
- `page-members.php`
- `page-music.php`
- `page-press.php`
- `page-recover-credentials.php`
- `page-request-access.php`
- `page-upgrade-access.php`
- `page.php`
- `single-music_track.php`
- `single-story.php`
- `single.php`
- `story.php`
- `story_characters.php`
- `story_history.php`
- `story_single.php`
- `story_top.php`
- `style.css`
- `taxonomy-story_category.php`
- `taxonomy-story_type.php`

### audio/

- `.DS_Store`
- `track01_01.mp3`
- `track01_02.mp3`
- `track01_03.mp3`
- `track01_04.mp3`
- `track01_05.mp3`
- `track01_06.mp3`
- `track01_07.mp3`
- `track01_08.mp3`
- `track01_09.mp3`
- `track01_10.mp3`
- `track01_11.mp3`
- `track01_12.mp3`
- `track01_13.mp3`
- `track01_14.mp3`
- `track01_15.mp3`
- `track02_01.mp3`
- `track02_02.mp3`
- `track02_03.mp3`
- `track02_04.mp3`
- `track02_05.mp3`
- `track02_06.mp3`
- `track02_07.mp3`
- `track02_08.mp3`
- `track02_09.mp3`
- `track02_10.mp3`
- `track02_11.mp3`
- `track02_12.mp3`
- `track02_13.mp3`
- `track03_01.mp3`
- `track03_02.mp3`
- `track03_03.mp3`
- `track03_04.mp3`
- `track03_05.mp3`
- `track03_06.mp3`
- `track03_07.mp3`
- `track03_08.mp3`
- `track03_09.mp3`
- `track03_10.mp3`
- `track03_11.mp3`
- `track04_01.mp3`
- `track04_02.mp3`
- `track04_03.mp3`
- `track04_04.mp3`
- `track04_05.mp3`

### css/

- `module.css`
- `music-track-modal.css`
- `stackism-feature.css`
- `style.css`

### img/

- `.DS_Store`
- `about_kv.png`
- `about_kv.webp`
- `about_kv_sp.png`
- `about_kv_sp.webp`
- `album1.png`
- `album1.webp`
- `album2.png`
- `album3.png`
- `album4.png`
- `bg_bottom.png`
- `bg_bottom.webp`
- `bg_characters.png`
- `bg_ft.png`
- `bg_ft.webp`
- `bg_goods.png`
- `bg_goods.webp`
- `bg_goods_sp.png`
- `bg_goods_sp.webp`
- `bg_history.png`
- `bg_info.png`
- `bg_info.webp`
- `bg_info_top.png`
- `bg_member.png`
- `bg_rena.jpg`
- `bg_rena_sp.png`
- `bg_top.png`
- `bg_top.webp`
- `bg_video.png`
- `bg_video.webp`
- `bn2.png`
- `bn2.webp`
- `bn2_en.png`
- `bn2_en.webp`
- `bn_photobook.png`
- `btn_play.png`
- `btn_play.webp`
- `btn_play_en.png`
- `btn_play_en.webp`
- `goods01.png`
- `goods01.webp`
- `goods02.png`
- `goods02.webp`
- `goods03.png`
- `goods03.webp`
- `goods04.png`
- `goods04.webp`
- `goods05.png`
- `goods05.webp`
- `history-main-visual.png`
- `history-timeline.png`
- `home-members-bg.jpg`
- `home-members-sp.jpg`
- `home-members-title.png`
- `howto_01.png`
- `howto_01_sp.png`
- `howto_02.png`
- `howto_02_sp.png`
- `howto_03.png`
- `howto_03_sp.png`
- `icon_add.png`
- `icon_caution.png`
- `icon_info.png`
- `icon_login.png`
- `isthis.png`
- `isthis.webp`
- `kv.png`
- `kv.webp`
- `kv_bg_01.webp`
- `kv_bg_02.webp`
- `kv_bg_03.webp`
- `kv_bg_04.webp`
- `kv_bg_05.webp`
- `kv_bg_06.webp`
- `kv_sp.png`
- `kv_sp.webp`
- `logo.png`
- `logo.webp`
- `logo_big.png`
- `logo_big.webp`
- `ma_01.png`
- `ma_02.png`
- `ma_03.png`
- `newlogo.png`
- `next.png`
- `next.webp`
- `og_pic.png`
- `og_pic.webp`
- `ogp.png`
- `ogp.webp`
- `origin.png`
- `origin.webp`
- `pause.png`
- `pause.webp`
- `pause_round.png`
- `pauseall.png`
- `pauseall.webp`
- `play.png`
- `play.webp`
- `play_round.png`
- `playall.png`
- `playall.webp`
- `pre.png`
- `pre.webp`
- `sample.png`
- `sample.webp`
- `sample_skin.png`
- `sample_skin.webp`
- `share.png`
- `share.webp`
- `share_en.png`
- `share_en.webp`
- `single2.png`
- `single2.webp`
- `single3.png`
- `skin01.png`
- `skin01.webp`
- `skin02.png`
- `skin02.webp`
- `st_archive_01.jpg`
- `st_archive_02.jpg`
- `st_archive_03.jpg`
- `st_archive_04.jpg`
- `st_kv.jpg`
- `sub_kv.png`
- `sub_kv.webp`
- `sub_kv_sp.png`
- `sub_kv_sp.webp`
- `sys01.png`
- `sys01.webp`
- `sys02.png`
- `sys02.webp`
- `sys03.png`
- `sys03.webp`
- `top_info@2x.png`
- `top_info@2x.webp`
- `tuougm-history-timeline.png`
- `tuougm-history-visual.png`
- `tuougm-stackism-medley.mp4`
- `wallpaper_01.png`
- `wallpaper_02.png`
- `wallpaper_03.png`
- `wallpaper_04.png`
- `wallpaper_05.png`
- `wallpaper_sp_01.png`
- `wallpaper_sp_thumb_01.png`
- `wallpaper_thumb_01.png`
- `wallpaper_thumb_02.png`
- `wallpaper_thumb_03.png`
- `wallpaper_thumb_04.png`
- `wallpaper_thumb_05.png`
- `wave.png`

### img/gallery/

- `pic_01.png`
- `thumb_01.png`

### inc/

- `.DS_Store`
- `music-data.php`
- `music-track-detail.php`
- `tuougm-music-migration.php`
- `tuougm-shortcode-inserter.php`
- `tuougm-track-inserter.php`

### js/

- `.DS_Store`
- `accordion.js`
- `audio(5)-track-trigger.js`
- `audio(5)-track-trigger_old.js`
- `audio(5)-track-trigger_old2.js`
- `audio.js`
- `audio_old.js`
- `common.js`
- `home-singles-carousel.js`
- `lyric.js`
- `music-track-modal.js`
- `pjax.js`
- `stackism-feature.js`
- `tuougm-track-trigger.js`

### press-assets/

- `.DS_Store`
- `TUOUGM_EKLEKTIK_Press_Kit.pdf`
- `TUOUGM_IDIOTEQ_Press_Kit.pdf`
- `TUOUGM_Press_Kit.pdf`
- `TUOUGM_RIOT_Press_Kit.pdf`

### template-parts/

- `press-en.php`
- `press-ja.php`

### template-parts/music/

- `track-detail.php`

### vendor/modaal/0.4.4/

- `LICENSE.txt`
- `SOURCE.md`
- `modaal.min.css`
- `modaal.min.js`

### vendor/swup/2.3.1/

- `LICENSE`
- `SwupHeadPlugin.umd.js`

### vendor/swup/4.10.0/

- `LICENSE`
- `SOURCE.md`
- `Swup.umd.js`


## Additional operational observations

- `page-request-access.php:20–53` creates a WordPress user and initializes `sin_level` from the cookie or 1; it does not explicitly set `membership_level`. Registration and clearance are separate from music membership. The members gate also accepts a cookie for anonymous visitors and can persist it when logged-in meta is empty. Review this trust boundary before designing authorization in Core.
- `story.php` queries stories by `story_category`, sorts by numeric `timeline_order`, groups by `story_timeline` and `timeline_year`; these are content relationships beyond the URL filter. `subttl` is read as post meta in lists and as an ACF field in the detail view.
- The player exposes optional diagnostic logging via `tuougm_player_debug=1`; the script uses bounded session storage. Screen wake lock preference uses local storage. Both are client behavior, not authorization.
- The theme uses `wp_enqueue_script` dependencies and file modification times for local assets; retain handles and script ordering when splitting ownership. Head persistence across Swup visits means newly introduced page-only scripts must not assume a fresh document.
- No source scan proves actual post status, per-user values, audio attachment existence, active rewrite rules, ACF field keys or plugin activation. These require a separately available local WordPress instance.
