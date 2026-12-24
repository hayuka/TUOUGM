# Core–theme interface inventory

## Boundary

Core 0.7.0 owns site application behavior only after the theme accepts the complete versioned claim. The theme owns page markup, visual components, CSS, JavaScript, Swup, the persistent player and localized presentation. A theme that does not claim the domains leaves Core passive. A rejected claim or inactive Core restores the integrated theme's legacy path.

## Domain interfaces

| Domain | Core responsibility | Theme-facing interface and dependency | Classification |
| --- | --- | --- | --- |
| content | Register music, STORY and gallery post types and taxonomies; preserve post archive arguments | `create_post_type`, `tuougm_register_* ` compatibility callbacks; existing query keys and rewrites | Intentional compatibility interface |
| music | Resolve albums, tracks, ordered relationships and audio through ACF/WordPress | `tuougm_get_album_data`, `tuougm_get_track_data`, `tuougm_player_catalog`; existing ACF field names and attachment APIs | Intentional compatibility interface |
| membership | Read and persist independent levels, evaluate access and initialize registration | `tuougm_get_level`, `tuougm_get_membership_level`, `tuougm_player_access_level`, `tuougm_process_access_code`, `tuougm_initialize_registration_level` | Intentional compatibility interface |
| rest | Register the existing player and detail routes, authorize, construct responses and handle failures | `tuougm_core_track_detail_renderer` supplies a callable after authorization; the theme supplies shared HTML | Required presentation adapter |
| shortcodes | Register and resolve track/album shortcodes and enforce existing album policy | `tuougm_core_music_shortcode_renderer` supplies button markup; Core retains the neutral fallback | Required presentation adapter |
| admin | Editor insertion, authenticated AJAX, profile fields and persistence hook wiring | Existing WordPress editor and profile hooks, nonce and capability checks | Intentional compatibility interface |
| routing | STORY request handling, Bogo localization registration and TRACK language/rewrite helpers | `tuougm_get_track_language_url`, Bogo hooks; theme retains language switcher markup and labels | Intentional compatibility interface |

## Integration requirements for a future theme

1. Load after active plugins and request the full set of `content`, `music`, `membership`, `rest`, `shortcodes`, `admin` and `routing` domains through `tuougm_core_claim`, using contract major 1 and minimum minor 0. Compare the canonical sorted result. Discovering a function alone does not establish ownership.
2. Register presentation adapters only after acceptance. The Track Detail renderer receives the authorized context, uses the shared template, preserves DOM and escaping, and cleans only its own output buffers. An absent or failing renderer yields a non-disclosing private/no-store 503 after authorization. The music shortcode renderer preserves the existing trigger selectors and accessible labels.
3. Retain the player shell, scripts, REST nonce handling, modal markup and error/retry behavior, localized switcher, page templates and Swup lifecycle. Continue using the existing global data and routing wrappers until consumers are deliberately migrated.
4. Keep ACF field definitions and Bogo translation metadata under their existing owners. ACF is required by the music dependency closure. Bogo is optional with the existing fallback behavior.
5. Do not flush rewrites during ordinary requests. Any future ownership cutover requiring a controlled refresh needs separate approval and validation.

## Remaining dependencies

| Location | Classification | Requirement |
| --- | --- | --- |
| Theme `functions.php` renderer filters and `template-parts/music/track-detail.php` | Required presentation adapter | Preserve successful HTML, accessible IDs and output-buffer cleanup |
| Theme music shortcode button renderer, player shell and JavaScript | Required presentation adapter | Preserve selectors, playback state, modal and Swup continuity |
| `page-members.php`, `page-request-access.php` | Required presentation adapter | Preserve forms, existing code map, request-specific validation, redirects and policy call order |
| Theme language switcher and layout shortcodes | Required presentation adapter | Preserve labels, `wrap`, `sub` and other layout-only helpers |
| Global `tuougm_*` wrappers used by templates and other consumers | Intentional compatibility interface | Keep signatures and return values until all callers are migrated |
| `inc/*-legacy.php`, legacy music and editor includes, guarded theme hooks | Legacy fallback | Keep complete fallback on rejection or deactivation |
| Theme registration of request-specific account creation and access-code form processing | Unresolved architectural dependency | Core owns policy and persistence interfaces, while the existing template owns form orchestration. A future theme must preserve that orchestration; no new account API is approved |
| Native REST visibility, direct media URLs and client-controlled membership cookie | Unresolved architectural dependency | Existing security limitations require a separately approved review; no access expansion or remediation in this step |

The future theme should integrate against the approved contract and the existing presentation interfaces. No speculative theme abstraction or compatibility removal was introduced.
