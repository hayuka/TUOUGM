# EXT-05 STEP 08 — Production deployment and acceptance

## Outcome

Production acceptance passed with OWNER confirmation of the remaining interactive and physical-device checks. The release uses Core 0.8.0 and Ownership Contract 1.0. The [STEP 06 manifest](ext-05-step-06-release-manifest.md) identifies the approved packages, file hashes and selective transfer scope. The [STEP 07 report](ext-05-step-07-production-preflight-report.md) records the preflight and rollback assets.

The OWNER confirmed completion of the eight manual deployment checklist items, including Core activation. The initial public endpoint returned `404 rest_no_route` while Core was inadvertently inactive. This was an operational activation oversight. After activation, the endpoint returned the expected results. No runtime defect or rollback was established by the initial response.

## Independent production verification

The anonymous [public-tracks endpoint](https://tuougm.zakubaka.com/wp-json/tuougm/v1/public-tracks) returned HTTP 200 and a JSON array of 27 objects. Each object contained only a positive integer `id` and string `title`. There were no duplicate IDs. Exact set comparison with the independently derived STEP 07 baseline passed with no missing or unexpected IDs.

Expected and returned IDs: `529, 535, 538, 541, 544, 547, 550, 554, 557, 560, 563, 566, 569, 572, 575, 580, 583, 586, 589, 592, 664, 672, 748, 882, 936, 942, 950`.

| Check | Observed result |
| --- | --- |
| Public GET and HEAD | 200, `Access-Control-Allow-Origin: *`, no credentials header |
| Public cache | `Cache-Control: public, max-age=300, must-revalidate` |
| OPTIONS | 200, private/no-store response |
| Player REST | 200, version/access_level/albums schema, 8 guest catalog albums, `private, no-store, max-age=0` |
| Track Detail, Japanese and English | 200 for the public Stackism sample, expected response fields, private/no-store |
| Invalid and nonexistent detail IDs | 400 and 404 respectively |
| Public audio availability | HEAD with Range returned 206 and `audio/mpeg` for the sampled track; no audio body was fetched |
| JP/EN TOP, MUSIC, MEMBERS, PRESS, STORY | 200, self-canonical and Japanese/English hreflang links, one player container, no fatal PHP error text in responses |
| Initial landing | Browser showed the expected album for `album=947` and `track=580` in JP/EN, retained referral UTM parameters, and fell back from an invalid track to the valid album. No player expansion or audio element was observed at the checked initial states. |

The browser encountered an existing Google ad overlay during a language-link click. Actual continuous playback was confirmed by the OWNER rather than independently demonstrated in this browser session. Public responses provide indirect evidence of Core operation; they do not prove that all seven ownership domains were accepted. No production database, configuration, cache or files were changed during acceptance.

## OWNER-confirmed acceptance

The OWNER confirmed all six final production checks passed:

1. Manual playback, previous/next, repeat and seeking.
2. Playback continuity through Swup navigation and language switching.
3. Authorized restricted-track playback.
4. Restricted-track denial after logout.
5. PRESS embedded playback and Track Detail playback.
6. Physical iPhone landing selection, manual playback, screen locking and previous/next controls.

These are OWNER observations, not independently authenticated or physical-device tests by Codex. Direct ownership inspection was not performed. Public HTML checks do not establish the absence of errors in private PHP logs.

## Release scope and rollback

The approved transfer consisted of Core 0.8.0, new `js/player-landing.js`, and replacements `functions.php`, `inc/membership-legacy.php`, `inc/music-data.php`, `inc/music-track-detail.php`, `inc/tuougm-track-inserter.php`, `js/audio(5)-track-trigger.js` and `page-music.php`. The production-specific `index.html` was excluded. Transfer completion is OWNER-confirmed; live post-transfer file hashes were not independently collected in this acceptance session.

The private original-file rollback packages and the procedure in [STEP 07](ext-05-step-07-production-preflight-report.md) remain the recovery basis. If rollback is required, deactivate Core, restore the seven original theme files with `functions.php` last, remove the newly introduced landing file after confirming its original absence, restore the original Core runtime and activation state, and verify Legacy behavior. Do not restore the database as a routine rollback. No rollback was needed.

## Separate backlog

The existing iOS background continuous-playback/automatic-next limitation remains deferred. Screen-lock acceptance does not establish automatic progression in every background state. No change to this behavior was included in the release.
