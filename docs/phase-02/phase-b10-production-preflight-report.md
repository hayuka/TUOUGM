# Phase B-10-R2 — Shared hosting production preflight

## Status and evidence

Preparation only. The supplied snapshot is not a live production inspection. No deployment, activation, workflow, database restore or production write was performed. Approved application commit: `b8ada675f59ef0eac458e8d52d9b471e98f3d260`. Core 0.7.0, Ownership Contract 1.0.

OWNER confirmed WordPress 7.2, PHP 8.3.38, MySQL 8.0.44, mysqli with mysqlnd 8.3.38, WordPress plugin ZIP upload available and SSH unavailable. These meet Core's WordPress 7.1.5 and PHP 8.3 minimums. The public HTML previously advertised WordPress 7.2, but does not independently establish the PHP or database runtime. Reconfirm Site Health and hosting settings before deployment.

## Backup protection and inspection

The supplied directory was not tracked, staged or present in reachable Git history. Its three file blobs were also checked against all reachable Git objects and the index. A repository-local exclusion was added. The original was preserved. A private copy outside the repository was verified against the originals by size and SHA-256, with restricted directory and file permissions. Private checksums are stored alongside the copy. Three files total 1,470,444,893 bytes.

The WPress archive was structurally scanned through its terminal record. It contains 6,133 entries, including 281 active-theme files, 4,404 plugin entries and 1,069 upload entries. It is an All-in-One WP Migration content export, not a complete server image. WordPress core, wp-config.php and the exporting All-in-One WP Migration plugin are absent. The third supplied file is macOS Desktop Services Store metadata, not a configuration backup. No SQL was imported and no archive paths were executed.

The separate SQL export parsed successfully with 19 table definitions and a consistent table prefix. The embedded WPress SQL also parsed with 19 tables. All non-options rows matched as multisets after normalizing the migration prefix. The embedded export clears theme and active-plugin values and changes runtime/migration options. Use the separate SQL for the original activation order and theme settings. This is structural verification, not a successful database restore test.

The SQL contains 94 _locale and 94 _original_post records, 1,444 ACF field references, six ACF field groups and 40 ACF field definitions. All 247 attachment file references resolve to entries in the archive; all 67 numeric track_audio references resolve to attachment records. This does not prove decoding or playback of every media file. The permalink pattern is `/%postname%/`; rewrite data matched across exports. No persistent data was restored.

## Dependencies

The SQL selects `TUOUGM5pjax` as both theme and template. It lists 13 active plugins in order. Twelve active entry points are present in the archive; the exporting All-in-One WP Migration entry is omitted. No Core directory was present. Preserve all existing plugin files and the original order. The separate SQL is the source of that order.

| Component | Snapshot version | Assessment |
| --- | --- | --- |
| ACF | 6.8.12 | Active; required field API available in the existing installation. |
| Bogo | 3.9.3 | Active; routing adapters retain the existing integration. |
| Contact Form 7 | 6.2.6 | Active; declared PHP 8.3 / WordPress 7.1 minimums are met. |
| CPT Permalinks | 3.6.0 | Active; declared PHP 8.2 / WordPress 6.9 minimums are met. |
| AI SEO Assistant | 0.1.0 | Active; preserve existing custom plugin. |
| Other active plugins | Autoptimize 3.1.17, Classic Editor 1.7.0, Duplicate Page 4.5.9, Site Kit 1.194.0, Intuitive Custom Post Order 3.2.0, Post Views Counter 1.8.2, WP Mail SMTP 4.10.5 | Preserve configuration and ordering. |
| All-in-One WP Migration | Not included in its own export | Active in SQL; verify installed version and preserve the live installation. |
| WP Multibyte Patch | 2.9.4 | Present but not in the active list. |

Declared minimums are not a full compatibility test. The Core ZIP's isolated standard WordPress upload passed previously with all 17 files matching. Live authenticated behavior and production plugin interactions remain unverified.

## Source comparison and deployment boundary

The snapshot's active theme was compared byte-for-byte with the approved Git tree and pre-Core Git baseline. 271 files already match the approved target. Three existing files match the pre-Core baseline exactly; three new legacy includes are absent. The snapshot's `index.html` differs from Git and must be preserved. Six additional .DS_Store files are outside deployment scope. Do not use the whole-theme workflow: it would overwrite the differing index.html.

The exact proposed theme manifest follows. Paths are relative to `themes/TUOUGM5pjax/`. The old hashes are snapshot hashes. Recheck live hashes before any transfer.

| Path | Snapshot SHA-256 | Approved SHA-256 |
| --- | --- | --- |
| inc/content-legacy.php | absent | 47f994efde7b22a4262620ac3b6cb58d798bea1fe2a0457249b33ac3a9b257f0 |
| inc/membership-legacy.php | absent | f692b45ef07ccf90e0cf3d3ec8bfb4a5a4927e17a1b30247e884c5a205a84de2 |
| inc/routing-legacy.php | absent | 7ec3d7bc5ea84932bd5424a59791db24aa1859ca71206ec486d08f4736ba0f16 |
| page-members.php | 375b1d7600d6c1d926ec2b0279736094d0b0431a12cbf266ea37ea3908d0a74c | 22dc602aae9b7d521dbb7ccf4993b8321bb07c54dd9dcf9f9baa061f94a56bcd |
| page-request-access.php | 846a41104585f7b0c2fe957ab626710fa3f6a5168d34c0df5fa66627b69fa6d6 | f85050fae7b0ed2f7eff18c837d78f504a65ef6587df98bc85d394e59638d204 |
| functions.php | 553008e8bc5b66c2897f54e16f942b5b3680bbe3ccab5c69ec38df5ff4d1a139 | 1a7458d04591d6e0311059cb586ac9e388e048696020440548b05308b72f0b41 |

The only new plugin is the approved `tuougm-core-0.7.0.zip`, 23,306 bytes, SHA-256 `de01a9597ef3fea0e8cd7f2862ffffe22d20395761c347a7645d1bb6e7d81f2c`. All 17 runtime members were rechecked against the private manifest and approved Git blobs. The ZIP excludes tests and development artifacts.

## Remaining OWNER gates

- Confirm a private, readable backup of wp-config.php and relevant server configuration exists. They are not in the WPress export. Keep configuration values private. Confirm backup access for the omitted migration plugin if full site recovery is required.
- Immediately before deployment, take fresh consistent database and affected-file/configuration backups. Confirm FTPS access and live hashes match the manifest, including the preserved production-specific file. Stop on any difference.
- Obtain explicit approval for the exact SHA, selective FTPS transfer and Core activation. The existing whole-theme workflow is unsuitable for this snapshot without further reconciliation. No workflow was run.

## Core package file manifest

Install the ZIP as one inactive plugin. The runtime paths and SHA-256 values are listed below. Rollback leaves the plugin inactive or removes only these newly installed files after separate approval.

| Runtime path | SHA-256 |
| --- | --- |
| tuougm-core/includes/admin-compat.php | db315428c1d5d68519fd6d38fd7fa7f21b503f718697a145f38ff1dbc58c5f8e |
| tuougm-core/includes/admin.php | cacfa8bbbcfddc9ea8da41dd727450171f0653311315e7d8b7aed7c1df56170b |
| tuougm-core/includes/api.php | e6157992f6cc3f52a679e1caacbf6f4c1837011baace0ec6983ecec2bcdadf86 |
| tuougm-core/includes/content-compat.php | 2be586793bdfed355e571c17b13401f815c658417311596ca80b7f5c6c8e634f |
| tuougm-core/includes/content.php | 96ecad742cb0a8bf2ae2acbbbc86daa2b161bb9072e57c75a053c969ad7dc76f |
| tuougm-core/includes/membership-compat.php | e9e982aae88fcbf275429e3e86560db7cdd874707f902714ce7facb30a20d2e2 |
| tuougm-core/includes/membership.php | a94f1df937d6887d26778ef4f67bc52cd61a126ed66ea766dae3e866aa3035c9 |
| tuougm-core/includes/music-compat.php | d9f96a3fb1dec1238580e5338553eb8348c239d9ffc940bf3c5dfcf7e3d004bd |
| tuougm-core/includes/music.php | 9954aff699b0b61e11e54a6530507d561c3f943ab4ee08ad3ce601d0af4a74b0 |
| tuougm-core/includes/ownership.php | 0c3571b8b3769107bafef0dfa41c7604e39eec5e7732944b10e8f753815e336e |
| tuougm-core/includes/rest-compat.php | 63115fc8e8192812840f3c1e72a00edb400ea425e8d6e0eb685b46b41d072fb7 |
| tuougm-core/includes/rest.php | 87ed045f4ad9ab903199dc4fe1a71fd32d4c95690af3c62b3e985ed9241b2d4a |
| tuougm-core/includes/routing-compat.php | bc39852dbbe9e978318ce78c8c81d3404eeff2941d52c1c0b30d637c52f6e522 |
| tuougm-core/includes/routing.php | a8986c307eccce32398348b0871230c149152de4ef3ad76751dbfd1c953d8bbf |
| tuougm-core/includes/shortcodes-compat.php | 50e925d719a6d0d728287e6574d459d62c0bd8b8efbf91fa74f0e019bace8360 |
| tuougm-core/includes/shortcodes.php | d52501c2ac340b0629aad9ad4134a19d51211fb20e9649cedc7496b6cff6aa82 |
| tuougm-core/tuougm-core.php | 57b454ce31b4412fe3e104624ca84493572be49b4913fbebf53f6f0fd915a6b1 |
