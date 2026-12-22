# Bogo metadata recovery report

## Source validation

The authoritative TASK 005-A snapshot is the private `reference.sql` under
`$HOME/.local/share/tuougm-core-dev`. It was not modified. Size 4,441,956 bytes,
SHA-256 `aa97fdc252915cdd42117c163b3305ac17f93cae3d30b8977057369a6e7902a9`.
The file was mode 0600 under a mode 0700 directory. Its creation time matched
the original capture, the dump completed, and the expected charset, SQL mode,
table schema and column order were validated. There was no previously
recorded trusted checksum. Historical authenticity cannot be independently
established from the new hash alone.

A strict SQL literal and tuple reader extracted protected rows from 5,036
postmeta records. Synthetic tests covered escaped quotes, backslashes,
whitespace and duplicate IDs. No current reference database values were used
as recovery source. Raw values were compared without normalization.

## Backup and dry run

The development-only pre-recovery dump is
`task005c-pre-recovery-20261222T010407Z-68462b60.sql` in the private directory.
Size 4,441,562 bytes, SHA-256
`d61ed81461778bc44654f3c44418a81ab21575f8a995956f4ba944d7fab46c39`.
The backup and private rollback manifest were created with restrictive
permissions and without overwriting existing files. Dump completion and
all 182 protected records were verified. The manifest
`task005c-recovery-20261222T010407Z-68462b60.json` contains sensitive raw values
and must remain outside Git.

The dry run matched meta ID, post ID and key for 91 records per key.
There were no missing, duplicate or unexpected records. All locales matched.
Exactly 91 original-post values differed.

## Transaction

Only the verified `tuougm_core_dev` database in
`tuougm_core_dev-db-1` was targeted. The server identity, connection target,
project labels, volume identity, InnoDB table and absence of triggers were
checked. A single transaction locked and revalidated the 182 rows and used
parameterized exact predicates to update only `meta_value` for the 91
`_original_post` rows. Before commit, all protected values, identities and
counts and the non-target postmeta digest were verified. The transaction
committed successfully. No other database tables were targeted.

| Key | Records | Before exact | After exact |
| --- | --- | --- | --- |
| `_locale` | 91 | 91 | 91 |
| `_original_post` | 91 | 0 | 91 |

After commit, the independent comparison matched all raw values. Hashes of
sorted identity and length-prefixed raw bytes were
`de443907c4d980a7c0a2916598391af47d3d10f5f0cbba5976b1c84ff1331d98` for
locale and
`a9a5d43261a9e1eb259709e16c6c1f14efb39dff44cb4ed92cc5d2dc20077b07` for
original post. The reference environment was not written.

## Regression

See `core-environment-verification-report.md` for route, canonical,
hreflang, REST, audio Range, browser and modal results. Representative
localized history pages and playback passed. The special track page has no
hreflang output and Escape closure was not established by the wrapper-removal
check. Authenticated membership was not tested.

## Rollback

Do not execute a rollback without separate approval. First confirm the
development project, database UUID, schema and volume and create a new
verified backup. Use the private manifest to identify exactly the 91 affected
rows. In a transaction, lock the rows, verify all IDs, keys and current raw
values against the expected restored values, then update only their
`meta_value` using parameterized predicates. Verify the pre-recovery values,
unchanged locales and counts before commit. Roll back on any mismatch.
Do not import a full dump for a targeted rollback or touch the reference.

## Limits

The original snapshot's historical checksum was unavailable. A full restore,
fresh provisioning and future container recreation were not tested. Normal
WordPress requests can generate runtime caches and transients. No persistent
object-cache drop-in was present. No production access or Core implementation
occurred.
