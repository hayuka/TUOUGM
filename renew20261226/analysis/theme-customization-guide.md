# Album-era visual customization guide

## Model

Edit the small set of values in `_theme.scss` and compile `style.scss` once. `_theme.scss` emits semantic CSS custom properties at `:root`. Component styles use those properties. Sass variables in `_variables.scss` hold stable layout values used at compile time, including container limits, spacing and breakpoints. Keep them fixed unless a layout review calls for changes.

This model supports one approved visual identity per release. It does not provide a visitor-facing theme switcher or multiple album bundles. The body font remains Noto by default. Heading typography and approved artwork can change with the album era.

## Token impact matrix

Values beyond the approved primary background and provisional text/red palette are starting proposals. Review contrast and visual fit before approval.

| Custom property | Initial value or source | Role and affected components |
| --- | --- | --- |
| `--page-bg` | `#111111` | Main background, page shell and section gaps |
| `--surface-bg` | `#181818` | Player, library, dialogs and card surfaces |
| `--text` | `#F7F7F7` | Body, headings, navigation and controls |
| `--text-muted` | `#B3B3B3` | Secondary copy, timestamps and inactive labels |
| `--text-meta` | `#B5CDD7` | Categories and release metadata |
| `--border` | `#404040` | List separators, outlined buttons, player and cards |
| `--link` | `#F7F7F7` | Ordinary text links and navigation |
| `--accent` | `#C42E23` | Selected visual indicators and video controls |
| `--nav-active` | `#C42E23` | Active navigation indicator and language state |
| `--button-bg` | `#F7F7F7` | Filled primary actions, including release and purchase |
| `--button-text` | `#111111` | Text and icons on filled primary actions |
| `--members-button-bg` | `#C42E23` | Designated MEMBERS action |
| `--members-button-text` | `#F7F7F7` | Text and icons on the MEMBERS action |
| `--focus-ring` | `#F7F7F7` | Visible keyboard focus across controls |
| `--heading-font` | Noto Sans JP, sans-serif fallback | Section and card headings pending font approval |
| `--heading-weight` | `500` | Section heading weight pending visual review |
| `--heading-tracking` | `normal` | Section heading letter spacing pending review |
| `--editorial-image` | Approved background asset | Continuous ABOUT, HISTORY and MEMBERS background |
| `--members-image-desktop` | Approved desktop asset | MEMBERS desktop background where a separate image is needed |
| `--members-image-mobile` | Approved mobile asset | MEMBERS mobile background where a separate image is needed |

Use role-specific values even when colors match. Check text against its actual surface, including artwork overlays. Check button foregrounds against their own backgrounds and border/focus visibility against adjacent surfaces. Use red mainly for active navigation and the designated MEMBERS action. Ordinary links retain the normal text color. If red text lacks contrast, retain the red indicator and use a readable text color or approve a lighter red.

## Updating an album era

1. Review the token matrix and change only the roles required by the new visual direction. Keep container width, breakpoints, spacing, grid rules, body font and control geometry stable unless separately approved.
2. Prepare approved desktop and mobile artwork at appropriate dimensions. Replace hero `picture` sources and update editorial and MEMBERS image values as needed. Keep meaningful alt text and dimensions aligned with each asset. Do not place audio binaries in the theme.
3. Replace decorative lettering with approved artwork when needed. Retain the real heading in HTML. Update heading font, weight and tracking together, checking Japanese and English rendering.
4. Compile the single Dart Sass entry point in the static build. Replace the generated CSS together with its referenced assets. Record the build command and output path when implementation is approved.
5. During later WordPress deployment, version the enqueued CSS by release or content hash. Use the approved cache invalidation process if a CDN or page cache still serves old URLs. Do not purge production caches in this design step.
6. Review 1920 and 390 px references plus intermediate widths. Check contrast, keyboard focus, image crops, long titles, member states, player controls, modal fit and reduced-motion behavior. Verify Core playback and authorization contracts during integration.
