# STEP 03 — Music data ownership

## Scope

Core 0.3.0 retains ownership contract 1.0. The baseline is merged STEP 02 commit 0e668b2a4be05f6476c15ada4f0889b31c743e0a. The isolated development runtime was PHP 8.3.37 and WordPress 7.1.5. Production compatibility remains untested.

Core now implements content and music. Membership, REST, shortcodes, admin and routing remain unimplemented. The theme retains endpoint registration, authorization, rendering, editor tools, routing and player lifecycle. No audio or ACF data was moved.

## Inventory and compatibility

The former theme interfaces `tuougm_get_album_data`, `tuougm_get_track_data` and `tuougm_player_catalog` delegate to namespaced Core functions when the combined claim succeeds. The original music-data.php and conditional catalog remain the fallback. The catalog preserves menu_order ascending, ID descending and postdata reset. Album relationships preserve stored order, accept objects or IDs and skip unavailable tracks. Publication, password, title decoding, artist fallback, artwork, date, filtered content, lyrics and localized fields retain their existing behavior.

The audio resolver preserves ACF array URL, numeric attachment ID and URL/string behavior. It does not change URLs or authorize delivery. The existing player access-level filter and Track Detail authorization remain in the theme.

The development ACF definitions include text artist_name and album_title_en, select album_type and required_level, true/false archive_only, relationship album_tracks returning objects, file track_audio returning URLs, text track_title_en and track_credit, and WYSIWYG track_description_ja/en. No matching ACF definitions were found for track_type or track_external_url. Their existing reads and defaults are preserved. Of 64 tracks, 45 had stored entries for each of those two fields and none were nonempty. track_credit was stored on 64 tracks, with 26 nonempty values.

## Atomic ownership

The theme requests content and music together before loading legacy declarations. The handshake verifies the dependency closure, ACF availability, implementation readiness, complete wrapper declarations, content registration collisions and lifecycle timing. Only after preflight does it install both compatibility interfaces and schedule the content binder. The same claim is idempotent. Failure retains both legacy paths. Core discovery alone installs no application hooks.

## Verification

- Standalone ownership and music fixtures passed, including audio ID, URL and array cases, missing and protected content, order, title decoding, dependency and claim rejection.
- The isolated runtime compared all 12 albums and 64 tracks, including raw field fingerprints, relationship order, catalog output, ACF definitions and resolved audio values. All matched the legacy baseline.
- All 64 stored audio references were numeric attachment IDs, resolved to existing attachments and physical files, and matched their ACF URL values. No files or attachment metadata were changed.
- Full effective CPT and taxonomy objects, registration order, screen configuration and ACF group availability matched. Twenty-three representative routes and fourteen REST responses, including player and Track Detail, matched. The representative audio Range request returned 206.
- Browser smoke testing covered playback, Swup continuity, next track, Track Detail modal open, next and close. No browser console or uncaught errors were reported. A focused log comparison found the same pre-existing warnings at single.php lines 19–20 in both modes, from posts without a category. No new warning locations appeared.
- Post, postmeta, term, taxonomy, relationship and usermeta fingerprints and selected configuration, including stored rewrite rules, matched before and after. Core was deactivated and the original active-plugin ordering restored. Legacy parity was checked again after rollback.
- An initial claim rejection exposed an incomplete wrapper inventory. A subsequent REST failure exposed a missing global namespace qualifier for WP_Query. Both were corrected and the full isolated checks repeated successfully.

## Limitations and rollback

Authenticated membership and administrative interaction were not verified. Guest REST behavior was compared, and existing authorization logic remains unchanged. Direct audio URLs and native REST exposure retain the existing security limitations. Production runtime compatibility and physical iOS behavior remain unverified. No production or reference environment changes occurred.

Deactivate Core or revert the STEP 03 changes as a unit to restore the legacy music and content path. No data repair, audio restoration or rewrite flush is needed. STEP 04 remains subject to separate approval.
