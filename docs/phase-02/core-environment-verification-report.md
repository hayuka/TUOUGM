# Core development environment verification

## TASK 005-C identity

The implementation worktree is `TUOUGM-core-step-01`, branch
`core/step-01-plugin-foundation`, baseline
`59748af09f9253fd898c745e3949c7639c486d31`.
Reference and development use separate projects, database servers and volumes.
The development database is `tuougm_core_dev` and the reference is
`tuougm_site`. Server UUIDs were checked for distinctness and the development
connection target and volume were verified before the recovery transaction.
Both services remained running with their original mounts and zero restarts.
The reference was not written by this task.

## Resources and snapshot

The host had approximately 20 GiB free and 8 GiB physical memory. The original
TASK 005-A snapshot is the private `reference.sql` in
`$HOME/.local/share/tuougm-core-dev`. It was readable with mode 0600 in a
0700 directory. Size 4,441,956 bytes. SHA-256
`aa97fdc252915cdd42117c163b3305ac17f93cae3d30b8977057369a6e7902a9`.
Creation time matched the original capture and the dump completion marker,
utf8mb4 encoding, SQL mode and `wp_postmeta` schema were checked. No earlier
trusted checksum was recorded, so the hash establishes current integrity and
not independent historical authenticity.

## Recovery

The original snapshot was parsed with a strict MySQL tuple and literal reader,
with synthetic tests for quoting, escaping and duplicate IDs. It contained
5,036 postmeta rows and 91 records for each protected key. A private,
transaction-consistent development backup was created exclusively with mode
0600. Its size was 4,441,562 bytes and SHA-256 was
`d61ed81461778bc44654f3c44418a81ab21575f8a995956f4ba944d7fab46c39`.
The backup parsed successfully and contained all 182 pre-recovery values.
The private rollback manifest is retained alongside the backup. Neither
contains data suitable for Git or public logs.

The dry run matched all 182 records by meta ID, post ID and key.
All 91 locale values already matched and exactly 91 original-post values
required restoration. The transaction checked database identity, InnoDB
support and absence of triggers, locked and revalidated the records, and
updated only the 91 target values with parameterized predicates. It verified
all protected values, counts, identities and the non-target postmeta digest
before committing. No full restore or rewrite flush occurred.

| Key | Before exact | After exact |
| --- | --- | --- |
| `_locale` | 91/91 | 91/91 |
| `_original_post` | 0/91 | 91/91 |

The deterministic SHA-256 manifest hashes use sorted meta IDs and length
prefixed raw key and value bytes with the post ID. No hostname normalization
is used. Locale: `de443907c4d980a7c0a2916598391af47d3d10f5f0cbba5976b1c84ff1331d98`.
Original post: `a9a5d43261a9e1eb259709e16c6c1f14efb39dff44cb4ed92cc5d2dc20077b07`.
Normal WordPress requests may create caches or transients. Those are separate
from the targeted recovery transaction. See the recovery report for rollback.

## Runtime and regression

PHP 8.3.37, WordPress 7.1.5 and MySQL 8.0.46 were verified in the existing
environment. The active theme is TUOUGM5pjax. The development root, English
root, Japanese and English history and origin pages, music pages and English
STACKISM track route returned 200 without redirects and had self canonicals.
The first eight routes emitted two hreflang entries each. The special track
route emitted no head hreflang links. Its language switcher did resolve to
both the Japanese and English track URLs. Head hreflang for this route remains
an existing limitation.

The player endpoint returned 200 with album data. Track detail returned 200
for ja and en_US with private no-store headers. A local audio range returned
206, audio/mpeg and the requested 1,024 bytes. Isolated headless Chrome
verified playback, Swup navigation with continued audio, next track, modal
opening, next and close. At 1440px and 393px PRESS had no horizontal overflow
in Japanese or English. The final browser run reported no console or uncaught
errors. A separate Escape test did not establish wrapper removal, so Escape
closure is unconfirmed. Authenticated membership testing remains deferred.
No iOS device or production test was performed.

## Image inventory

All local digest references resolved to the same image IDs as the original
tags on linux/arm64. Pinning changes configuration only. No container was
recreated and future recreation has not been runtime-tested.

| Original tag | Local image ID and repository digest |
| --- | --- |
| `wordpress:7.1.5-php8.3-apache` | `wordpress@sha256:9b46af6a41fd0dcb2e5cf85033a6350d05010356847ede1cfcac5cf94292eb26` |
| `mysql:8.0` | `mysql@sha256:7dcddc01f13bab2f15cde676d44d01f61fc9f99fe7785e86196dfc07d358ae2b` |
| `httpd:2.4-alpine` | `httpd@sha256:32bd0639bcc4917ef1fd9363a1d9dd2dd9c498565118b062a10d51e43a5c3a24` |
| `wordpress:cli-2.12.0-php8.3` | `wordpress@sha256:fc50189ac8d3256891d0d964f8d80cf62189eb6262f53c7fd8bfc40debd71029` |

The local IDs equal the sha256 components shown. Apache reports 2.4.71.
The CLI image records WP-CLI 2.12.0 in its image history. Mutable tags may
change across pulls. The pins refer to verified local images and
`pull_policy: never` remains in place. Other architectures and a fresh host
require independent image availability verification and approval.

## Safety configuration review

The complete configuration is in `docker/core-dev/` and
`docker-compose.core-dev.yml`. The proxy has a fixed target and disables
forward proxying. WordPress and MySQL use the internal network, while the
proxy also has external connectivity. The MU guard, WordPress constants,
PHP mail restriction, cron and update restrictions, CSP and indexing headers
are application or browser controls. They do not block every possible
external action. Credentials remain in a private env file. Reference volumes
are not mounted in development. See the environment guide for browser cookie
isolation and backup requirements.

## TASK 005-A incident

The unintended command was
`docker volume rm tuougm_core_dev_core_wordpress tuougm_core_dev_core_db`.
Nested heredoc termination and expanding shell interpretation of Markdown
caused documentation content to be executed. Docker rejected removal because
the volumes were in use. Inspection confirmed both named volumes and their
services remained intact. The command was not reproduced. A rejection is not
a safety mechanism. Use structured file writes, separate documentation from
execution, require explicit OWNER approval for destructive operations and stop
on unexpected execution. Verify resources before proposing recovery.

## Remaining limits

Future provisioning needs an independently reviewed guarded implementation or
an operator-verified procedure. No new automation framework was introduced.
A fresh restore, future image recreation, authenticated membership and full
playback duration remain untested. The original snapshot has no independently
recorded prior checksum. No production access, Core implementation, commit,
push or PR occurred.

A synthetic capture-and-restore check preserved raw bytes and rejected missing
identities. This does not validate a production-ready provisioning utility or
serialized URL conversion. The existing database was not converted again.
