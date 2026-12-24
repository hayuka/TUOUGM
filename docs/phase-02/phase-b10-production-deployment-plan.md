# Phase B-10-R2 — Non-SSH production deployment and rollback

## Authorization and prerequisites

This is a plan, not permission to deploy. Do not run a workflow, upload files or activate Core without explicit OWNER approval for the reviewed SHA and exact transfer. Production-specific `index.html` must be preserved. Do not replace the entire theme.

1. Confirm the live target in WordPress Site Health and the hosting panel. Record PHP, WordPress, database version, active theme and plugin order. Verify plugin ZIP upload and explicit FTPS with protected data connections.
2. Immediately before deployment, export the complete production database through phpMyAdmin or the verified hosting backup facility. Back up the active theme, wp-config.php and relevant server configuration privately through authorized access. Keep credentials and configuration outside Git and the web root. Verify archive readability, SQL table coverage, timestamps, sizes and SHA-256. Confirm recovery access.
3. Compare live theme hashes with the preflight manifest. Verify the release ZIP checksum and the absence of an existing Core plugin. Stop if any file differs or backup evidence is incomplete. Record existing activation order and permalink settings privately.

## Staged deployment after approval

1. Upload the approved Core ZIP through Plugins → Add New → Upload Plugin. Install without activating. Verify existing pages and confirm the plugin remains inactive.
2. Transfer only the six theme paths in the preflight manifest through authorized FTPS. Upload the three new includes first. Coordinate the remaining files in a controlled window, with functions.php last, to minimize intermediate incompatible states. Verify each transferred SHA-256. If any transfer fails, stop and restore the affected files from the fresh backup.
3. With Core inactive, verify the integrated theme's Legacy path, Japanese and English pages, login screen and REST endpoints. Preserve all other files, including index.html and uploads. Do not flush rewrites.
4. Activate Core in WordPress administration. Verify all seven ownership domains through the established safe verification method and check for duplicate registrations or PHP errors. Stop and deactivate if ownership fails.
5. Verify desktop/mobile pages, language switching, public REST schemas and cache headers, Track Detail, authorized membership behavior, audio Range delivery and muted playback through Swup. Do not create accounts or drafts. Check plugin order and data fingerprints against the backup; the active-plugin option change is expected. Do not clear caches without separate approval.
6. Obtain OWNER acceptance and monitor. Physical iOS background automatic-next remains a previously deferred limitation.

## Exact rollback manifest

Use the preflight report's snapshot hashes only after confirming them against the fresh pre-deployment backup. Restore the three original files `functions.php`, `page-members.php`, and `page-request-access.php` to their recorded hashes. The three newly introduced files are `inc/content-legacy.php`, `inc/membership-legacy.php`, and `inc/routing-legacy.php`; remove only these newly introduced files if source rollback is needed and OWNER approves removal. Preserve all other files. The newly installed Core directory may remain inactive; remove it only with separate approval after verifying it did not exist before deployment.

**Level 1:** Deactivate Core in WordPress administration. Verify Legacy ownership, pages, REST and original plugin order. No database restore is required.

**Level 2:** If the integrated theme fails, deactivate Core and restore the three original files via FTPS from the fresh backup. Verify their hashes and the original theme behavior. Reconcile the plugin activation state through WordPress. Do not restore unrelated files or database tables.

**Emergency:** If administration is unavailable, an authorized operator may temporarily rename the newly installed Core directory through FTPS after OWNER approval. Verify access and Legacy behavior. If the theme caused the failure, restore the exact three files from backup. Reconcile plugin state in administration once available. Full database restore requires separate OWNER approval.

## Future deployment architecture

The existing GitHub Actions workflow is unchanged. It uploads the entire theme and would overwrite the production-specific index.html, so do not run it for this release. A future independently approved theme workflow should apply a reviewed per-file manifest and retain rollback hashes. A separate Core workflow should validate the runtime-only ZIP and checksum and require independent activation approval. Neither should implicitly deploy the other. Any future Dry Run requires explicit authorization and the exact reviewed SHA.
