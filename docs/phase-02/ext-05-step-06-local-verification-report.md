# EXT-05 STEP 06 — Release preparation verification

## Result

Preparation is complete for PM review. No production deployment, plugin activation, workflow or database migration was performed. Deployment remains gated on fresh production backups, live file comparison and explicit OWNER approval.

PR #61 was verified merged. The official checkout was fast-forwarded to `a3c6757f8556c00d4fa40f6e016b70090f40fad6` on `main`, then the documentation branch `core/ext-05-release-preparation` was created. Existing untracked `matereal/`, `package-lock.json` and `themes/twentytwentyfive/` were preserved. The existing iPhone stop script restored loopback-only port 8088. The former LAN port 8089 was unreachable. No new environment was created.

## Official local checks

* Compose project `tuougm-site` retained its existing database and WordPress volumes. WordPress is bound to `127.0.0.1:8088`; the database container was healthy.
* WordPress 7.1.5, PHP 8.3.37, theme `TUOUGM5pjax`, Core 0.8.0. A WordPress bootstrap returned an accepted Contract 1.0 claim for admin, content, membership, music, rest, routing and shortcodes.
* Japanese and English TOP and MUSIC returned HTTP 200. The public API returned 27 unique IDs, HTTP 200, JSON, `Access-Control-Allow-Origin: *` and `public, max-age=300, must-revalidate`. HEAD returned 200 with the public cache policy; OPTIONS returned 200 with `no-store, private`.
* PHP syntax checks and the standalone PHP regression fixtures passed, including ownership rejection scenarios, public eligibility, membership, routing, REST and renderer tests. Compose configuration and Git whitespace checks passed. The first test loop omitted required scenario arguments and exited 2; those scenarios were then run explicitly and passed.
* Previous official browser verification and OWNER's physical iPhone acceptance are recorded in the EXT-05 and completeness reports. No new physical-device or authenticated browser test was performed for this documentation-only preparation. No production media was fetched.

## Independent public production cross-check

An anonymous read-only HTTP request to the public `/music/` page returned 200. Its rendered normal-album controls contained the following IDs. This is a candidate set derived from the live page, independent of the local public API. No production database or filesystem was accessed. The page cannot establish the current attachment file's availability or prove all ACF definitions and access decisions.

| Album | Rendered track IDs |
| --- | --- |
| 947 | 936, 942, 950 |
| 578 | 580, 583, 586, 589, 592, 748 |
| 886 | 664, 882 |
| 533 | 529, 535, 538, 541, 544, 547, 550, 554, 557, 560, 563, 566, 569, 572, 575 |
| 670 | 672 |

The 27 unique rendered IDs matched the local API ID set exactly at inspection time. This is not a production API test or a guarantee of the release-time eligible set. Recompute eligibility from the fresh production snapshot using the criteria in the runbook and compare exact IDs after activation.

## Release package verification

The three ZIPs were built from the approved Git blobs, not the working tree. ZIP integrity and each member's SHA-256 were checked against those blobs. The Core ZIP contains exactly 17 runtime files and excludes tests. Theme packages contain one new file and seven replacements. The [manifest](ext-05-step-06-release-manifest.md) records archive and member hashes. The packages remain private outside Git. Installation was not tested in a new environment because no new environment was authorized.

## Performance and limitations

The prior completeness investigation measured first CLI REST dispatch at 56 queries before and 146 after the ACF resolution correction. Subsequent warmed dispatches in that process used zero additional queries. These are not individual HTTP query measurements. Track the increase as a non-blocking performance follow-up; no caching or optimization was added.

Current production file hashes, plugin activation state, live ACF definitions and available recovery access were not independently inspected during this preparation. The manifest is a Git-baseline transfer proposal until the fresh FTPS comparison passes. No production write or production configuration change was made intentionally. The anonymous page request may have ordinary server-side view-count effects.

See the [deployment and rollback runbook](ext-05-step-06-deployment-runbook.md) for gates, sequencing, verification and recovery. Await PM review and explicit OWNER deployment approval.
