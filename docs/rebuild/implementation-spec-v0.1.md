# TUOUGM Official Site Rebuild — Implementation Specification

- Status: Draft for owner review
- Version: 0.1
- Repository: `hayuka/TUOUGM`
- Scope: New WordPress theme + TUOUGM Core plugin
- Implementation status: Not started
- Source of truth: Approved PC/SP TOP design and decisions recorded in the rebuild planning conversation

## 1. Purpose

Rebuild the TUOUGM official site using a new WordPress theme while preserving existing content, URLs, player behavior, membership-related behavior, and the site's established editorial workflows.

The rebuild must not blindly copy the current theme. Existing code and assets are to be inventoried; only required behavior and assets are carried forward. Unneeded legacy code is left behind rather than deleted from the old theme during the rebuild.

The architecture separates presentation from site-specific content and business logic:

- **Theme:** presentation, templates, styles, navigation, page transitions, and player UI.
- **TUOUGM Core plugin:** content types, taxonomies, music data access, audio registration/storage integration, player API, membership metadata integration, and required content-management tools.
- **Third-party plugins:** retain their own responsibilities (including ACF and Bogo).

## 2. Guiding principles

1. Preserve existing content and established behavior unless a change is explicitly approved.
2. Keep the new theme independent of site-specific data registration and business logic.
3. Keep TUOUGM Core small. Provide sensible extension points, but do not implement speculative features.
4. Avoid unnecessary abstraction, nested directory structures, and one-off code.
5. Preserve current public URLs and permalink behavior where possible. Any necessary route changes require an explicit migration/redirect plan.
6. No destructive cleanup of the existing theme as part of the inventory or rebuild.
7. Do not begin production migration or modify the current production theme until the implementation and rollback plan is approved.

## 3. Approved visual direction

### 3.1 Global design rules

- Main background: `#111111`.
- Base text font: Noto Sans.
- Heading font may change by album / release era; do not add a user-facing theme switcher.
- Keep the design visually expressive rather than making it resemble a generic software product.
- Use percentage-based spacing decisions where specified in the approved comps.
- Keep CSS architecture straightforward; do not introduce deep SCSS folder nesting.

### 3.2 TOP page

- PC and SP TOP designs are approved. The approved comps are the visual reference for implementation.
- KV is full-screen. Artwork crop and composition are decided per album / era.
- Remove the site logo from the new TOP/header treatment as agreed in the design.
- HISTORY uses the approved two-column arrangement.
- Preserve the member typography artwork / image treatment.
- Preserve VIDEO playback cards.
- Preserve the current SINGLES presentation on SP, including the horizontal carousel treatment, partial neighboring covers, and centered playback control.
- Preserve the approved red current-state / link treatment where applicable. NEWS and footer text links do not use red emphasis; the MEMBERS buttons are the explicit red-button exception.
- Keep the content order and approved component placement from the final PC/SP comps; do not invent new sections or reorder content.

### 3.3 Responsive header and navigation

- PC header follows the approved TOP design and scroll behavior.
- On SP, the whole header does not remain fixed; the hamburger control alone remains sticky/available.
- The hamburger opens the full-screen navigation treatment.
- Keep the existing navigation destinations and language switch behavior.

### 3.4 Player UI

- Preserve the existing persistent/fixed player experience and its core playback behavior.
- The player remains outside the Swup-replaced page containers so playback can continue across asynchronous navigation.
- The approved SP player usability refinements must be carried through: controls and progress interaction must remain practical near the bottom of the viewport.
- Do not rewrite playback logic merely to refresh the appearance. Audit and isolate it before changing it.

### 3.5 Lower-level pages

- MUSIC and ARCHIVES are the only lower-level page groups that receive the new TOP visual tone.
- Preserve their existing information architecture and functions; apply the new visual system through coding rather than creating additional design comps.
- Other lower-level pages retain their current design and content structure, except for shared components that are explicitly replaced or updated (header, footer, player, navigation).
- Do not force STORY, MEMBERS, or other distinctive pages into the TOP aesthetic.

## 4. New theme architecture

### 4.1 Responsibility

The theme owns:

- WordPress page templates and template parts.
- Header, footer, navigation, and shared visual components.
- Player interface and front-end interaction.
- Swup integration and page-transition lifecycle handling.
- Localized shared-link generation for theme navigation.
- SCSS, compiled CSS, and front-end JavaScript.
- Page-specific visual presentation.

The theme must not own:

- CPT or taxonomy registration.
- Music catalog business logic.
- Audio file ownership or canonical audio metadata.
- Player catalog REST endpoint implementation.
- Membership-level data definitions or save logic.
- Core content-management shortcodes / editor tools.

### 4.2 Proposed structure

This is a starting structure, not a requirement to create empty files. Add only files that have a real implementation responsibility.

```text
tuougm-theme/
├── style.css
├── functions.php
├── front-page.php
├── header.php
├── footer.php
├── page.php
├── archive.php
├── single.php
├── single-story.php
├── archive-story.php
├── taxonomy-story_category.php
├── taxonomy-story_timeline.php
├── taxonomy-story_type.php
├── taxonomy-related_character.php
├── taxonomy-related_location.php
├── page-music.php
├── page-members.php
├── 404.php
├── template-parts/
│   ├── header/
│   ├── footer/
│   ├── player/
│   ├── music/
│   └── archives/
└── assets/
    ├── scss/
    ├── css/
    ├── js/
    └── images/
```

Template names and assignments must be reconciled with the actual WordPress page slugs and existing template usage before implementation. Do not create templates solely because they appear in this example.

### 4.3 SCSS rules

- Adopt SCSS.
- Keep `assets/scss/` flat; do not create deep folder hierarchies.
- Use Dart Sass module syntax (`@use`, and `@forward` only when justified); do not use deprecated `@import`.
- Use a single entry point such as `style.scss`.
- Split files by meaningful responsibility, for example: variables, base, layout, header, footer, player, components, pages, responsive.
- Keep reusable styles generic. Add page-specific styles only where necessary.
- Album / era visual changes should be driven by a small set of design tokens / CSS custom properties rather than duplicated page styles.
- Compiled CSS is what the browser loads. The build command, compiler version, and whether generated CSS is committed must be documented before implementation.

## 5. TUOUGM Core plugin

### 5.1 Responsibility

TUOUGM Core is a site-specific plugin. It must continue to work independently of the active theme and must not contain page layout or visual styling.

### 5.2 In-scope features

**Content registration**
- Music Album CPT: `music_album`.
- Music Track CPT: `music_track`.
- Story CPT: `story`.
- Gallery CPT: `gallery`.
- Story taxonomies:
  - `story_category`
  - `story_timeline`
  - `story_type`
  - `related_character`
  - `related_location`
- Gallery taxonomy: `gallery-cat`.

Preserve current public visibility, REST exposure, rewrite/permalink settings, supports, and taxonomy relationships unless a specific change is approved after route and content inventory.

**Music data**
- Move reusable Album / Track data retrieval and normalization out of the theme.
- Preserve existing ACF field names and data relationships unless migration testing proves a change is necessary.
- Album-to-track ordering remains controlled by the existing `album_tracks` relationship field.
- Keep `artist_name` as the current string field. Do not introduce an Artist CPT or multi-artist model in this phase.
- Preserve existing English title, type, release, artwork, description, lyrics, and external-link fields as currently used.

**Audio management**
- Audio files are removed from theme ownership and are not included in the new theme.
- Canonical audio files are stored on the server under the WordPress uploads area, using `uploads/tuougm/audio/` as the target location.
- Audio files are registered in the WordPress Media Library.
- The existing ACF `track_audio` field remains the Track-to-audio reference.
- The API resolves the playable URL from the attachment / media record; do not hardcode audio file paths in templates or JavaScript.
- During transition, the resolver should tolerate the existing ACF return formats (attachment ID, URL, or array) so existing records do not break.
- The exact upload-path implementation and migration procedure must be tested against the hosting environment before any production files are moved.
- Do not delete old theme audio files until the new files, attachment records, player playback, backups, and rollback have all been verified.

**Player API**
- Preserve the existing endpoint: `GET /wp-json/tuougm/v1/player`.
- Preserve response version and current field contract for existing player clients.
- Preserve the current access-level filtering behavior and cache-control behavior.
- Keep the API data contract independent of theme markup.
- Do not add speculative write APIs or external music-service integrations.

**Membership metadata**
- Preserve the existing user meta keys `sin_level` and `membership_level`.
- Preserve their current semantics and current player access behavior.
- Keep membership data registration / save behavior in Core where it is currently site-specific.
- Do not introduce a new membership system or stricter audio delivery system in this rebuild.

**Shortcodes and editor tools**
- Retain the existing content shortcodes `[tuougm_track]` and `[tuougm_album]` where used.
- Retain the editor-side track / album insertion workflow if the content inventory confirms it is in active use.
- Keep data lookup and shortcode registration in Core. Any HTML output must remain minimal and presentation-neutral; theme CSS controls its appearance.
- Retain other existing shortcodes only after auditing their actual usage. Theme-layout helpers remain in the theme or are retired if unused.

### 5.3 Explicitly out of scope

Do not implement in this phase:

- Public user-submitted music uploads.
- Submission moderation / review workflows.
- Artist / label account management.
- Revenue share, tips, payments, or royalties.
- Follows, likes, charts, or ranking systems.
- Multi-tenant architecture.
- External streaming-provider integrations.
- Strict authenticated / signed audio delivery or a private media CDN (deferred to a future phase, referred to in planning as “Phase 100”).

Future music-posting-site adaptability is achieved through clean separation of data access and presentation, stable identifiers, and a documented API contract—not by implementing these future features now.

## 6. Bogo and language behavior

- Bogo remains responsible for normal post/page language handling and its standard language-switcher behavior.
- Core may register the required custom post types as localizable where the current behavior requires it, but Core must not become a general URL translation manager.
- Theme shared navigation links use one theme-level localized URL helper and Bogo's URL functions where appropriate.
- Preserve the current JP / EN language-switcher labels.
- Preserve the current STORY language behavior and custom route handling after route tests.
- **MUSIC TRACK is a special case:** Track posts are not separately registered as English translation posts. The current same-post bilingual presentation and custom English route must be carried forward unchanged. Do not redesign this as a normal translated-post workflow.
- Do not remove or simplify current rewrite rules until Japanese and English route behavior has been documented and tested.
- The final implementation must test navigation through Swup as well as direct page loads and browser refreshes.

## 7. Swup and shared navigation

- Preserve asynchronous navigation unless an implementation review identifies a concrete incompatibility.
- Keep the persistent player outside the Swup replacement containers.
- Preserve or intentionally reproduce the current header / main / footer replacement lifecycle.
- Ensure localized URLs are generated before Swup intercepts the link.
- Ensure browser back / forward, direct links, refresh, page metadata (including `lang`), and focus / scroll behavior continue to work.
- Do not create a second independent language-routing system for Swup.

## 8. Content and data compatibility

The migration must preserve:

- Existing post IDs where possible.
- Existing CPT slugs and taxonomy slugs.
- Existing ACF field names, values, and relationships.
- Existing Album-to-Track relationship order.
- Existing user meta values.
- Existing published URLs and language behavior.
- Existing media relationships and featured images.
- Existing player response fields.

Any unavoidable incompatibility must be recorded with:
1. affected content / field / URL,
2. reason,
3. migration mapping,
4. validation method,
5. rollback method.

No bulk data rewrite is authorized merely for code cleanliness.

## 9. Migration and release plan

Implementation and migration must be staged. Production changes are not part of this specification approval.

### Phase A — Inventory and baseline
- Record current theme version / commit and active plugin versions.
- Inventory active templates, page slugs, CPTs, taxonomies, ACF field groups, shortcodes, player scripts, audio files, and URL rewrite rules.
- Record current player behavior and representative API responses for logged-out and each relevant membership level.
- Capture a restorable backup and verify it before migration work.

### Phase B — Core plugin build
- Create TUOUGM Core separately from the theme.
- Move only approved data registration / logic.
- Verify CPTs, taxonomies, ACF field compatibility, shortcodes, editor tools, membership metadata, and player API.
- Test activation/deactivation behavior and ensure the site does not fatally fail if the new theme is not active.

### Phase C — Audio migration
- Copy—not move—the current audio files to the target server location.
- Register / associate the copied files in the Media Library.
- Update or map `track_audio` references without changing Album / Track IDs or ordering.
- Compare file counts, sizes, checksums, and attachment mappings.
- Test actual playback from the new location.
- Keep the old theme audio files untouched until final acceptance and rollback window closure.

### Phase D — New theme build
- Build templates and shared components from the approved designs.
- Apply the SCSS architecture and document the build process.
- Rebuild the player UI while preserving the API and playback contract.
- Implement Bogo-aware shared links and preserve the special Track route.
- Apply the new visual tone only to TOP, MUSIC, and ARCHIVES as specified; preserve other lower-page designs.

### Phase E — Staging verification
- Verify PC and SP layouts against the approved comps.
- Verify all current URLs, language switching, and Track special routes.
- Verify Swup navigation, direct loads, refresh, browser history, and persistent player behavior.
- Verify player catalog and playback at relevant access levels.
- Verify member pages, STORY, GALLERY, MUSIC, ARCHIVES, forms, and all required shortcodes.
- Check PHP / browser console errors, missing assets, broken links, horizontal overflow, and accessibility basics.
- Compare representative content and API output before / after.

### Phase F — Production cutover
- Require explicit owner approval.
- Take a fresh backup immediately before cutover.
- Deploy Core and the new theme in a controlled sequence.
- Flush rewrite rules only when required and record the action.
- Run smoke tests.
- Keep the old theme and old audio files available for rollback until acceptance.

### Rollback
- Define exact rollback steps before production cutover.
- Ensure the old theme can be reactivated without depending on new-theme-only data.
- Do not delete or overwrite original audio files during the migration.
- If Core changes database structures in the future, provide a reversible migration or a verified backup restore path.

## 10. Acceptance criteria

The rebuild is ready for owner acceptance only when:

1. The new theme contains no canonical audio files.
2. TUOUGM Core owns the agreed content registration and site-specific data logic.
3. Existing Album / Track content and ACF relationships remain intact.
4. Player API compatibility is verified against the existing player contract.
5. Playback works across asynchronous page navigation.
6. Track's special bilingual URL behavior remains unchanged.
7. Bogo handles standard language switching and localized shared links correctly.
8. STORY and GALLERY content and taxonomies remain available.
9. MUSIC and ARCHIVES match the approved visual direction; other lower pages retain their current design as agreed.
10. PC and SP TOP match the approved comps, including SP SINGLES behavior.
11. No production cutover occurs without explicit approval and a tested rollback plan.

## 11. Open implementation decisions

These are intentionally left for implementation discovery; they are not permission to expand scope:

- Exact current page-template assignments and whether each proposed template file is necessary.
- Exact current ACF field definitions and return formats; preserve them unless a verified reason requires otherwise.
- Exact method for directing Media Library uploads into `uploads/tuougm/audio/` while keeping them registered as attachments.
- Sass compiler / build tooling and generated CSS commit policy.
- Exact inventory of non-music shortcodes and which are actively used.
- Exact current Bogo / STORY rewrite interactions and regression test cases.
- Exact current audio inventory, legacy theme paths, and migration mapping.

## 12. Approval boundary

This document is a design and implementation specification draft for review.

Approval of this document does **not** authorize:
- changes to the production theme,
- changes to the production database,
- audio file moves or deletions,
- production deployment,
- changes to existing public URLs,
- implementation of deferred features.

Implementation begins only after owner review and explicit approval of the relevant implementation phase.
