# EXT-05-A — Public Tracks Completeness Correction

## Result

The public API now returns exactly the 27 eligible track IDs from five
anonymous, normal public albums on both localhost and the private LAN.
There are no duplicate IDs, omissions or unauthorized inclusions in the
compared sets. The previous response contained five tracks.

## Correction

The per-post archive_only reference is absent on three albums. The active
applicable ACF field group defines archive_only as true_false with an explicit
zero default. The prior name lookup could not resolve that definition and
excluded the albums. The fallback now checks applicable active groups for
exactly one matching field, requires the expected type and explicit false
default, and retains strict validation of stored values. An unresolved
explicit reference, conflicting definition or missing/true default fails
closed. Other eligibility fields resolved for all 27 tracks and were not
changed. Audio attachment and local-file validation remain unchanged.

## Verification

* Real GET, HEAD and OPTIONS requests passed at both endpoints. GET returned
  the exact expected ID set, with unique integer IDs and titles only.
  Wildcard CORS without credentials and the existing 300-second HTTP cache
  policy were retained.
* Public-tracks, music access policy, music data, REST and renderer fixtures
  passed. Synthetic fixtures cover applicable, inactive, non-applicable and
  conflicting definitions, false/true defaults, malformed values, restricted
  and archive albums, shared and duplicate relationships, and invalid audio.
* PHP lint, Git whitespace and Compose configuration checks passed.
* Official database table fingerprints differed for wp_options and
  wp_postmeta. Row comparison against the pre-integration backup found
  one changed _edit_lock value and no added or deleted postmeta rows.
  Runtime option differences were transients. The source of the edit-lock
  update was not established; no metadata repair or normalization was done.

## Performance

Each HTTP series contains 12 serial requests and 12 requests with four
workers. Timings include local HTTP overhead and are a small, variable
sample. The CLI REST dispatch query delta is a proxy for endpoint work,
not a measurement of SQL queries on individual HTTP requests. Repeated
CLI dispatches share the same process and warmed WordPress caches.

| Endpoint | Phase | Serial median / p95 ms | 4-worker median / p95 ms | GET bytes |
|---|---|---:|---:|---:|
| Localhost | Before | 78.51 / 384.84 | 89.79 / 102.3 | 237 |
| Localhost | After | 72.61 / 213.04 | 100.2 / 109.08 | 1706 |
| Private LAN | Before | 48.09 / 94.56 | 315.77 / 380.72 | 237 |
| Private LAN | After | 61.99 / 67.69 | 106.16 / 114.26 | 1706 |

CLI REST query deltas, first then four repeated dispatches: before [56, 0, 0, 0, 0]; after [146, 0, 0, 0, 0]. The first dispatch performs more queries after resolving applicable ACF groups. No server-side cache was introduced.

## Track inclusion matrix

| Album ID | Track ID | Title | Before | After | Reason |
|---:|---:|---|---|---|---|
| 947 | 942 | It's In Your Hands | included | included | Explicit false |
| 947 | 936 | Cut The Wrong Part | included | included | Explicit false |
| 947 | 950 | It's In Your Hands — Jazz-Funk Version | included | included | Explicit false |
| 578 | 580 | Stackism | omitted | included | Applicable false default |
| 578 | 748 | BUILD NOTHING! MAKE EVERYTHING! | omitted | included | Applicable false default |
| 578 | 583 | 家族の恨み買っても買う | omitted | included | Applicable false default |
| 578 | 586 | RX-78 | omitted | included | Applicable false default |
| 578 | 589 | ガンプラ作りは来世で本気だす | omitted | included | Applicable false default |
| 578 | 592 | Something Else | omitted | included | Applicable false default |
| 886 | 664 | Until official Bandai notices us | included | included | Explicit false |
| 886 | 882 | Forgot The Glue | included | included | Explicit false |
| 533 | 529 | IS THIS EVOLVED OR WRECKED？ | omitted | included | Applicable false default |
| 533 | 535 | いまどきのガンプラ情報量エグい | omitted | included | Applicable false default |
| 533 | 538 | 仕事する暇あっらガンプラ作れ | omitted | included | Applicable false default |
| 533 | 541 | NO EXCUSE | omitted | included | Applicable false default |
| 533 | 544 | 8UN674 | omitted | included | Applicable false default |
| 533 | 547 | Ever since 1981 | omitted | included | Applicable false default |
| 533 | 550 | ニッパー片手に | omitted | included | Applicable false default |
| 533 | 554 | 色もついてるし、スナップフィットだから接着剤もパテも塗料もガンプラには必要ないってよ | omitted | included | Applicable false default |
| 533 | 557 | ガンプラ系YouTuberの憂鬱 | omitted | included | Applicable false default |
| 533 | 560 | THE ULTIMATE SIN OF UNBUILT GUNPLA MOUNTAIN | omitted | included | Applicable false default |
| 533 | 563 | PAYBACK | omitted | included | Applicable false default |
| 533 | 566 | 積みプラは罪？ | omitted | included | Applicable false default |
| 533 | 569 | 魔改造中毒 | omitted | included | Applicable false default |
| 533 | 572 | Just picture a world ruled by Gunpla | omitted | included | Applicable false default |
| 533 | 575 | Chase the Ideal Mobile Suit | omitted | included | Applicable false default |
| 670 | 672 | BANNED | omitted | included | Applicable false default |

All entries are from published, password-free normal albums. The three archive albums and four restricted albums remain excluded. The expected set was independently derived from the anonymous player catalog and verified local audio references in the preceding audit.

## Scope and limitations

No ACF configuration, music metadata, audio, or production environment was intentionally changed. The observed editor lock is documented above. The private LAN remains available. Physical iPhone verification and production hosting behavior were not tested in this correction. PM review is required before merge or production preparation.
