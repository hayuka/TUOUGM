# EXT-01 — Public Tracks API and runtime verification

## Scope

Core 0.8.0 adds `GET /wp-json/tuougm/v1/public-tracks` under the existing REST ownership contract 1.0. No theme, player catalog, stored content or EXT-02 changes are included.

## PM corrections

The original generation update could fail without notifying other workers. A request-local flag cannot reliably invalidate a persistent cache after a failed database write. The implementation therefore removes generation writes, transients and invalidation hooks entirely. The public projection is rebuilt on every origin request. This is the specification's cache-bypass option. No server-side cache can extend the HTTP freshness window. The tradeoff is additional origin database work.

Anonymous responses advertise `public, max-age=300, must-revalidate`. Cookie/authorization requests, OPTIONS and errors use private no-store. The 3600-second server TTL is intentionally deferred until reliable invalidation is established. There are no new generation-scoped entries to expire or accumulate. The earlier draft was never deployed by this task. If an operator independently installed it, its old transients retain their original 3600-second expiry and WordPress's normal expiry cleanup applies. No broad cleanup is performed.

A generation-write failure can no longer occur in this path. The standalone fixture makes persistent cache operations fail and verifies that repeated calls still rebuild. The real HTTP fixture counted zero generation/transient SQL queries. A separately injected query exception returned a non-disclosing 503 with no-store. This does not constitute a real database write-failure test of the removed mechanism.

## Eligibility matrix

| Input | Result |
| --- | --- |
| Published, passwordless normal album, explicit level zero, valid track | Include once |
| Restricted, archive-only, draft or password-protected album | Exclude its relationships |
| Draft, protected, wrong-type or unavailable track | Exclude |
| Missing required level, malformed value, missing or incompatible field definition | Exclude |
| Optional select with explicit zero default and valid choices | May include when unset |
| Known true/false archive field with explicit false default | May include when unset |
| Missing or incompatible relationship/audio definition | Exclude |
| Shared track in eligible albums | First eligible occurrence in album/relationship order |
| Attachment ID overflow, missing attachment, wrong MIME or missing local file | Exclude |
| HTTP(S) URL or URL-array reference | Validate syntax and reject embedded credentials |

The projection verifies ACF field types and the select's zero choice. Existing required select fields do not make missing values public. Album ordering follows menu order ascending and ID descending; stored track order is preserved. Titles are decoded once, IDs are integers, and no audio URLs or private fields are returned. Attachment files without a local copy, including potentially offloaded files, fail closed. URL syntax does not prove remote file availability. No remote audio requests are made.

## Invalidation and failure matrix

| Change or failure | Behavior |
| --- | --- |
| Post status, password, title, ordering or deletion | Next origin request reads current values |
| ACF, metadata or relationship update | Next origin request reads current values |
| Attachment reference or file change | Next origin request checks the local file |
| Simultaneous requests | Independent builds, no generation publication |
| Failed generation write | No generation writes exist |
| Query exception | HTTP 503, no-store, no internal error details |
| Previously cached HTTP response | May remain fresh for at most 300 seconds |

## Actual HTTP verification

A new private loopback-only WordPress Playground process used WordPress 7.2, PHP 8.3.37, ACF 6.8.13.1 and a separate SQLite database. The source copies were read-only, and the fixture blocked WordPress outbound HTTP and mail, disabled cron, and discouraged indexing. Synthetic data and a disposable subscriber were used. This was real WordPress HTTP, with no intercepted REST responses. The process was stopped after testing.

| Check | Result |
| --- | --- |
| GET, HEAD, OPTIONS and cross-origin headers | Pass, wildcard origin without credentials; HEAD empty |
| Guest and authenticated projection | Identical; authenticated response no-store |
| Valid, missing and invalid REST nonce | Valid and missing accepted under WordPress behavior; invalid returned 403/no-store |
| Restricted, archive, draft, password, malformed and missing values | Distinct fixture tracks excluded |
| Shared relationships and ordering | Pass |
| ACF, metadata, relationship and attachment changes | Reflected on next request |
| Oversized attachment ID | Excluded |
| Injected query exception | 503, no-store, no internal detail |
| Eight simultaneous client requests | Pass with one PHP worker; multi-worker execution unverified |
| Ownership claim and deliberate hook conflict | Seven domains accepted; conflict restored legacy REST |
| Player and track-detail REST | Core/Legacy HTTP 200 and JSON parity; existing CORS and private no-store preserved |

The login form redirected to a 404 in the Playground setup, but the resulting WordPress cookie obtained a valid REST nonce and authenticated requests succeeded. The test uses synthetic ACF definitions matching the documented field types. It does not establish the official database's actual field definitions or media availability.

## Environment and storage

Docker's daemon was unavailable before and after the investigation. Starting it could start unrelated existing containers, so it was left untouched. The official 8088 endpoint was unreachable both times. No official database, container, volume or production access was performed. Consequently official database fingerprints, Docker/MySQL behavior and production cache headers remain unverified.

The private runtime directory is `/private/tmp/tuougm-ext01-runtime-4rkk_n0n`. It retains the SQLite storage, synthetic fixture, source copies, test scripts and private token. The runner is stopped and port 19467 is no longer listening. The temporary Node/PHP tool directory is `/private/tmp/tuougm-ext01-php.dUcyLM`. The Playground also cached `~/.wordpress-playground/7.2.zip`.

Measured footprints were 43,052 KiB for the runtime directory, 782,880 KiB for the tool directory and 43,340 KiB for the WordPress archive. The tool directory includes the PHP runner from the previous task, so the approximately 849 MiB total is an upper bound on attributable added storage. Host free space rounded to 31 GiB before and after. No Docker images were downloaded. No cleanup was performed.

After separate approval, remove only this task's private runtime directory and its verified unused cache archive. Preserve the shared tool directory and any other Playground cache entries until their dependencies have been checked. Do not commit the private fixture, token or database.

## Remaining verification

PHP 8.3 lint, standalone regression and ownership fixtures, and `git diff --check` passed. A Docker/MySQL verification remains outstanding because the daemon was unavailable. With OWNER approval to start the appropriate Docker runtime, verify isolated MySQL behavior and multi-worker requests without starting or changing the official environment. Hosting cache behavior and offloaded audio remain unverified. No production deployment or merge was performed.
