# EXT-05 STEP 06 release manifest

Approved source: `a3c6757f8556c00d4fa40f6e016b70090f40fad6`. Previous release baseline: `b8ada675f59ef0eac458e8d52d9b471e98f3d260`.

Packages are private local artifacts under `~/.local/share/tuougm-ext05-release/a3c6757f8556c00d4fa40f6e016b70090f40fad6/`. Theme ZIP entries are relative to the active theme root; extract privately for selective FTPS transfer. No whole-theme upload. Classification is relative to the B-10 baseline and must be checked against fresh live production hashes before any transfer.

| Package | Bytes | SHA-256 |
| --- | ---: | --- |
| tuougm-core-0.8.0.zip | 26179 | 8d8afb8ec90c877e5aa9310311663256edeab539ea1eaeff9fd6b7a3d9d12d74 |
| theme-new.zip | 737 | fc6e400b0c4964ad33329114ff43b3b23c64302180614afbf1f3f90bdaaad960 |
| theme-replacements.zip | 27115 | bc907a9e086ee0bee853f4187127d5e4097d33108e6b8d3d9e2308a434550c2b |

## Core runtime members

| Plugin-relative path | SHA-256 |
| --- | --- |
| includes/admin-compat.php | db315428c1d5d68519fd6d38fd7fa7f21b503f718697a145f38ff1dbc58c5f8e |
| includes/admin.php | cacfa8bbbcfddc9ea8da41dd727450171f0653311315e7d8b7aed7c1df56170b |
| includes/api.php | e6157992f6cc3f52a679e1caacbf6f4c1837011baace0ec6983ecec2bcdadf86 |
| includes/content-compat.php | 2be586793bdfed355e571c17b13401f815c658417311596ca80b7f5c6c8e634f |
| includes/content.php | 96ecad742cb0a8bf2ae2acbbbc86daa2b161bb9072e57c75a053c969ad7dc76f |
| includes/membership-compat.php | e9e982aae88fcbf275429e3e86560db7cdd874707f902714ce7facb30a20d2e2 |
| includes/membership.php | 1432e70c4ea9aa1f1d4b4f2a4bb0e86bb9a3e8430e86edb54962bf03ca9b4fbc |
| includes/music-compat.php | d9f96a3fb1dec1238580e5338553eb8348c239d9ffc940bf3c5dfcf7e3d004bd |
| includes/music.php | 59509e1b1d694d83b01314da26cd55268d48cf363754349312e0d79a2c22540b |
| includes/ownership.php | 4bd674b515a0e025bfde00becd6c19833063c394c082601426109ab3a0a21d04 |
| includes/rest-compat.php | 63115fc8e8192812840f3c1e72a00edb400ea425e8d6e0eb685b46b41d072fb7 |
| includes/rest.php | 3bf64f6c31b1384413aacad8e71972be0c0eec2790ea9169a09d8b875cedf2a4 |
| includes/routing-compat.php | bc39852dbbe9e978318ce78c8c81d3404eeff2941d52c1c0b30d637c52f6e522 |
| includes/routing.php | a8986c307eccce32398348b0871230c149152de4ef3ad76751dbfd1c953d8bbf |
| includes/shortcodes-compat.php | 50e925d719a6d0d728287e6574d459d62c0bd8b8efbf91fa74f0e019bace8360 |
| includes/shortcodes.php | 9c7b317df54270fa612e0542602484bc9a27e2cbebdc0ad278550a9aaf0f1165 |
| tuougm-core.php | 3292ddcc3ed676349f119255b8ad14209d25c8dfa6476af474624778dfc0c865 |

## Selective theme transfer

| Theme-relative path | Action | B-10 source SHA-256 | Release SHA-256 |
| --- | --- | --- | --- |
| functions.php | replace | 1a7458d04591d6e0311059cb586ac9e388e048696020440548b05308b72f0b41 | 2f8e3a9ab61fe0cd4e42b7ba58c898680fbbd99b0d54788efa4d2074addcc11f |
| inc/membership-legacy.php | replace | f692b45ef07ccf90e0cf3d3ec8bfb4a5a4927e17a1b30247e884c5a205a84de2 | 84f7f8628c07a9da2089dbee8551266d27c43ed97d328319c8481b540e70105b |
| inc/music-data.php | replace | 6eda2fb4976fb2d68e055157541ff1270a625813f181e416e3fc0047cd085058 | 92cd22891204fb3489683d36203e9516f9d17f7425c3ed63b9b94887b508a312 |
| inc/music-track-detail.php | replace | abe57253d8fa934faee99443235a8632295d3c79da4800aa853c7762f78ee46c | ec904422a611f61c0be46d6c70d5d772609518c8013e714c502f8b9e2ea3e15d |
| inc/tuougm-track-inserter.php | replace | c5d6c476bf92e4b0b7a2b128edc2b6b5fc8e8b42b31cbf4f081e02904f3dd805 | 4623a5748eef7d2938a6dc7da7cfaeb74e7a0112fe8152c34b9c3bcdc2d25b1b |
| js/audio(5)-track-trigger.js | replace | 60c24d882e93704b63fe032e121ad08e56e75edc0b654516565a773c9062b9ea | f564a00c7a83e86eae874a869fe0cedb2f835d8000d83e6158f361f5c67b67aa |
| js/player-landing.js | new | absent in baseline | 26d5928806739e4f522faeb7601de0b7bf0b83b066a307bb843cce835abdfc48 |
| page-music.php | replace | 0fb142f1d1df185f97c0e4e84602063fc0be3377e985f48b71c3b6170690ffa3 | 97176b970dd236f7573fb8ddcf5559640338a00992166cd795aebb927d1ffc79 |

Exclude `index.html`, uploads, configuration, third-party plugins and all other theme files. A baseline absence is not proof of live absence. Stop if any fresh live hash or existence check differs. Rollback requires fresh original bytes for each replacement, and the prior absence of each new file.
