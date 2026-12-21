# TUOUGM Core migration matrix

Baseline: `010c900dd40b47b54a95e12069836cc7cd813dfd`. Paths are relative to `themes/TUOUGM5pjax/`. These are proposed ownership boundaries, not implemented changes. CORE means site-specific behavior should eventually be independent of the theme. THEME means presentation stays in the theme. THIRD-PARTY means retain the existing external owner. REVIEW requires a decision or runtime evidence. LEGACY means apparently inactive in the current loader; do not remove.

| Existing location | Responsibility | Destination | Dependencies / compatibility | Migration risk and reason |
| --- | --- | --- | --- | --- |
| functions.php:333–363 | Post archive settings | CORE | Preserve post rewrite and query behavior | Existing archive URLs may change if registered twice. |
| functions.php:364–402 | Gallery CPT/category | CORE | Same slugs, public flags and capabilities | Rewrite conflicts or missing admin screens. |
| functions.php:403–462 | Story CPT | CORE | Same `story` key and archive | Content disappears from queries if registration is lost. |
| functions.php:489–534 | Story categories | CORE | Same taxonomy and shared terms | Namespace overlaps story posts. |
| functions.php:607–675 | Story timeline/type | CORE | Same taxonomy keys and rewrite slugs | Existing term URLs and ordering depend on this. |
| functions.php:687–762 | Character/location relationships | CORE | Same taxonomy keys and object types | Route and relationship regressions. |
| functions.php:541–593 | Story request resolution | CORE | Bogo query vars and existing post/category paths | Preserve precedence; test collisions and languages. |
| functions.php:65–98 | Bogo localized post types and switcher adaptation | CORE for routing hooks; THEME for markup | Bogo filters and story/track URLs | Avoid duplicate filters and preserve untranslated state. |
| functions.php:108–147 | Track language URLs and rewrite | CORE | `tuougm_get_track_language_url`, track slug, locale, rewrite version | Flush only on controlled lifecycle changes, not every request. |
| functions.php:769–828 | Album/track CPTs | CORE | `music_album`, `music_track`, REST and archive flags | Existing IDs, permalinks and public exposure must remain compatible. |
| inc/music-data.php:13–125 | Album and track data normalization | CORE | ACF, attachments, post fields and relationship order | Maintain JSON keys, title decoding, audio resolution and visibility. |
| functions.php:1060–1098 | Catalog query and access level | CORE | User meta, WP_Query, ACF | Preserve ordering and logged-out level; audit public exposure separately. |
| functions.php:1100–1122 | Player REST route | CORE | WordPress REST authentication and catalog | Preserve endpoint, response and private/no-store headers. |
| inc/music-track-detail.php:3–72 | Track/album authorization and detail endpoint | CORE for lookup/API; THEME for rendered part | ACF, language URL, template part | API currently returns HTML; retain contract until consumers migrate. |
| template-parts/music/track-detail.php; single-music_track.php | Detail markup and page | THEME | Core result, theme styles, modal IDs | Presentation should not move into the plugin. |
| functions.php:207–269 | Shortcodes | THEME for markup; REVIEW for include helper | Existing stored shortcode names and attributes | Content may contain shortcodes; retain compatibility, review template include safety. |
| inc/tuougm-track-inserter.php:595–641 | Track/album shortcodes | CORE for selection/access; THEME for button markup | Catalog, player data attributes and existing shortcode syntax | Avoid breaking stored content or playback hooks. |
| inc/tuougm-track-inserter.php | Editor insertion/AJAX | CORE | edit_posts, nonce and admin JS | Preserve capability checks and avoid duplicate admin hooks. |
| inc/tuougm-shortcode-inserter.php | Editor shortcode controls | CORE for site-specific integration | WordPress editor APIs | Confirm editor usage and permissions. |
| functions.php:923–1043 | User level labels and profile persistence | CORE | User meta, admin hooks and capabilities | Selector labels differ from frontend; confirm intended naming. |
| page-members.php; page-request-access.php | Gate and registration | CORE for policy/data; THEME for UI | `sin_level`, `membership_level`, cookies, WP auth | Cookie is client controlled; do not carry insecure trust into new authorization. Review separately. |
| memberbody*.php | Member content | THEME for presentation; REVIEW for older variants | Gate state and asset paths | Confirm actual includes and access before moving anything. |
| header.php; footer.php | Document metadata, navigation, persistent player DOM | THEME | WordPress head/footer, Bogo, player selectors | Preserve containers and DOM identity during PJAX. |
| header.php:83–164 | SEO output | REVIEW / THEME | Existing AI SEO Assistant, title filters, excerpts, `tuougm_seo_title` | Prevent duplicate metadata; confirm plugin output before assigning ownership. |
| functions.php:1128–1164 | Asset registration | THEME | WordPress enqueue graph, bundled libraries | Preserve handles, dependency order and script availability after PJAX. |
| js/pjax.js; js/common.js; js/accordion.js | Swup and UI lifecycle | THEME | Swup, jQuery, page:view hooks | Preserve idempotent initialization and player continuity. |
| js/audio(5)-track-trigger.js | Audio playback, controls, session and wake lock | THEME / REVIEW | Persistent audio DOM, REST schema, Media Session | Frontend presentation stays; decide separately whether any reusable client module belongs in Core. |
| js/music-track-modal.js; js/home-singles-carousel.js; js/lyric.js | Music UI | THEME | REST detail, player hooks, scroll snap | Preserve selectors and event handling. |
| front-page.php; page-music.php; story*.php; archive-story.php; taxonomy-*.php | Page layouts and templates | THEME | WP query and content APIs | Keep visual output and template hierarchy. |
| page-press.php; template-parts/press-*.php | PRESS content and links | THEME | CF7, shortcode, PDF files and page resolution | Preserve paths and escaping. |
| ACF plugin | Field registration and storage API | THIRD-PARTY | Existing field groups and return formats | Database definitions unverified; do not recreate fields speculatively. |
| Bogo | Translation storage and locale API | THIRD-PARTY | Site-specific filters remain in CORE | Verify translation pairs and route precedence. |
| CF7, Autoptimize, Site Kit, WP Mail SMTP | Forms, optimization, analytics, mail | THIRD-PARTY | Installed versions/settings | Preserve settings and avoid duplicate integrations; activation unverified. |
| plugins/ai-seo-assistant/ | Site-specific SEO plugin | REVIEW | Existing plugin ownership and output | Not part of this extraction; inspect active integration before any changes. |
| functions_old.php; inc/tuougm-music-migration.php | Old functions / migration utility | LEGACY | Not loaded by current functions.php | Historical migration could write data; retain untouched pending confirmation. |
| js/audio.js; js/audio_old.js; js/audio(5)-track-trigger_old*.js; js/tuougm-track-trigger.js | Earlier player implementations | LEGACY | Not in current enqueue block | Search stored content and external references before removal. |

## Extraction safeguards

1. Inventory live field groups, rewrite rules, active plugins, user-level semantics and representative content before implementing.
2. Introduce a single owner for each hook and registration; preserve identifiers, meta keys, REST and shortcode contracts. Avoid simultaneously activating duplicate theme/plugin registrations.
3. Keep presentation templates and persistent player DOM in the theme. Test direct loads and Swup navigation against the same representative records.
4. Plan activation/deactivation and a controlled rewrite flush in a later approved phase. Back up and verify rollback before any data or routing change.
5. Compare anonymous and authorized API responses, native REST and direct media access. Treat authorization fixes as separately reviewed changes.
