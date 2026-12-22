# STEP 02 — Content registration ownership

## Scope and baseline

Core 0.2.0 retains contract 1.0 and minimum PHP 8.3 / WordPress 7.1.5. The isolated development runtime used PHP 8.3.37 and WordPress 7.1.5. OWNER-confirmed production versions (PHP 8.3.38 and WordPress 7.2) remain untested. The branch starts at merged STEP 01 commit e6c11747e81fd566f5606c56ff6c497d7d0456f4.

Only the content domain moves. Music data, audio, membership, custom REST, shortcodes, editor tools, Bogo, routing and presentation retain their existing owners.

## Registration inventory

The original theme functions.php registrations are preserved in plugins/tuougm-core/includes/content.php and the guarded fallback themes/TUOUGM5pjax/inc/content-legacy.php. The compatibility interfaces in content-compat.php preserve the eight global function signatures for existing callers. Core implementations are namespaced. Existing arguments, omitted defaults, labels, rewrite settings, capabilities and REST settings are retained.

| Original callback | Hook, priority, arguments | Responsibility |
| --- | --- | --- |
| Anonymous register_post_type_args (Core customize_post_archive) | register_post_type_args, 10, 2 | Standard post labels, archives rewrite and REST visibility |
| create_post_type | init, 10, 1 | gallery and gallery-cat |
| tuougm_register_story_post_type | init, 10, 1 | story |
| tuougm_register_story_category | init, 10, 1 | story_category |
| tuougm_register_story_timeline | init, 10, 1 | story_timeline |
| tuougm_register_story_type | init, 10, 1 | story_type |
| tuougm_register_related_character | init, 10, 1 | related_character |
| tuougm_register_related_location | init, 10, 1 | related_location |
| tuougm_register_music_cpts | init, 10, 1 | music_album followed by music_track |

The default accepted argument count for the init hooks is one. Gallery and its taxonomy are not made REST-visible. Story, album and track native REST settings remain unchanged. Registration uses WordPress APIs and existing translation functions. Existing consumers can still call the global registration functions. Theme request filtering and English track rewrite registration remain in functions.php. No rewrite flush is introduced.

## Ownership lifecycle

The theme requests the complete content domain before loading its legacy include. The foundation validates runtime and contract compatibility, dependency closure, implementation readiness and the complete global declaration inventory. It checks wrapper source syntax and declarations, callable Core implementations, registration hook conflicts, existing type and taxonomy registrations, and whether the claim is too late. No third-party hooks are removed.

An accepted claim installs the compatibility interfaces and schedules the binder at after_setup_theme priority 0. The binder installs the original content hooks once. Rejected claims load the complete theme fallback instead. Identical claims are idempotent and changed claims are rejected. Content is the only implemented domain. Music, membership, rest, shortcodes, admin and routing remain unimplemented and unclaimable.

## Verification

- PHP lint, ownership fixtures, Git whitespace checks and Compose configuration validation were run.
- The isolated development environment was checked before testing. Core was temporarily activated, then deactivated. The original active-plugin state and ordering were restored.
- Runtime comparisons covered full effective WordPress registration objects for the four CPTs, six taxonomies and standard post, registration order, representative screen configuration and ACF group availability.
- Twenty-three representative routes and fourteen REST responses were compared against the legacy baseline, including native visibility, custom responses and cache headers. Audio Range behavior was checked.
- Browser smoke testing covered playback, track navigation, Swup continuity and Track Detail modal controls. Authenticated administrative page interaction was not verified. Screen configuration was inspected through WordPress APIs.
- Post, postmeta, term, taxonomy, relationship and usermeta fingerprints, selected configuration and stored rewrite rules matched the baseline after rollback. No rewrite flush was performed.
- The initial development activation exposed an escaped callback-name defect. The original plugin state was restored, the defect corrected and activation, parity and rollback checks repeated successfully.

## Limitations and rollback

Production runtime compatibility and authenticated administrative workflows remain unverified. Registration equivalence was tested on the isolated development runtime. No production or reference environment was modified. No content migration was performed.

To roll back, deactivate Core or revert the STEP 02 code as a unit. On the next request the theme loads its legacy registrations automatically. No database repair or rewrite flush is required. STEP 03 remains subject to separate approval.
