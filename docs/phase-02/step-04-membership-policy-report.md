# STEP 04 — Membership policy ownership

## Scope

Core 0.4.0 retains ownership contract 1.0. The approved baseline is 7afc8d5fd9d91f2acbfd5df29e9536db5f6a7ca2. Content, music and membership are implemented. REST, shortcodes, admin and routing remain unimplemented. Membership has no dependencies on the other domains or ACF/Bogo.

## Inventory and boundaries

| Interface / location | Responsibility and consumers |
| --- | --- |
| `tuougm_get_level()` | MEMBERS sin level. Guests use the integer cookie or zero. For logged-in users, an empty user value is initialized from the cookie or one and written to user meta. Existing nonempty metadata wins. |
| `tuougm_get_membership_level()` | MEMBERS account classification. Guests return zero. Logged-in users read and integer-convert membership_level. |
| `tuougm_process_access_code()` | The MEMBERS template supplies its existing code map. Valid input retains the maximum level, sets the existing one-hour cookie and updates sin_level for logged-in users. Invalid input returns the existing error state. |
| `tuougm_initialize_registration_level()` | Request-access template calls this after successful user creation. It writes sin_level from the cookie or the existing default of one. |
| `tuougm_player_access_level()` | Guest zero, otherwise the existing nonnegative integer membership_level. Player REST, Track Detail, MUSIC and album shortcode consumers retain their comparisons. |
| `tuougm_save_user_levels($user_id)` | Existing profile save callback checks manage_options and writes the two independent values with the existing integer conversion and default of one. |

The theme retains profile fields, user-list columns and their labels. The personal_options_update and edit_user_profile_update hooks remain at priority 10 with one accepted argument. Their global callback delegates to Core when claimed. The show_user_profile and edit_user_profile UI hooks remain unchanged. The theme retains the registration form, account creation, access-code map, redirects, REST authorization, shortcode rendering and all presentation. No access-code values were added or changed.

## Ownership and rollback

The theme requests content, music and membership in one claim. Preflight validates dependencies, all wrappers and implementations, declaration conflicts, content hook conflicts, existing profile-save callback conflicts and lifecycle timing. Installation occurs only after the complete preflight. No membership hook or request-specific write is installed by Core. Rejection loads all three legacy paths. Identical claims do not reinstall wrappers or hooks.

Deactivate Core or revert this change as a unit. The next request loads the legacy implementations. No metadata repair or rewrite flush is required.

## Security observations

These are existing limitations and remain outside this extraction.

- The sin_level cookie is client-controlled. Guest access reads it, and empty logged-in metadata can be initialized from it. Registration and valid access-code processing can also persist a level.
- The existing cookie uses a one-hour expiry and root path without explicit additional security attributes. The template invokes cookie handling after header rendering.
- The profile callback checks manage_options. It has no local nonce or target-user capability check and does not constrain submitted integer ranges. Its WordPress profile hooks remain responsible for the surrounding request flow.
- The registration form emits a nonce, but the template does not verify it before processing. Access-code submission has no local nonce validation.
- The admin selector labels differ from the front-end and user-list labels. They remain unchanged.
- Track shortcode output checks publication, while playback authorization remains in the existing catalog filter. Native REST visibility and direct audio URLs retain their prior exposure. No new public endpoint or delivery mechanism was introduced.

## Verification

- Ownership fixtures passed combined claim, missing dependency or implementation, conflicts, late claims, rejection and idempotence. Separate isolated fixtures verified membership alone without ACF, and rejected late, conflicting and missing implementations without installing wrappers. Membership fixtures compared 23 synthetic cases and explicit expected results for precedence, defaults, code handling, authorized and unauthorized saves. The fixture writes only to memory.
- In the isolated WordPress runtime, guest policy results, profile-save hook priority and single registration, user and role fingerprints, and rendered guest MEMBERS and request-access page DOM matched legacy mode. HTML comparison excluded scripts, styles and nonce values.
- All 12 albums and 64 tracks, audio references, registration objects and order, 23 routes and 14 REST responses matched the legacy baseline. Audio Range behavior passed. Browser playback, track navigation, Swup continuity and modal controls passed without console errors.
- Post, metadata, taxonomy, relationship, user and role fingerprints and stored rewrite configuration remained unchanged. Core was deactivated and the exact original plugin state and ordering restored. Legacy behavior was rechecked.
- A focused log comparison found identical existing single.php category warnings at lines 19–20 in legacy and Core modes. No new PHP warning locations appeared.

## Prior verification limitations

Authenticated end-to-end membership, profile saves and account-creation redirects were not tested. No user accounts or membership records were changed. Synthetic fixtures cover persistence decisions, not the authenticated WordPress form workflow. Production runtime compatibility remains unverified. No production or reference environment was modified. Security remediation and STEP 05 remain separate work.

## STEP 04-A — Authenticated runtime verification

Verified in the isolated Core development environment only. The original plugin state and ordering were restored after testing. Legacy and accepted Core ownership produced identical checked results.

| Test | Expected | Legacy | Core |
| --- | --- | --- | --- |
| Registration | Create account, initialize default sin level to 1 or use cookie level, authenticate and redirect | Pass | Pass |
| Duplicate registration | Reject existing username and email without creating another account | Pass | Pass |
| Missing or empty metadata | Initialize sin level; retain independent membership level | Pass | Pass |
| Existing metadata | Retain stored value over cookie | Pass | Pass |
| Access code | Valid code persists the existing cookie and sin level behavior; invalid code preserves state | Pass | Pass |
| Profile forms | Administrator can save each independent value through the WordPress form; unauthorized submission does not change values | Pass | Pass |
| Profile hooks | Existing save hooks registered once at priority 10 | Pass | Pass |
| Music authorization | Levels 0–3 filter player catalog and authorize Track Detail and existing shortcodes as before | Pass | Pass |
| REST | Authorized and denied responses and no-store headers match; player responses match across modes | Pass | Pass |
| Rollback | Deactivate Core and verify legacy behavior on the next request | Pass | Pass |

The test used disposable accounts and real local WordPress form requests, session cookies and REST nonces. No credentials, codes, cookies or private user details are recorded. Optimized inline script data URIs were decoded only in the test harness to obtain the current session's nonce. Earlier harness attempts stopped on redirect and optimized-script parsing assumptions; those were corrected without application changes. Each attempt restored the plugin state and verified the existing data fingerprints.

After the final run, only the six disposable accounts and their associated metadata were removed. Existing users, user metadata, role configuration, posts, post metadata, terms, relationships, relevant options and the exact active-plugin ordering matched their pre-test fingerprints. Fresh MySQL auto-increment values advanced by 6 for users and 100 for user metadata in the final run; earlier attempts also consumed IDs, and their exact cumulative counter deltas were not captured. No existing content was deleted or reassigned.

Authenticated browser visual checks and physical-device checks were not performed in this task. Existing security limitations noted above remain unchanged. No application, production or reference environment changes were made.
