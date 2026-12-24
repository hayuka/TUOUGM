# STEP 07 — Bogo and routing ownership

## Implementation

Core 0.7.0 adds the routing domain to the complete seven-domain claim.
Routing requires content and music. Bogo remains optional and owns standard
translation handling. The theme sorts the full claim with `SORT_STRING`
before comparison. The existing switcher labels and presentation remain
in the theme.

- `includes/routing.php` contains the STORY request filter, Bogo STORY
  localization registration, TRACK language URL helper and English TRACK
  rewrite filter. Compatibility wrappers preserve the global callable names.
- `inc/routing-legacy.php` retains the original routing path when the
  complete claim is rejected or Core is inactive. Its declaration guards
  prevent a second declaration when a routing name already exists.
- The ownership preflight checks the routing module, wrapper, callback
  conflicts and rewrite lifecycle. Hooks are installed only after the full
  claim succeeds. The existing versioned rewrite refresh is registered only
  on the legacy path. Core does not flush rules.

No posts, translation metadata, URL data or rewrite options were migrated.
The existing post-before-term collision behavior and Bogo-absent fallbacks
are retained.

## Verification

| Check | Result |
| --- | --- |
| PHP lint and ownership fixtures | Passed |
| Routing fixtures with and without Bogo | Passed |
| Ordered/unordered claims, repeat and missing dependency | Passed |
| Real bootstrap conflicts for request, rewrite, Bogo hook and declaration | Rejected with legacy fallback; no duplicate routing hooks |
| Actual HTTP routing | 170 routes per mode; Legacy, Core and deactivated fallback matched |
| Query variables | 170 per mode matched after WordPress request parsing |
| Bogo unavailable | 14 representative HTTP routes matched across all modes |
| Authenticated access | 24 track-route cases per mode matched across guest and five disposable accounts |
| REST, shortcodes and editor | 80 HTTP REST cases per mode, shortcode output for all tracks/albums at each test level, editor AJAX authorization and draft workflow passed |
| Browser integration | Chrome editor insertion/save/reopen, preview controls, modal navigation, Swup, English navigation and back/forward passed; muted actual playback passed in all three modes |
| Audio delivery | A real local HTTP Range request returned 206 with an audio MIME type and Content-Range; no audio was played for this check |

The 170-route comparison included Japanese and English home, STORY,
categories, TRACK, MUSIC, archives and invalid routes. Status, redirects,
HTML language, title, headings, canonical/hreflang, meta and link destinations
were compared. All 11 published STORY permalinks and four category links
returned 200. Of 64 guest TRACK permalinks, 34 returned 200 and 30 returned
404 under the existing access policy. The same results occurred in both
ownership modes and fallback. The authenticated checks used representative
tracks at the available album access levels, 0 and 3.

Browser checks used actual HTTP responses in a clean headless Chrome profile.
Chrome was launched with `--mute-audio` and each media element was muted
with volume zero before native playback. Legacy, Core and deactivated
fallback each passed embedded shortcode and Track Detail modal playback,
next/previous track changes, Japanese/English Swup navigation and browser
back/forward. The same player and audio element persisted across Swup
navigation. Media currentTime advanced approximately 1.56–1.61 seconds
per observation window, with readyState at least 2 and paused false.
Each mode observed three HTTP 206 media responses and no JavaScript
exceptions or console errors. No response interception was used.
Physical iOS and background automatic-next verification remain deferred.

## Data and environment

The test used a new isolated database and separate storage, loopback-only
proxy, read-only source mounts and the existing outbound safeguards.
No database URL replacement or rewrite flush was performed. The original
development database was read only. Its 11 table fingerprints matched
before and after testing.

In the clone, existing posts, metadata, terms, relationships, users, user
metadata, comments and links were compared against the source. Bogo and ACF
metadata, audio references, rewrite rules, role settings and original plugin
ordering matched. One expected clone-only difference was observed after
opening administration screens. The existing ordering plugin's
`hicpo_refresh` ran on `admin_init` after the disposable draft increased
the post count. It renumbered 59 ordinary posts by +1. No other existing
post columns differed. This was not applied to the persistent database.
The disposable accounts, draft and generated records remain in the stopped
clone. Its storage and private evidence are retained pending separate
disposal authorization. The original development services were not recreated.

## Rollback and remaining work

Deactivate Core to restore the theme routing path. The original plugin
ordering was restored in the clone before stopping its services. No reference
or production environment was accessed or modified.

Muted actual playback regression checks passed in Legacy, Core and
deactivated fallback modes. The disposable services were stopped without
removing storage. All 11 persistent development database table fingerprints
matched the recorded baseline after testing. Private test evidence and
disposable storage remain outside Git. Physical iOS and the existing
background automatic-next issue remain deferred. No production deployment,
merge or STEP 08 work was performed.
