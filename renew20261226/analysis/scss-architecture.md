# SCSS architecture

## Proposed structure

Use Dart Sass with `@use` and, only when a shared public API is needed, `@forward`. Keep the files flat. This is a design proposal; no SCSS or build setup is created in STEP 02.

| File | Responsibility |
| --- | --- |
| `style.scss` | Entry point, loads CSS-emitting modules in cascade order |
| `_variables.scss` | Stable container, spacing, breakpoint and geometry values |
| `_theme.scss` | Album-era values and the corresponding `:root` custom properties |
| `_base.scss` | Reset, box sizing, document defaults and focus baseline |
| `_layout.scss` | Container, section padding and grid patterns |
| `_typography.scss` | Body text, headings and text styles |
| `_components.scss` | Buttons, links, cards, modal and accordion foundations |
| `_header.scss`, `_footer.scss` | Site navigation and footer |
| `_player.scss` | Persistent player, library and responsive controls |
| `_home.scss` | Distinctive TOP sections and their artwork layouts |
| `_music.scss`, `_archives.scss`, `_members.scss` | Music, archive and membership presentation |
| `_pages.scss` | Remaining page-specific presentation, including APPS when its scope is approved |

Load theme tokens before component styles, then base, layout, typography, shared components, site chrome, player and page styles. Each module explicitly `@use`s the stable values it needs. Avoid global Sass imports, deep nesting and selectors that depend on page IDs. Use class selectors with at most one or two levels of nesting. Add a page partial only for a genuine page responsibility.

## Layout and spacing

Use a centered container at `width: 90%`, `max-width: 1440px` and `margin-inline: auto`. At 1920 px this yields 1440 px and 240 px side gutters. At 390 px it yields 351 px and 19.5 px gutters, consistent with the reference's approximately 20 px gutters. Full-bleed hero artwork and section backgrounds sit outside this container.

Apply a shared `.section` class with vertical padding inside ordinary sections. Start with 96 px desktop and 48 px mobile padding as proposals, then compare against the references. Use 8 px increments where suitable. Use `.section--hero` or a specific section class only for a genuine exception. Components own their internal gaps. Avoid inter-section margins and spacing utilities so hiding a section leaves no gap. ABOUT, HISTORY and MEMBERS may share a continuous background while retaining independent section padding.

## Values and output

Use Sass values for structural calculations and media queries. Use CSS custom properties for semantic colors and heading appearance, sourced from `_theme.scss`. Sass interpolation is needed when emitting Sass values into custom properties. Components consume the properties instead of repeating palette literals. No runtime theme switcher or separate album bundles are planned.

The future static build compiles one `style.scss` entry to one CSS file with Dart Sass. Record the actual input/output paths and build command when the static build is approved. Later WordPress integration should enqueue that compiled file with a release version or content hash. Keep source maps development-only if they disclose local paths.

See [responsive rules](responsive-rules.md), [component specification](component-specification.md) and the [customization guide](theme-customization-guide.md).
