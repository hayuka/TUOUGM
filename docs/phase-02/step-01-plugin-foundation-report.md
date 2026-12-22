# STEP 01 — TUOUGM Core plugin foundation

## Scope

Core 0.1.0 establishes a passive ownership contract. No application domain
has moved. The current theme retains all registrations, data access, policy,
routes and presentation. STEP 02 has not started.

## Files

- `plugins/tuougm-core/tuougm-core.php` — metadata and compatibility bootstrap.
- `plugins/tuougm-core/includes/ownership.php` — validation and request-local state.
- `plugins/tuougm-core/includes/api.php` — public contract functions.
- `plugins/tuougm-core/tests/ownership-test.php` — standalone CLI fixtures.
- `themes/TUOUGM5pjax/functions.php` — optional contract discovery only.
- This report.

## Runtime requirements

The plugin declares PHP 8.3 and WordPress 7.1.5 as minimum versions. The
bootstrap checks both before loading implementation files and refuses an
incompatible activation. A previously active incompatible plugin stays
passive and reports an admin notice. Public interface name collisions also
prevent initialization.

The OWNER supplied production PHP 8.3.38 and WordPress 7.2. These values were
not independently verified. Development ran PHP 8.3.37 and WordPress 7.1.5.
Validate the production versions and plugin behavior in an approved
representative environment before deployment. WordPress 7.2 was not
runtime-tested in this task.

## Contract and ownership

`tuougm_core_contract(): array` returns `major`, `minor`, `domains` and
`ready`. Contract version 1.0 is independent of plugin version 0.1.0.
Each domain reports implementation status, availability, dependencies and
missing dependencies. The recognized domains are content, music, membership,
rest, shortcodes, admin and routing. Music depends on content and ACF, REST
and shortcodes depend on music and membership, admin depends on membership
and shortcodes, and routing depends on content and music. Bogo remains
optional where the existing implementation provides a fallback.

All domains are unimplemented and none are ready. The theme inspects the
optional compatible contract without claiming any domain. It leaves all
legacy includes and hooks unchanged whether Core is absent or passive.

`tuougm_core_claim(array $domains, int $major, int $min_minor = 0): array`
returns `ok`, `claimed` and `reasons`. It checks the exact major, minimum
minor, claimant identity, recognized domains, implementation and dependency
availability, complete requested dependency closure and legacy declaration
conflicts. It rejects the entire request on failure. Identical requests by
the same theme are idempotent, and a different claimant or set is rejected.
No wrappers or domain hooks are installed in STEP 01. The fixture constructor
is internal and cannot change the production registry.

A later migration must provide real implementations, preflight all legacy
declarations and guarded includes, then install wrappers and bind hooks only
after complete validation. The present theme has no transfer path.

## Verification

- PHP lint passed for the four plugin PHP files and theme functions.
- CLI fixtures passed valid claims, version failures, unknown and unimplemented
  domains, missing dependencies, incomplete closure, conflicts, repeated
  claims, changed claimant and atomic multi-domain rejection. Fixtures do not
  install WordPress hooks or wrappers.
- Development-only activation and deactivation passed. The inactive state was
  restored. WordPress sorts the active plugin list on activation, so its
  original ordering was restored from the verified private backup after
  confirming the exact pre-test configuration fingerprint. No other plugin
  changed activation state.
- Before, active/passive and after checks matched the custom post type,
  taxonomy, shortcode, REST route and selected hook inventories. Ten
  representative Japanese and English routes returned 200 with self
  canonicals. The player payload matched, and both locale detail responses retained
  their status and private no-store headers. Audio returned 206 for a 1,024-byte range.
- Isolated Chrome checks before and during activation passed playback,
  continued playback after Swup navigation, next track, and detail modal
  open, next and close. No browser console or uncaught errors were reported.
- Post, postmeta, usermeta, terms, taxonomy and relationship fingerprints
  matched before and after. Selected configuration, including rewrite rules
  and the original active-plugin list, matched exactly after restoration.
  This covers ACF, audio and relationship, Bogo and membership data stored
  in those tables. Ordinary WordPress cache and transient activity may occur.
- Recent development web-container logs had no PHP fatal, warning, notice or
  parse-error markers. An initial CLI harness lacked HTTP_HOST and produced
  Bogo warnings. Supplying the development host removed those harness warnings.

## Activation and rollback

Activation only enables passive definitions. It creates no tables, content,
rewrite rules, jobs or application registrations. Deactivation has no
uninstall or data deletion behavior. The isolated development plugin is
inactive at the end of testing.

To roll back, deactivate TUOUGM Core if it is active and revert the STEP 01
plugin and theme bridge changes together through the normal reviewed Git
workflow. No application data restoration or rewrite flush is required.
Check the original active-plugin state and order after any test activation.

## Limitations and STEP 02

No production access or deployment occurred. No Docker services were
recreated. Authenticated membership, physical iOS playback, Escape-key
closure, Track head hreflang and full reprovisioning remain deferred.
STEP 02 requires separate PM review and OWNER approval. Its content
registration migration must preserve the existing identifiers, arguments
and rewrite behavior and must provide a complete guarded fallback.
