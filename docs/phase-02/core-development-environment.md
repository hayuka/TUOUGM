# TUOUGM Core development environment

## Identity and scope

Reference: http://localhost:8088/ (Compose project `tuougm-site`).
Development: http://localhost:8089/ (project `tuougm_core_dev`).
The development WordPress and database volumes are
`tuougm_core_dev_core_wordpress` and `tuougm_core_dev_core_db`.
Reference volumes are `tuougm_site_wordpress_data` and `tuougm_site_db_data`.
The worktree is separate. Theme and plugin source bind mounts are read-only.
No Core implementation is included in this environment preparation.

## Configuration and operation

Keep private credentials and salts in
`$HOME/.local/share/tuougm-core-dev/dev.env` (0600, parent directory 0700).
Never print the file or rendered Compose configuration. Use the explicit
project and file on every command. From the implementation worktree:

```sh
PRIVATE="$HOME/.local/share/tuougm-core-dev"
core_dev_compose() {
  docker compose --env-file "$PRIVATE/dev.env" \
    -f "$PWD/docker-compose.core-dev.yml" -p tuougm_core_dev "$@"
}
core_dev_compose config --quiet
core_dev_compose ps
```

Before any write, inspect the project labels, container IDs, mount names,
network membership and database server UUID and database name. Compare with
the verified identities in the verification report. Stop if any identity
differs. Never infer the target from the current directory or default project.
Starting or changing services requires approval. No volume removal, global
pruning or automatic cleanup is part of routine operation.

## Safety controls

The WordPress and MySQL services attach only to an internal network. The proxy
also attaches to a front network with external connectivity and binds
127.0.0.1:8089. It has a fixed target of `http://wordpress/` and
`ProxyRequests Off`. It is not a fully network-isolated environment.

The development MU guard blocks WordPress outbound HTTP except its narrow
internal-host condition, suppresses mail, disables indexing and automatic
updates. WordPress configuration disables cron, file modification and external
HTTP. PHP disables `mail` and logs errors without displaying them. The internal
HTTP guard compares the parsed port with false; a missing port can be null,
so legitimate internal HTTP requests may also be blocked. Review separately
before changing this behavior.

Apache adds a same-origin CSP and no-index header. The CSP allows inline and
data scripts for existing optimized assets. Browser links and manual navigation
can still reach external services, and direct non-WordPress network calls are
not covered by the MU filter. Use isolated browser contexts and block external
requests during tests. The proxy retains external connectivity. Do not treat
application filters or CSP as a network firewall.

## Browser isolation

Use separate browser profiles or independently isolated contexts for reference
and development. Ports do not isolate cookies. The host-only `sin_level` cookie
uses path / and can cross ports. WordPress authentication cookie names are
normally derived from site URL, but `wordpress_test_cookie` and settings cookies
can overlap. Do not rely on naming differences for isolation.
Player localStorage is origin-scoped, while sessionStorage also depends on the
tab. Membership state may be represented in both cookies and server metadata.
Do not change existing cookie semantics or use a shared profile for comparisons.

## Backup procedure

Obtain authorization for access and identify the exact development project,
container, database UUID, schema and named volumes before export. Keep backups
outside Git with restrictive permissions. Do not expose credentials on the host
command line or in output. Use the container's environment for authentication.
The database application user may lack privileges for routines and events.
Use a verified backup account with SELECT, SHOW VIEW, TRIGGER, EVENT and
SHOW_ROUTINE as required, plus any privileges required by the server version.
Do not grant privileges as part of backup. Check object definers and import
privileges before attempting restoration.

For an InnoDB-only database without concurrent DDL, use a single-transaction,
quick, no-table-lock export with hex blobs and utf8mb4. Check engines, views,
triggers, routines and events first. Stop if consistent export cannot be
established. Create a new private file exclusively with mode 0600 using a
structured file API, then stream the verified development container's
`mysqldump` output into it. Check exit status and dump completion, size and
SHA-256. Preserve failed exports as incomplete for review. Never overwrite an
existing backup. Record table and protected metadata counts and fingerprints.

Back up development uploads and languages from the verified development
WordPress volume, not the reference volume. Capture sorted file hashes before
and after the archive, compare them, and verify archive contents and hashes
in a separate approved isolated location. Database and filesystem snapshots are
separate operations. Avoid concurrent writes and media changes while taking
both, or stop and obtain a consistent snapshot plan.

## Fresh isolated provisioning and URL conversion

Full restoration requires separate approval and a fresh isolated target with
new, verified volumes and an empty database. Do not import over the reference
or an existing development volume. An older dump does not remove tables added
after the snapshot. Inventory all tables and stop if the target is not empty.
Verify the target project, UUID, database, mounts, privileges and available
space before each write. Restore media as well as the database and verify both.
Import may require CREATE, DROP, INSERT, ALTER, INDEX, LOCK or object-specific
privileges and definer privileges. Review the actual dump first and use a
least-privilege approved account. Never silently elevate access.

Before URL conversion, capture raw `_locale` and `_original_post` rows with
meta_id, post_id, key and exact value bytes into a private manifest. Record
counts, identities and deterministic hashes. Verify the original dump and
preserve it unchanged. Preserve GUIDs. Use serialization-aware WP-CLI
search-replace with `--precise --skip-columns=guid` and an initial dry run.
Limit replacement to the required source and destination URLs and verified
tables. Do not assume Bogo's URL-shaped identifiers are ordinary URLs.

For the approved capture-and-restore approach, keep the new target unexposed
until verification succeeds. Before conversion require unique IDs, exact
identity sets and expected counts. After conversion compare raw bytes, lock
affected rows in a transaction, revalidate identities and expected converted
values, and restore only changed protected values with parameterized
predicates on ID, post ID, key and old bytes. Verify all protected values and
counts byte-for-byte before commit. Roll back on any mismatch. Verify GUIDs,
record identities, relationships and representative localized URLs separately.
Do not exclude all post metadata from conversion. A guarded targeted utility
must be reviewed before use. Do not run a second conversion on the current
development database to test this procedure.

## Targeted rollback and full restore

The TASK 005-C private manifest contains the pre-recovery values for the 91
affected development records. A targeted rollback would require separate
approval, verified development identity, a fresh backup, exact current-value
and identity checks, row locks and a single transaction. Verify the result
before committing. Do not restore unrelated tables or metadata. Stop if the
current values have changed.

A full restore is a different operation. Prefer a newly approved isolated
target and verify backup integrity, schema inventory, media and Bogo values
before exposing it. Never silently overwrite a volume. Container removal,
volume removal, restoration and resource cleanup require explicit OWNER
approval. Review commands statically before any separately approved execution.

## Operational safeguards

Keep documentation generation separate from shell execution. Use structured
file-writing APIs or non-expanding generation methods. Never automatically
execute commands copied from documentation. Require explicit OWNER approval
for destructive operations. Stop immediately after unexpected execution,
verify affected resources and report evidence before proposing recovery.
Never rely on Docker rejecting a destructive command.
