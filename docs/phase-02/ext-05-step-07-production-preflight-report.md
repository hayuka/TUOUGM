# EXT-05 STEP 07 — Resumed final production preflight

## Recommendation

**Conditional readiness for PM review.** Release packages and the fresh snapshot reconcile. PM provisionally accepts these results and defers direct PHP filesystem verification to immediate post-activation API acceptance. Deployment remains **NO-GO until** the specific evidence below is confirmed and OWNER explicitly authorizes deployment. No deployment is authorized by this report.

## Release integrity

PR #62 is merged at `9f41c72c78bd2e21370cb2fd6e0c83304a9c5850`. The approved source is `a3c6757f8556c00d4fa40f6e016b70090f40fad6`; no Core or theme runtime changes exist between these revisions. All three ZIPs passed size, SHA-256, ZIP integrity and member-to-Git-blob checks.

| Package | Members | SHA-256 |
| --- | ---: | --- |
| tuougm-core-0.8.0.zip | 17 | `8d8afb8ec90c877e5aa9310311663256edeab539ea1eaeff9fd6b7a3d9d12d74` |
| theme-new.zip | 1 | `fc6e400b0c4964ad33329114ff43b3b23c64302180614afbf1f3f90bdaaad960` |
| theme-replacements.zip | 7 | `bc907a9e086ee0bee853f4187127d5e4097d33108e6b8d3d9e2308a434550c2b` |

See the [release manifest](ext-05-step-06-release-manifest.md) for all member hashes and transfer paths.

## Fresh backup evidence

Located the OWNER-provided snapshot at `~/.local/share/tuougm-production-backup-20261226/`. Its SQL was modified at 04:18 UTC and the theme/Core directories at 04:21 UTC on the recorded date. Modification times alone do not establish the export time. The OWNER reports this is the fresh production backup.

* The SQL is 5,118,555 bytes, SHA-256 `45954dfcf67ec29a8aea6c951afbce418798b140f9ce3b392e942c96e896241c`. Read-only parsing succeeded for all 19 declared tables and 10,313 rows. Six tables have no INSERT rows. No explicit dump-completion marker was found. The table inventory is consistent with the prior production snapshot, but a hosting export completion record is needed to prove no tables were omitted.
* The snapshot contains 284 theme files, 17 Core files and `wp-config.php`. There is no full WordPress archive or separate `.htaccess`/hosting configuration in the supplied root. Confirm the latter are separately recoverable. No original backup was modified.
* A private SHA-256 inventory of all 304 files was saved alongside the rollback packages. The supplied directory and SQL have modes 755 and 644 respectively. Restrict access to the backup through the OWNER's private storage policy; the newly generated rollback files are mode 600 in a mode-700 directory.
* Public response metadata reported WordPress 7.2 and PHP 8.3.38. The snapshot's `active_plugins` contains 14 entries with Core at position 13, and its active theme is `TUOUGM5pjax`. The Core files match the 0.7.0 release byte-for-byte. Plugin order is snapshot evidence, not a live admin inspection. The OWNER reports recovery access was confirmed.

## Source reconciliation

All seven replacement paths in the fresh snapshot match the approved B-10 hashes in the manifest. `js/player-landing.js` is absent in the snapshot. `index.html` is present and matches the prior production-specific read-back. It and every unlisted file remain excluded from transfer.

| Replacement | Snapshot result |
| --- | --- |
| functions.php | match |
| inc/membership-legacy.php | match |
| inc/music-data.php | match |
| inc/music-track-detail.php | match |
| inc/tuougm-track-inserter.php | match |
| js/audio(5)-track-trigger.js | match |
| page-music.php | match |

The FTPS control connection independently passed certificate and hostname verification over TLS 1.2. Authenticated protected data-channel negotiation and a live read-back after the snapshot were reported complete by the OWNER's checklist, but no sanitized `PROT P`/transfer log or fresh independent live listing was supplied. No credentials were accessed. Confirm the existing evidence and that no material changes occurred after the snapshot before release.

## Rollback assets

Private directory `~/.local/share/tuougm-ext05-release/a3c6757f8556c00d4fa40f6e016b70090f40fad6/step07-final-rollback/` contains packages built from the fresh originals. ZIP integrity and every member's hash were verified against the snapshot.

| Package | Members | SHA-256 |
| --- | ---: | --- |
| theme-originals.zip | 7 | `66bbc511737f8c0bddc780d360e20b41ec4d9398e41353d29cea82c593df3220` |
| core-0.7.0-originals.zip | 17 | `7b19c322d7a51d76f379102ab9cf384cad0c1c6beea1f78a18869eec01acac11` |

If rollback is authorized, deactivate Core, restore only the seven original theme files with `functions.php` last, remove the new landing file only after confirming its prior absence and authorization, restore the original Core files and prior activation order, and verify Legacy and original Core behavior. Do not restore the database as a routine rollback.

## Independent public track baseline

The SQL contains six published ACF groups. The applicable album and track groups have explicit post-type rules. The `required_level` select has a zero choice, `archive_only` is a true/false field with default 0, `album_tracks` is a relationship and `track_audio` is a file field. The read-only audit resolved field references and applicable definitions, evaluated stored values/defaults, validated relationship IDs and published password-free tracks, checked attachment type and audio MIME, and deduplicated IDs.

Of 12 albums, five are published, password-free, level 0 and normal. Three of the five use the applicable false archive default. Four albums require level 3 and three are archive-only. No duplicate or invalid relationships were found among the five eligible albums. The expected ID set, conditional on local attachment availability, is

`529, 535, 538, 541, 544, 547, 550, 554, 557, 560, 563, 566, 569, 572, 575, 580, 583, 586, 589, 592, 664, 672, 748, 882, 936, 942, 950`.

All 27 attachment records resolved to standard production upload URLs. HTTPS HEAD returned 200, audio content type and a positive content length for every candidate. No audio bytes were fetched. The snapshot does not include the corresponding uploads filesystem, so PHP `is_file()` and server-side readability cannot be proven from the export or HTTP headers. Verify the actual upload paths through authorized hosting file access or existing server-side evidence. The 27 IDs are derived from this snapshot, not assumed from local development.

## Remaining gate and deployment plan

1. Confirm the existing sanitized authenticated FTPS `PROT P` and read-back evidence, no intervening source changes, and recovery access for the missing server configuration. Establish PHP-visible file availability for the 27 attachment paths. Confirm the export completed with all intended tables. Do not share credentials or SQL in chat.
2. After PM review and explicit OWNER deployment approval, follow the [runbook](ext-05-step-06-deployment-runbook.md). Deactivate Core, replace it while inactive, transfer the one new theme file and seven replacements with `functions.php` last, and verify read-back and Legacy behavior.
3. Activate Core 0.8.0 and verify ownership, the exact public ID set, CORS/cache headers, restricted access, playback, landing selection and Swup. Stop and use the verified rollback originals if acceptance fails.

No production uploads, settings changes, database writes, cache purges, rewrite flushes or workflow executions were performed. Await PM review and explicit OWNER deployment authorization.

## PM final evidence reconciliation

PM provisionally accepts release integrity, snapshot reconciliation, the independently derived 27-track set, HTTP audio availability and rollback preparation. Reuse the existing backups and packages. Do not repeat the export or perform further production diagnostics without a concrete discrepancy.

### Minimum OWNER evidence

1. Provide the existing sanitized FTPS log showing certificate validation, `PBSZ 0`, successful `PROT P`, and a successful authenticated directory listing or download. Include the seven target-file read-back hashes, absence of `js/player-landing.js`, and the preserved `index.html` hash. Confirm no material source changes since read-back. If this evidence was not retained, perform only the read-only listing and target-file download/hash comparison through the authorized client.
2. Confirm the existing SQL export completed successfully and included all intended tables. Confirm the hosting configuration and `.htaccess` are recoverable through the authorized hosting panel or existing private backup. Supply only completion/recovery confirmation, never credentials or SQL contents.

The prior public TLS probe verifies the control connection only. Snapshot hashes and HTTP HEAD responses cannot prove a protected FTPS data channel or current live file hashes. The supplied backup's broad local permissions should be restricted under the OWNER's private storage policy.

### Deferred filesystem check and residual risk

No temporary PHP scripts, diagnostic endpoints or production changes are proposed. HTTP 200 audio headers establish public delivery, while the Core endpoint also requires the attachment's local file to exist. A different upload path, offloaded media, permissions or runtime configuration can therefore cause omissions after activation. PM accepts deferring this direct check to the immediate public API acceptance test. This does not establish PHP filesystem access in advance.

### Mandatory post-activation acceptance

Only after separate OWNER deployment approval and the runbook's pre-transfer gates, immediately request the anonymous public-tracks endpoint from the deployed site. Require HTTP 200 and a valid JSON array of objects with positive integer `id` and string `title`, unique IDs, and the specified CORS and cache headers. Confirm the response is fresh for the deployed release using available response/cache evidence. Compare the returned ID set with the exact 27 IDs recorded in the independent baseline above. Compare sets, not just counts, and reject duplicates or malformed entries.

Any missing or unexpected ID, invalid response, authorization regression or unavailable endpoint is a release acceptance failure. Stop and initiate the approved rollback using the verified fresh originals and prior plugin state. Do not normalize metadata, purge caches or change PHP to make the comparison pass. If the production catalog changes before deployment, reassess the baseline with PM before proceeding.
