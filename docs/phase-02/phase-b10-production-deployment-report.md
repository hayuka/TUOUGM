# Phase B-10 — Production deployment and acceptance report

## Release and decision

- Application baseline: `b8ada675f59ef0eac458e8d52d9b471e98f3d260`
- Approved plan: PR #53, merged as `ac773f02bf8369a21e67049b42276733be6abdf9`
- TUOUGM Core 0.7.0, Ownership Contract 1.0
- Result: OWNER accepted all ten final checks. No further production changes are authorized by this report.

## Stage 0 — Transport and preservation

OWNER confirmed authenticated FileZilla FTPS, `PBSZ 0` and `PROT P` success, and protected retrieval. OWNER also verified the `ftp.lolipop.jp` certificate with standard TLS validation using curl. The subsequent anonymous login rejection was expected. PM accepted the combined evidence; independent certificate fingerprint equality was not established. The downloaded production-specific `index.html` matched the backup and was excluded from transfer.

## Stage 1 — Inactive installation

OWNER installed the verified Core ZIP through WordPress administration without activation. The existing site remained available. Core was activated only in Stage 4. The release ZIP contains 17 runtime files, all checked against the approved Git source. Its SHA-256 is `de01a9597ef3fea0e8cd7f2862ffffe22d20395761c347a7645d1bb6e7d81f2c`. Package verification does not constitute a per-file read-back of the installed plugin.

## Stage 2 — Selective theme transfer

OWNER transferred the three new includes first and `functions.php` last. The supplied read-back copies of all six files matched the approved Git source. Paths below are relative to the active `TUOUGM5pjax` theme. These are SHA-256 values of the read-back files.

| File | SHA-256 |
| --- | --- |
| `inc/content-legacy.php` | `47f994efde7b22a4262620ac3b6cb58d798bea1fe2a0457249b33ac3a9b257f0` |
| `inc/membership-legacy.php` | `f692b45ef07ccf90e0cf3d3ec8bfb4a5a4927e17a1b30247e884c5a205a84de2` |
| `inc/routing-legacy.php` | `7ec3d7bc5ea84932bd5424a59791db24aa1859ca71206ec486d08f4736ba0f16` |
| `page-members.php` | `22dc602aae9b7d521dbb7ccf4993b8321bb07c54dd9dcf9f9baa061f94a56bcd` |
| `page-request-access.php` | `f85050fae7b0ed2f7eff18c837d78f504a65ef6587df98bc85d394e59638d204` |
| `functions.php` | `1a7458d04591d6e0311059cb586ac9e388e048696020440548b05308b72f0b41` |

The supplied theme read-back also preserved the production-specific `index.html` (SHA-256 `c9f1f3f0879116b396d065891dc61cd17dbfc040d5eff9f161fcb86c8c21f3cb`). Earlier comparison of the read-back against the backup found the other 278 files unchanged. This is evidence from the supplied Stage 2 copies, not a new live FTPS audit.

## Stage 3 — Legacy verification

With Core inactive, OWNER confirmed music playback, continuity across page and language transitions, previous/next controls, login, MEMBERS unlock, authorized restricted music access, and denial after logout. Public HTTP checks also passed before activation.

## Stage 4 — Activation

OWNER confirmed activation of Core 0.7.0. The subsequent authenticated WordPress Plugins screen showed the active Core version and the existing plugin set. Activation changes the active-plugin option as expected. The UI does not prove the serialized option order or the individual runtime ownership claims.

## Stage 5 — Production acceptance

Direct checks after activation found HTTP 200 and self-canonical URLs with reciprocal Japanese/English hreflang on the ten TOP, MUSIC, MEMBERS, STORY and PRESS URLs. The public Player endpoint returned 200 with `private, no-store, max-age=0`; the guest catalog contained eight albums and 34 tracks, with no album above the reported access level. An invalid REST nonce returned 403 with no-store headers. Track Detail returned 200 in both locales, 400 for invalid/missing arguments and 404 for a mismatched public album/track pair. A public standalone track page returned 200. An audio HEAD request with Range returned 206 and `audio/mpeg`; no audio was downloaded for this check.

Browser checks at 1440px and 390px showed the fixed player and no horizontal overflow on the inspected pages. PRESS exposed three track triggers and four PDF download links. The Track Detail modal and next-detail navigation rendered successfully. MUSIC → STORY, browser back/forward and updated page metadata were observed. No new console errors were observed in the inspected modal/navigation checks. An advertising vignette interrupted one language-switch attempt; its relationship to Core is unverified. The subsequent navigation check succeeded.

The existing authenticated browser session showed MEMBERS authorization and class presentation. OWNER separately confirmed all ten final checks: actual playback; continuity across page and language transitions; authorized restricted playback and denial after logout; physical iPhone playback, previous/next and screen-lock behavior; existing plugin settings and order; and no new PHP log abnormalities. These OWNER checks are not independently reproduced here. No test users, posts, database migrations, cache purges or rewrite flushes were performed.

Seven-domain ownership remains **indirectly verified**. Core activation and working content, music, membership, REST, shortcodes, admin and routing provide functional evidence. No runtime claim record or diagnostic endpoint was inspected, so this does not prove each claim directly. The plugin order and server PHP logs rely on OWNER confirmation. No new full database fingerprint or installed-plugin file read-back was obtained during acceptance.

## Stage 6 — Release record and rollback

The release is accepted subject to the limitations above. The approved private preflight backup and rollback package remain retained outside Git. No private backup, credentials or screenshots are included in this report. The existing iOS background automatic-next limitation remains deferred.

**Level 1:** Deactivate Core in WordPress Plugins. Verify Legacy ownership behavior, pages, REST, membership and playback. Do not change content or restore the database as a routine action.

**Level 2:** If Legacy fallback fails, deactivate Core and use authorized FTPS to restore the exact pre-deployment `functions.php`, `page-members.php` and `page-request-access.php` from the verified private backup. Verify hashes and site behavior. Remove the three new includes only with separate OWNER approval after checking references. Preserve `index.html` and all unrelated files. Restore the original plugin activation state if needed. If administration is inaccessible, an authorized operator may rename the newly installed Core directory through FTPS under OWNER approval, then restore the three original theme files if necessary. A full database restore requires separate authorization.

Phase B-11 cleanup is deferred pending a detailed inventory and explicit deletion approval. No files, containers, volumes, backups or worktrees were removed.
