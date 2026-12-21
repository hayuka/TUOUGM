# TUOUGM Core implementation design

## Revision history

| Revision | Changes |
| --- | --- |
| TASK 003 | Initial architecture and migration plan. |
| TASK 003-A | Specified atomic ownership claims and fallback, reordered membership before REST and shortcodes, defined the theme Renderer Adapter and proposed missing-renderer behavior, separated security review from compatibility, and classified open decisions. |
| TASK 004 | Recorded PM review and OWNER approval of the architecture and eight-step sequence, with production version verification and additional acceptance checks required before implementation cutover. |

## 1. Architecture overview

This design follows TASK 001, TASK 002 and the rebuild specification v0.1. The specification was read from `main` on GitHub because it is absent from the current local branch. Its published status is “Draft for owner review”. This document uses the requirements identified by the task as approved and leaves implementation and cutover subject to separate approval.

The current theme owns content registration, music retrieval, access checks, REST routes and editor integrations alongside its templates. Core should own those site-specific responsibilities. The theme retains HTML templates, navigation, CSS, JavaScript, Swup and the persistent player. ACF and Bogo remain external dependencies for their respective data and translation APIs.

The first release should preserve the existing database and public interfaces. No new Artist entity, membership system, audio delivery service or content migration is required for the initial extraction.

```mermaid
flowchart LR
  WP[WordPress] --> Core[TUOUGM Core]
  ACF[ACF fields] --> Core
  Bogo[Bogo] <--> Core
  Core --> Registry[Content registration and routes]
  Core --> Data[Music and membership services]
  Data --> API[REST contracts and shortcodes]
  API --> Theme[Theme templates and player UI]
  Theme --> Swup[Swup navigation]
  Swup --> Theme
```

Core must load without the new theme. The current theme remains operational until an explicitly coordinated ownership transfer. No production action is authorized by this design.

## 2. Proposed directory structure

Proposed files, to be created only in approved implementation steps

```text
plugins/tuougm-core/
  tuougm-core.php
  includes/
    content.php
    music.php
    rest.php
    membership.php
    shortcodes.php
    admin.php
    routing.php
```

The entry point checks WordPress availability and supported PHP and WordPress versions, loads definitions once and exposes a small ownership handshake. No Composer dependency or framework is necessary. The files contain functions grouped by responsibility. Keep plugin internals prefixed or namespaced. Existing public function names are compatibility interfaces where consumers need them.

A future theme integration file can hold the ownership handshake and compatibility guards. No theme file is created or changed by this task.

## 3. Module responsibilities

| Module | Responsibility | Dependencies and ownership |
| --- | --- | --- |
| `content.php` | Register the four CPTs and six taxonomies, preserve arguments and post archive behavior | WordPress init, existing keys and rewrite rules |
| `music.php` | Retrieve and normalize albums, tracks and audio, validate relationships | WordPress posts, ACF, attachments |
| `rest.php` | Register the two existing read routes and build compatible responses | Music, membership, WordPress REST; detail rendering boundary |
| `membership.php` | Read levels and preserve existing profile persistence and policy | WordPress user meta and admin hooks |
| `shortcodes.php` | Register music shortcodes and resolve their data | Music, membership, theme rendering adapter |
| `admin.php` | Editor insertion UI, authenticated AJAX and profile integration | WordPress admin capabilities, nonces, admin-only assets |
| `routing.php` | Story request filtering, Bogo registration and special track routes | Bogo filters, WordPress rewrite and query APIs |
| Theme | Render pages, player controls, navigation, visual shortcode markup and detail HTML | Core data interfaces, Swup lifecycle, theme assets |

The membership module owns policy and save callbacks. Admin wires profile hooks to those callbacks once. Do not register the same callbacks in both modules. The theme continues to own layout shortcodes such as `wrap` and `sub`. Audit usage of `get_tmp`, `url`, `title`, `tmp_dir`, `clear` and `block` before retiring any helper.

## 4. Ownership handshake and lifecycle

### Proposed contract

Core is passive until a cooperating theme claims ownership. The following names are proposed interfaces for review.

- `tuougm_core_contract(): array` returns `major`, `minor`, `domains` and `ready`. Domain entries describe supported contract versions and dependency availability.
- `tuougm_core_claim(array $domains, int $major, int $min_minor = 0): array` returns `ok`, `claimed` and `reasons`. The theme requests the complete set it intends to transfer in one call. Failure returns no claims and leaves legacy ownership intact.
- `tuougm_core_render_track_detail(array $context): string|WP_Error` invokes the registered theme renderer after authorization. See section 8.

Domain identifiers are `content`, `music`, `membership`, `rest`, `shortcodes`, `admin` and `routing`. Content owns all CPT and taxonomy registrations. Music depends on content and ACF. Membership provides level reads and persistence. REST depends on music and membership. Shortcodes depend on music and membership. Admin depends on membership and shortcodes. Routing depends on content and music, with Bogo integration when available. Check the transitive dependency set before accepting a claim. Do not silently add domains that the theme did not agree to transfer.

The proposed contract major changes for incompatible interface or behavior changes. A minor release may add optional capabilities without altering existing contracts. The theme requires an exact major and a minimum minor. Proposed runtime floor is PHP 8.3 and WordPress 7.1.5, matching the locally verified baseline. These are provisional floors. Verify production PHP and WordPress compatibility before finalizing supported versions. Lower versions require evidence before support is claimed.

### Timing and failure handling

1. The plugin entry point checks version requirements and loads definitions. It registers no competing feature hooks.
2. During theme functions loading, before legacy includes or declarations, the integrated theme checks the contract and submits one claim. WordPress has already loaded active plugins. Validate versions, domain dependencies, required APIs and legacy wrapper collisions. Bogo is optional where the current code has a fallback. ACF is required for music data.
3. Validate the complete claim without side effects. On success load the claimed compatibility wrappers once and return the accepted domains. The theme skips every matching legacy include, declaration and hook. On failure it loads its legacy implementation. Reject conflicting or partial claims. An identical repeat from the same theme stylesheet and domain set is idempotent. Store that identity and the accepted contract for the request. Reject a different claimant or a changed set.
4. Bind claimed hooks once at `after_setup_theme` before `init`. Content registers at `init`, REST at `rest_api_init` and admin hooks on their existing admin actions. Preserve the existing hook priorities where behavior depends on them.
5. Theme switching starts a new request with a new claim. An unmodified theme makes no claim and Core remains passive. A future theme must claim its required domains before calling Core interfaces. If Core is unavailable, show an admin notice and omit dependent features safely.
6. Activation checks compatibility and reports unsupported versions. Deactivation does not delete data. On the next request the integrated theme detects Core absence and restores its legacy includes. A future theme displays its dependency notice. Plan a controlled rewrite refresh only when ownership changes and the replacement owner is ready. Never flush on ordinary requests. The existing theme's versioned rewrite flush must be guarded when Core owns routing.

A claim failure must leave the current theme's implementation intact. Missing dependencies may also affect that legacy implementation. Document the limitation and avoid granting access based on missing data. No handshake can make an unmodified theme safe when its required plugins are absent.

```php
// Design pseudocode in the integrated theme, before legacy includes.
$claim = ['ok' => false, 'claimed' => []];
if (function_exists('tuougm_core_contract') && function_exists('tuougm_core_claim')) {
    $claim = tuougm_core_claim($required_domains, 1, 0);
}
if ($claim['ok']) {
    // Core has validated all requested domains and installed their wrappers.
    // Skip corresponding legacy definitions and hook registrations.
} else {
    // Load the existing legacy implementation for the entire requested set.
}
```

The presence of functions only discovers the interface. Contract validation and the explicit claim decide ownership. Guard entire legacy includes and top-level declarations, or move them into guarded includes in the future integration change. Preflight wrapper names for collisions before committing the claim. A check after registration cannot prevent PHP redeclaration or duplicate callbacks.

```mermaid
sequenceDiagram
  participant WP as WordPress
  participant C as Core
  participant T as Theme
  WP->>C: Load entry point and definitions
  WP->>T: Load theme functions
  T->>C: Request versioned domain claim
  alt Valid complete claim
    C-->>T: Accepted domains and wrappers
    T->>T: Skip matching legacy includes
    WP->>C: after_setup_theme, bind claimed hooks
    WP->>C: init and REST initialization
  else No Core or claim rejected
    C-->>T: Unavailable or rejection
    T->>T: Load legacy implementation
    WP->>T: Run legacy hooks
  end
```

### Domain fallback rules

| Domain | Rejection or absence |
| --- | --- |
| content | Keep all legacy registrations. A new theme must show missing content support and avoid calling absent interfaces. |
| music | Keep legacy lookup functions when available. Reject dependent REST and shortcode claims if ACF is unavailable. |
| membership | Keep existing policy and save hooks. Without a usable policy, dependent Core access must not grant privileged access. |
| rest | Keep both legacy routes. Do not register a partial route set. |
| shortcodes | Keep the existing music shortcode callbacks and player markup. |
| admin | Keep legacy editor and profile hooks with their corresponding owners. |
| routing | Keep the legacy Bogo and rewrite filters together. Bogo absence follows existing fallback behavior where supported. |

Claims cover the dependency closure as one transaction. A theme may request independent domains in its single claim, but cannot load legacy definitions for a claimed dependency. A future bridge must keep the dependency graph and legacy wrappers aligned. Rejection leaves the whole request with the legacy owner. A theme with no legacy implementation must degrade gracefully and show an administrator notice.

## 5. Content registration specification

Copy registration arguments from the current functions, including labels, supports, capabilities, menu settings, visibility, archive and rewrite options. Preserve defaults where arguments are omitted. Verify the effective settings with the actual WordPress and plugin versions before transferring ownership.

| Key | Current source | Registration to preserve |
| --- | --- | --- |
| `music_album` | `functions.php:769–828` | Public, REST enabled, archive, rewrite `albums`, title/editor/thumbnail/author |
| `music_track` | Same registration | Public, REST enabled, archive, rewrite `tracks`, title/editor/thumbnail/author |
| `story` | `functions.php:403–462` | Public and publicly queryable, REST enabled, archive, `story` without front, title/editor/thumbnail/excerpt/author/revisions |
| `gallery` | `functions.php:364–402` | Public archive, rewrite without front, title/thumbnail/excerpt, no explicit REST enablement |
| `story_category` | `functions.php:489–534` | Story, hierarchical, public, REST, hierarchical `story` rewrite without front |
| `story_timeline` | `functions.php:607–640` | Story, hierarchical, public, REST, `timeline` without front |
| `story_type` | `functions.php:642–675` | Story, hierarchical, public, REST, `type` without front |
| `related_character` | `functions.php:687–719` | Story, nonhierarchical, public, REST, `character` without front |
| `related_location` | `functions.php:730–762` | Story, nonhierarchical, public, REST, `location` without front |
| `gallery-cat` | `functions.php:364–402` | Gallery, hierarchical, public, UI enabled, no explicit REST setting |

Preserve the standard post archive customization in `functions.php:333–363` after verifying its interaction with other plugins. Retain existing post and term IDs, term relationships, post metadata and menu order. Gallery exists in the database but was absent from the public REST type list in TASK 002. That is consistent with the source flags. Do not enable REST to make it appear in that list.

## 6. Music data and ACF compatibility

`tuougm_get_album_data` and `tuougm_get_track_data` in `inc/music-data.php` are the current public interfaces. Retain these signatures as wrappers around Core lookup functions when ownership transfers. Inventory any other callers before removing the theme definitions.

Album lookup checks post type, publication and password, then resolves `artist_name`, `album_title_en`, `album_type`, `archive_only`, `required_level`, featured image, post date and filtered content. `album_tracks` is an ordered relationship to `music_track`. Preserve stored order, accept WP_Post objects or IDs and skip unavailable tracks as today. A track can be in more than one album. Catalog ordering remains `menu_order ASC, ID DESC`.

Track lookup checks type, publication and password. It resolves the title, English title, type, audio, lyrics and external URL. Preserve title entity decoding and lyric normalization as in the existing formatter. Keep raw stored values intact. Read ACF through `get_field` when available; do not register replacement field groups.

| Field | TASK 002 verified configuration | Compatibility |
| --- | --- | --- |
| `artist_name`, `album_title_en` | Text | Keep artist fallback and English title behavior |
| `album_type` | Required select, value, Album / EP / Single | Do not change choices or keys |
| `archive_only` | True/false | Display classification, separate from authorization |
| `required_level` | Required select, value, 0 / 2 / 3 | Numeric comparison with player level |
| `album_tracks` | Relationship, object return, music_track | Preserve order and stored IDs |
| `album_description_ja`, `album_description_en` | Textarea | Preserve localized theme display |
| `track_title_en`, `track_credit` | Text | Preserve current fields |
| `track_audio` | File, URL return | Stored values are attachment IDs; tolerate ID, URL or array |
| `track_description_ja`, `track_description_en` | WYSIWYG | Preserve localized detail content |

The field keys, group locations, required flags and subfields are recorded in TASK 002. Preserve those exact keys and return settings. The STORY groups include `subttl`, `timeline_year`, `timeline_order`, `related1` through `related5` with link, linktext and blank subfields, and character fields `mainpic`, `full_name`, `type` and `role`. They remain managed by ACF. No gallery or membership field group was found in the inspected definitions.

The formatter reads `track_type` and `track_external_url`, but TASK 002 found no matching field definitions in the six groups. Check raw post meta and actual consumers before deciding whether these are legacy values or future fields. Preserve response keys and existing empty-value behavior. Do not invent field keys or choices.

## 7. Audio management

Use a single resolver in Core. For an attachment ID, resolve through WordPress attachment APIs. For an ACF array, use its URL as the current code does. For a URL string, preserve compatibility. Validate the expected type without converting arbitrary strings to IDs. A missing value must not produce a fabricated URL. Preserve the existing API behavior while documenting any proposed stricter validation separately.

TASK 002 found 63 audio attachments with 63 physical files under uploads and 64 track references to those attachments. The theme has 44 MP3 files in `themes/TUOUGM5pjax/audio/`. These are separate inventories. Some filenames overlap and a literal reference does not establish that a file is actively used. Do not assume that the theme files need copying.

The approved target location for future canonical audio is `uploads/tuougm/audio/`. Before implementing upload routing, verify host permissions, WordPress upload configuration, URL generation and media handling on staging. Scope any future upload filter to an explicit TUOUGM audio operation. Do not redirect unrelated media uploads. Existing attachments can remain where they are during extraction.

A separately approved audio phase should inventory actual references, checksums, sizes, MIME types and duplicate content. Map each track to its existing attachment or an explicitly approved source. If copying is needed, copy to the target, register the attachment and verify playback before updating only the intended reference. Preserve track IDs, album order and original files. Record old and new references and verify rollback. Keep the original files until acceptance and the rollback window are closed. No bulk migration is part of Core extraction.

## 8. REST compatibility contracts

`GET /wp-json/tuougm/v1/player` has no required parameters. WordPress cookie authentication uses the REST nonce supplied by the theme client when logged in. The permission callback permits anonymous requests. The callback computes the current level and filters published, passwordless albums by `required_level <= access_level`. Archive classification does not exclude an otherwise authorized album.

The response is a JSON object with `version: 1`, `access_level` and `albums`. Each album contains `id`, `title`, `artist_name`, `archive_only`, `title_en`, `type`, `artwork`, `release_date`, `description`, `required_level` and `tracks`. Each track contains `id`, `title`, `title_en`, `type`, `src`, `lyrics` and `external_url`. Preserve types and empty values from the current formatter. Titles are decoded once as currently implemented. Preserve `Cache-Control: private, no-store, max-age=0`.

`GET /wp-json/tuougm/v1/track-detail` requires positive integer `track_id` and `album_id` and a `locale` of `ja` or `en_US`. Core checks publication, passwords, the album level and track membership in the album before preparing rendering data. Success returns `track_id`, `album_id`, `title`, `html` and `url`. Missing or inaccessible content returns 404 with `tuougm_track_unavailable`. WordPress parameter validation can return 400 with `rest_invalid_param` before the callback, without the custom cache header. Callback responses carry the same private no-store header.

### Track Detail Renderer Adapter

Core owns lookup, authorization, locale selection, context preparation and REST response construction. The theme owns the shared template, HTML, accessibility, styling and page and modal presentation. JavaScript owns requests, modal lifecycle, insertion, navigation and playback interactions.

Proposed registration uses a theme callback on a Core filter, for example `tuougm_core_track_detail_renderer`. The filter returns a callable or null. The theme registers it before requests reach the endpoint. The filter receives null and returns a callable accepting the context array. The theme callable captures output from the existing template part and returns the HTML string. A missing callable, WP_Error or invalid return is handled as renderer unavailable without exposing internal errors. The callback receives an authorized context array and returns a UTF-8 HTML string or a WP_Error. Core validates the result type and constructs the JSON response. It never invokes the renderer for a denied request.

The context follows `inc/music-track-detail.php` and `template-parts/music/track-detail.php`. It includes `track` and `album` arrays, `title`, `album_title`, `description`, `is_english`, and optional `title_id` and `about_id`. Track and album IDs are strings in the existing data objects. Album artwork may be false. The requested locale determines the localized fields and URL. The page uses the default heading IDs and the modal passes `music-modal-track-title` and `music-modal-track-about-title`. The same template part renders both.

The theme escapes text and attributes with WordPress escaping functions, URLs with `esc_url` and description markup with `wp_kses_post` after paragraph formatting. Core supplies data and must not pre-escape it as HTML. Keep the existing trusted theme rendering boundary. Do not pass arbitrary request HTML into the renderer.

Existing compatibility requirements are grounded in the following files.

| Source | Required behavior |
| --- | --- |
| `single-music_track.php` | Calls the detail lookup, loads the shared template part, wraps it in the page layout and provides the back link. Unavailable content returns a 404. |
| `template-parts/music/track-detail.php` | Renders `.music_track_top`, `.music_track_heading` and `.music_track_about` with labelled sections. The play button uses `.tuougm-track-trigger` and `data-player-track`. The album link targets the MUSIC page with `#album-<id>`. |
| `js/music-track-modal.js` | Intercepts `.music_page .music_track_title[data-detail-track]` inside `.music_track_list` and `[data-detail-album]`. Uses track and album IDs and the document language in the request. |
| Same JavaScript | Requires `#music-modal-track-title` in returned HTML and rejects script, iframe, object, embed, link and style elements. It sets heading focus and dialog labelling. |
| Same JavaScript | Owns the `.music_track_modal_shell`, status region, `[data-track-prev]` and `[data-track-next]` controls, and `.music_track_modal_page` link. Modaal handles closing and focus behavior. These controls are outside the returned detail fragment. |

The modal uses the `html` field and its own previous/next requests. The standalone page uses the same template directly. Preserve the current localized labels, play trigger and album link behavior, including the current English link query argument. A failed request leaves the modal's retry and page link available.

The OWNER approved an explicit 503 WP_Error response with no-store headers when the renderer is unavailable, after authorization. The existing modal handles a non-success response. Verify this behavior in STEP 05. The standalone theme page continues to use its own template. Do not introduce a new endpoint or change successful response keys.

## 9. Membership compatibility and security boundary

### Initial extraction

| Value | Current behavior | Proposed owner |
| --- | --- | --- |
| `sin_level` | MEMBERS reads user meta for signed-in users. Anonymous access can use the cookie. Empty user meta can be initialized from the cookie or 1. The code entry form can update the level. | Core policy and persistence adapters, theme form and display |
| `membership_level` | Player uses logged-in user meta, with anonymous and missing values treated as 0. Album access compares the numeric value with `required_level`. | Core access policy and profile persistence |
| Profile UI | Admin column displays 1 MEMBER, 2 SUPPORTER, 3 PREMIUM. The selector labels 2 ARCHIVIST and 3 KEEPER. Save hooks check `manage_options` and write both keys. | Admin UI integrates the existing policy and persistence callbacks |

Preserve numeric semantics, guest and account behavior, existing labels and profile persistence. Registration currently initializes sin_level from the cookie or 1. Keep the form in the theme and transfer its existing persistence behavior only with the membership domain. Do not add a public write API. Do not normalize stored values.

STEP 04 owns the policy functions and persistence callbacks. STEP 06 connects the editor and profile UI to those functions. REST and shortcode ownership cannot transfer before STEP 04 is accepted. Existing theme forms remain responsible for presentation.

### Separate security review

A client can set `sin_level` cookies, and the current code can persist the value to user metadata. Native WordPress REST routes and direct audio URLs may expose content outside the custom player filter. Membership writes and their capability and request validation need review.

The future review should inventory protected content, establish server-side authority, assess guest access and cookie-to-meta writes, and test forged cookies and account boundaries. Review native REST visibility and direct file access independently. Signed delivery and stricter authorization remain outside this extraction.

Core must preserve the existing entry points and access checks without adding public write routes, exposing additional fields or widening native REST visibility. Review any new callable entry point for authorization and CSRF protection. Security remediation needs separate OWNER approval. The extraction must not silently change access rules.

## 10. Shortcodes and administration

Core registers `[tuougm_track id="123" label="..."]` and `[tuougm_album id="123"]`. Preserve the optional track label, ID handling, published track check, album lookup and album level check. Existing track shortcode checks publication and produces a trigger; playback authorization is enforced by the catalog. Do not assume the shortcode itself protects media.

Separate lookup and authorization from rendering. The theme supplies the current button markup through a rendering adapter, including `tuougm-track-trigger`, `data-player-track` and `data-player-album`. A neutral escaped fallback in Core supports shortcode operation without this theme. Preserve accessibility labels and existing player selectors. Test stored shortcodes and rendered output before replacing the current callbacks.

The editor insertion control in `inc/tuougm-track-inserter.php` uses admin assets, `media_buttons` and authenticated AJAX action `tuougm_track_inserter_list`. Preserve the `edit_posts` capability check and `tuougm_track_inserter` nonce validation. Verify each returned post is eligible for the requesting editor. Do not register a public AJAX action. Retain the insertion syntax and the editor's current workflow.

The separate `inc/tuougm-shortcode-inserter.php` provides layout shortcode controls. Keep theme-specific layout rendering in the theme. Decide whether the editor controls should remain with that renderer or move with the editor tooling after usage review. General shortcode helpers and the template inclusion helper require a content usage inventory before any retirement.

## 11. Bogo and routing

Bogo remains responsible for standard translations, locale assignments and standard switcher behavior. Core adds `story` to `bogo_localizable_post_types` and preserves the existing STORY request filter. It must retain recognized language query vars, the current post-before-term resolution and the shared story_category terms. The current `get_page_by_path` lookup is not language scoped. Test duplicate slugs and category collisions.

MUSIC TRACK uses one post with localized ACF fields. Preserve `/tracks/<slug>/` and `/en/tracks/<slug>/`. The Core route filter prepends the English rule before broader rules and retains the Bogo language query. The URL helper `tuougm_get_track_language_url` remains a compatibility interface. Use Bogo URL helpers where available and the current fallback when unavailable. The theme owns JP and EN labels and shared navigation links. The switcher adjustment for track URLs can live in a theme adapter using the Core URL helper.

Stored rewrite rules and their order are part of the acceptance evidence. Compare direct loads, refresh, switcher links and Swup navigation for both languages. Retain Bogo's existing translation metadata. TASK 002 found five matching STORY groups, one missing locale and nonnumeric original-post values. The runtime report notes the observed values; investigate the discrepancy without rewriting them. A matching group is not proof that every switcher link is correct.

## 12. Theme compatibility and ownership transfer

Section 4 defines the ownership handshake. Transfer each domain only after its dependencies are accepted. Test the entire claimed set before enabling the integrated theme. The existing theme continues to work without Core and beside a passive Core installation.

| Environment | Expected owner |
| --- | --- |
| Core inactive and existing theme | Legacy |
| Core active and unmodified existing theme | Legacy, Core passive |
| Core active and integrated existing theme | Core for the validated claim, legacy for unclaimed domains |
| Incompatible Core contract | Legacy for the rejected claim |
| Missing required dependency | Reject the claim and retain legacy where viable, or report unavailable functionality without granting access |
| Core active and future theme | Core for supported claimed domains |
| Core inactive and future theme | Theme renders available content, omits dependent features and displays an admin notice |

The future bridge must guard both legacy hook registration and global function declarations. Map callers before replacing definitions with wrappers. Do not use `post_type_exists` or hook order to arbitrate ownership. A failed claim must leave the entire requested set with its previous owner.

The player DOM stays outside `#swup-header`, `#swup` and `#swup-footer`. Theme code retains `page:view` initialization, head metadata updates, navigation and playback state. Core must not enqueue a second player or register Swup handlers. Test back/forward, direct refresh, modal controls and playback across navigation. The head plugin retains scripts and styles, so page-specific scripts need an explicit lifecycle.

## 13. Implementation breakdown

Each step is a separate review and rollback boundary. File paths refer to the proposed Core directory unless marked as theme integration. No step is authorized by this design update.

### STEP 01 — Plugin Foundation

- **Objective** — Establish passive bootstrap, contract discovery and atomic domain claims.
- **Files** — `plugins/tuougm-core/tuougm-core.php` and the small compatibility loader described in section 4. A future theme bridge is needed in `themes/TUOUGM5pjax/functions.php`.
- **Dependencies** — PHP and WordPress version checks, WordPress plugin and theme loading.
- **Expected behavior** — No competing hooks without an accepted claim.
- **Acceptance** — All environments in section 12 behave as specified. Rejected claims leave no compatibility wrappers or feature hooks installed. Verify production PHP and WordPress compatibility before finalizing minimum supported versions.
- **Tests** — Incompatible major and minor, missing dependencies, conflicting claims, repeated identical claims, theme switch, inactive plugin and duplicate declarations.
- **Rollback** — Restore the legacy include path or disable the passive plugin. No data changes.
- **Approval** — OWNER approves the handshake, version floors and bridge strategy.

### STEP 02 — CPT and Taxonomy Registration

- **Objective** — Transfer registration as one content domain.
- **Files** — `includes/content.php` and guarded theme registration blocks.
- **Dependencies** — STEP 01, existing registration arguments and stored rewrite rules.
- **Expected behavior** — Existing content, archives, admin screens and REST visibility remain available.
- **Acceptance** — Compare effective registration arguments, capabilities, supports, taxonomy associations and sample URLs.
- **Tests** — All four CPTs, six taxonomies, standard post archive customization and public REST exposure.
- **Rollback** — Restore legacy registration. Any rewrite refresh requires an approved plan.
- **Approval** — OWNER accepts registration parity and any rewrite operation.

### STEP 03 — Music Data Layer

- **Objective** — Transfer read-only album, track and audio resolution.
- **Files** — `includes/music.php` and guarded `inc/music-data.php` in the theme.
- **Dependencies** — STEP 02, ACF, attachment APIs and stored relationship order.
- **Expected behavior** — Existing public lookup signatures and normalized objects remain compatible.
- **Acceptance** — Compare representative data, empty values and title decoding with the baseline.
- **Tests** — ID, URL and array audio values, missing files, password and draft exclusion, shared tracks and archive-only albums.
- **Rollback** — Restore the original data include and wrappers. Preserve all records and files.
- **Approval** — OWNER accepts data parity. Audio relocation needs separate approval.

### STEP 04 — Membership Policy and Integration

- **Objective** — Transfer level reads, existing policy and persistence callbacks before consumers move.
- **Files** — `includes/membership.php` and guarded theme policy and save callbacks. Theme forms retain presentation and call the accepted persistence interface.
- **Dependencies** — WordPress authentication and user meta, existing MEMBERS and registration flows.
- **Expected behavior** — Preserve `sin_level` and `membership_level` semantics, guest behavior and current profile saves.
- **Acceptance** — Compare access decisions for guests, missing metadata and levels 1, 2 and 3. Verify the existing administration UI can invoke Core membership persistence before STEP 06. No normalization or new public write entry point.
- **Tests** — Existing cookie fallback, code entry and authorized profile saves in an isolated test environment. Verify permissions and document existing security risks separately.
- **Rollback** — Restore legacy policy and persistence hooks. Preserve stored values and avoid writes to existing accounts during comparison.
- **Approval** — OWNER accepts compatibility behavior. Security remediation remains a separate decision.

### STEP 05 — REST API Compatibility

- **Objective** — Transfer both read routes and authorized rendering context preparation.
- **Files** — `includes/rest.php`, guarded theme route callbacks and theme Renderer Adapter registration. Keep the existing shared template.
- **Dependencies** — Accepted STEP 03 and STEP 04, theme renderer and WordPress REST authentication.
- **Expected behavior** — Both endpoints retain their successful schemas, access rules and cache behavior.
- **Acceptance** — Authorization precedes rendering. Compare fields, status codes, HTML selectors and locale behavior with the baseline.
- **Tests** — Valid, invalid, missing, mismatched and restricted records, nonce handling, and modal operation. Verify authorized missing-renderer HTTP 503, no-store headers and existing modal error handling.
- **Rollback** — Restore legacy routes and shared renderer. Never register both route owners.
- **Approval** — OWNER approves the missing-renderer response and contract parity.

### STEP 06 — Shortcodes and Administration

- **Objective** — Transfer music shortcode registration and editor integration.
- **Files** — `includes/shortcodes.php` and `includes/admin.php`. Guard the track inserter include and review the layout editor integration.
- **Dependencies** — Accepted STEP 03 and STEP 04, theme button renderer and WordPress editor APIs.
- **Expected behavior** — Existing shortcode syntax and player selectors remain. Admin connects profile UI to the policy callbacks from STEP 04.
- **Acceptance** — One shortcode and AJAX owner, preserved capabilities and nonce checks, compatible markup.
- **Tests** — Valid and restricted IDs, optional label, editor and non-editor requests, expired nonce, insertion and playback.
- **Rollback** — Restore legacy includes and editor hooks. Stored content stays unchanged.
- **Approval** — OWNER accepts the rendering and admin boundaries. Non-music helpers remain subject to usage review.

### STEP 07 — Bogo and Routing Integration

- **Objective** — Transfer site-specific route behavior while Bogo retains standard translation management.
- **Files** — `includes/routing.php` and guarded theme routing hooks. Navigation links and labels remain in the theme.
- **Dependencies** — STEP 02, STEP 03, Bogo when available and existing stored rules.
- **Expected behavior** — STORY translations and single-post bilingual track URLs remain compatible.
- **Acceptance** — Match direct loads, refresh, switcher links and Swup navigation in both languages.
- **Tests** — Story archive, category, article, missing translation, slug collisions, special track routes and Bogo unavailable.
- **Rollback** — Restore legacy filters. Refresh stored rules only through an approved controlled operation.
- **Approval** — OWNER accepts route parity and any necessary rewrite refresh. No translation metadata changes.

### STEP 08 — Integration and Regression Testing

- **Objective** — Verify the claimed domains together and demonstrate rollback.
- **Files** — Only separately approved Core and theme integration files.
- **Dependencies** — Accepted previous steps, restorable local backup and authorized test accounts.
- **Expected behavior** — Legacy and integrated modes work, with a clear path for the future theme.
- **Acceptance** — Contract comparisons pass, no duplicate hooks or fatal errors, rollback restores prior behavior.
- **Tests** — PC and SP, JP and EN, direct loads, Swup history, player continuity, modal, admin, membership, native REST exposure and media responses. Verify Core extraction does not expand existing security exposure.
- **Rollback** — Disable claims and restore legacy ownership. Verify routes and preserve existing data.
- **Approval** — PM review and OWNER acceptance of local evidence. Production cutover needs separate approval.

## 14. Risk register

| Risk | Severity | Mitigation |
| --- | --- | --- |
| Duplicate hooks and function declarations | High | Atomic claims, guarded includes and declarations, preflight collision checks |
| CPT and taxonomy conflicts | High | Transfer registrations together and compare effective arguments |
| ACF return formats | High | Preserve field keys and test object, ID and URL handling |
| Bogo metadata | High | Preserve values and investigate nonnumeric original-post data |
| Special track URL | High | Preserve rule precedence and same-post language behavior |
| Membership cookie trust and writes | High | Preserve current behavior during extraction, record separate security review |
| REST compatibility | High | Compare payloads, authorization, errors and cache headers |
| Direct audio and native REST access | High | Record exposure and avoid widening access; stricter delivery needs separate approval |
| Swup lifecycle | Medium | Preserve persistent DOM, head behavior and browser history |
| Legacy shortcodes | Medium | Inventory stored usage and retain syntax and player selectors |
| Audio migration | High | Preserve files and references until a separately approved mapping is verified |
| Missing renderer | Medium | Return the approved 503 with no-store after authorization and verify modal error handling |
| Missing dependencies | Medium | Reject incomplete claims and avoid granting access when data is unavailable |

## 15. Acceptance criteria

- Claims are versioned, atomic and dependency checked. Rejected claims leave legacy ownership intact.
- Content registration, ACF fields, audio references, URLs and public visibility remain compatible.
- Membership policy and persistence are accepted before REST and shortcode transfers.
- Both REST success contracts remain unchanged. The theme owns shared detail HTML and authorization precedes rendering.
- The theme retains navigation, player DOM, accessibility, templates and Swup behavior.
- Legacy mode and rollback work without rewriting posts, users, translation metadata or media.
- No security remediation or audio migration occurs during extraction. Record unverified cases before acceptance.

## 16. Decision register

### Approved architectural decisions

- Core owns site-specific registration, music data, membership policy, API and music shortcode tools.
- The theme owns shared Track detail rendering through the Renderer Adapter, page presentation and Swup.
- Existing ACF, audio references, Bogo metadata, public URLs and membership semantics are preserved during extraction.

- The versioned atomic Ownership Handshake validates domain dependencies and retains legacy ownership on rejection.
- The theme-owned Track Detail Renderer Adapter returns an authorized HTTP 503 with no-store when unavailable.
- Section 13 defines the approved eight-step dependency sequence and rollback gates. Membership compatibility extraction and security remediation remain separate.

### Pending technical verification

- Section 4 records provisional PHP and WordPress floors. Verify production compatibility before finalizing them.

### Unresolved decisions

- Verify the Bogo original-post values and missing locale without modifying them.
- Confirm whether track_type and track_external_url have stored values and active consumers.
- Resolve the differing profile labels and inventory non-music editor helper usage.

### Deferred improvements

- Review cookie trust, cookie-to-meta persistence, native REST exposure, direct audio access and membership writes separately.
- Plan any audio copy and attachment mapping only after hosting validation.

### Approval gates

- PM review and OWNER approval are recorded for the architectural decisions above.
- Verify production PHP and WordPress compatibility before finalizing minimum versions.
- Approve each implementation step and any rewrite refresh independently. Production cutover requires separate approval.
