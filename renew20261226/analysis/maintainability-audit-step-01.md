# TOP maintainability audit — STEP 01

## Scope and baseline

Audit only. No HTML, PHP, SCSS, JavaScript or compiled CSS was changed. No cleanup is approved by this report.

- PR [#66](https://github.com/hayuka/TUOUGM/pull/66) is open, mergeable and in Draft. GitHub and local HEAD both reported `9e750d738da454cc54cd02b42e8f7261e3019861` on `feature/phase-d-step-03-static-top`.
- Tracked files were clean at the start. Existing untracked `matereal/`, `package-lock.json`, two `renew20261226/TUOUGM_TOP_*.png` files and `themes/twentytwentyfive/` were left alone.
- Baselines are in [step-01-baseline](step-01-baseline/), with `ja-1440.jpg`, `ja-390.jpg`, `ja-320.jpg` and corresponding `en-*.jpg`. Captured in muted Chrome from the loopback static preview with images loaded. These are full-page captures, so fixed UI appears at the capture viewport position.
- The preview has one Japanese HTML document. The EN captures set `html.lang=en` to exercise the English CSS variant, including the social banner. They do not verify translated copy or a separate English page. The EN navigation currently points to the published site.
- At all six width/language combinations, no page overflow, broken image or console/page error was observed. At all three widths, the library, album selection, play-state preview and authenticated MEMBERS preview ran without page errors. Mobile menu open/Escape and scroll unlock passed at 390 and 320. No-JavaScript mobile menu and reduced-motion desktop parallax fallback were also checked. These checks do not establish WordPress or Swup integration.

## File inventory

Paths below are relative to `renew20261226/static-site/`.

| File | Responsibility |
| --- | --- |
| `index.html:1–289` | Static document, sections, navigation, player preview and footer |
| `scss/style.scss:1–9` | Dart Sass entry, ordered `@use` modules |
| `scss/_variables.scss:1–5` | Sass widths and section spacing |
| `scss/_theme.scss:1–22` | Semantic colors, typography and image properties |
| `scss/_base.scss:1–19` | Reset, links, focus and global motion preference |
| `scss/_layout.scss:1–9` | Container, section spacing and alignment |
| `scss/_typography.scss:1–6` | Body, headings and text links |
| `scss/_components.scss:1–9` | Buttons, thumbnail and play marker |
| `scss/_header.scss:1–62` | Responsive header, no-script menu and scroll states |
| `scss/_footer.scss:1–24` | Footer grid, Saira logo text and responsive layout |
| `scss/_player.scss:1–123` | Fixed player, library, responsive states and motion |
| `scss/_home.scss:1–217` | Section layouts, artwork, carousel and mobile alignment |
| `js/site.js:1–352` | Preview player, library sizing, menu, header and parallax state |
| `css/style.css` | Generated output of the Sass entry; do not edit by hand |

## A — Safe cleanup

Risk ratings describe the proposed change after approval. Each proposal must preserve computed styles in the baseline states.

| Finding and location | Current behavior and proposed correction | Risk and impact |
| --- | --- | --- |
| A1 · `scss/_home.scss:44, 92–93, 134–135` | Channel links share a base with social links, then override size, weight and metadata color later. Keep shared border/padding, move channel-specific values into one channel definition. | Low · same appearance |
| A2 · `scss/_home.scss:55–59, 156–169` | SINGLE and VIDEO share mobile scrolling but repeat scroll properties for SINGLE. Consolidate the shared scroll container properties while retaining separate card sizing and selectors. SINGLE is a list and VIDEO uses articles. | Low · same snapping and keyboard scrolling |
| A3 · `scss/_header.scss:11–26, 40–42, 56–58` | Three width-below-50rem blocks split mobile header rules. Group them in one media block without changing cascade order against desktop rules. Preserve `.js`, `.is-open` and no-script selectors. | Low · same menu behavior |
| A4 · `scss/_home.scss:139–149, 209–217`; `scss/_layout.scss:7–9`; `scss/_footer.scss:16–20` | The 48rem, 47.99rem and 48.01rem boundaries differ. Record the exact 768px overlap and tiny gap before consolidation. Group only equivalent queries; changing boundary values requires separate visual review. Header intentionally uses 50rem. | Low for grouping · no breakpoint change |
| A5 · `scss/_base.scss:17–19`, `scss/_header.scss:53–61`, `scss/_player.scss:120–123` | Global reduced-motion rules already suppress transitions and animation durations. Some component rules also use `none` and `!important`. Compare computed behavior before removing redundant rules. Preserve the header focus state, animation suppression and instant library state. | Low · motion preference must remain effective |
| A6 · `scss/_components.scss:5`, `scss/_theme.scss:13–14, 20–21` | The static markup and preview script do not use `.button--members` or the members image properties. The button color duplicates the accent today. Check the future integration contract before removing or aliasing these tokens. | Low if confirmed unused · no static appearance change |
| A7 · `scss/_home.scss:98–124, 178–205` | GOODS uses a desktop bleed and gradient, then an absolute mobile picture with its own gradient and text stacking. Keep both behaviors. Group related mobile rules beside the component only if cascade tests remain equal. Do not restore a mobile aspect ratio. | Low · preserve content-driven height and crop |
| A8 · `scss/_home.scss:126–130, 207`; `scss/_base.scss:12–14` | HOW TO uses child image and heading margins while the list owns grid gap. Audit the spacing before moving equivalent spacing into parent layout; image sits inside `picture`. The image margin currently contributes to the picture height. | Low for verified equivalent values · preserve spacing |
| A9 · `scss/_home.scss:140–144`; `scss/_layout.scss:6` | Mobile button centering relies on a list of parent selectors. `align-end` remains flex-end with auto margins on its child. Consider a shared explicit standalone-action class if the structural review adopts one. Keep full-width and paired MEMBERS buttons untouched. | Low for the redundant alignment only · preserve button dimensions and section height |
| A10 · `scss/_theme.scss:9–14`, `scss/_home.scss:85–86, 123` | Repeated red and dark values have different roles. Alias only genuinely shared semantic values; keep distinct status red and border colors where they differ. | Low · preserve exact colors |

## B — Structural improvements

| Finding and location | Current behavior and proposed correction | Risk and impact |
| --- | --- | --- |
| B1 · `index.html:17–25, 32–40, 282–284` | Main and fallback navigation use direct anchors. Consider lists for navigation groups, updating direct-child selectors and keyboard traversal together. Footer navigation is also a group of links. | Medium · preserve layout, focus and menu interaction |
| B2 · `index.html:55–92`; `scss/_player.scss:22–43, 90–98` | `player-main` uses `display: contents` on desktop and becomes a grid on mobile. Several wrappers serve responsive placement. Map the grid and accessibility tree before removing any wrapper. | Medium · player positioning and focus may change |
| B3 · `index.html:258–275` | VIDEO places channel link buttons below the card collection. The wrapper owns spacing and is useful. A future card heading could expose the channel name near each thumbnail, but avoid duplicate accessible names and preserve links. | Medium · semantic change may affect visible layout |
| B4 · `index.html:94–106, 112–115, 202–205` | The featured title is an H2 without a visible section heading; the SOCIAL section has an accessible label. Review heading landmarks and the paired MEMBERS links before adding headings or changing markup. | Medium · avoid changing approved presentation |
| B5 · `index.html:134–143, 217–221, 228–236`; `scss/_layout.scss:6` | Several action links and their spacing use different parent patterns. Consolidate only where parent gap can reproduce existing margins. Keep INFO alignment and section padding separate from text and list spacing. | Medium · verify all section boundaries |

## C — High-risk changes

These are deferred design or integration decisions. No implementation is proposed in STEP 01.

| Finding and location | Current behavior and proposed correction | Risk and impact |
| --- | --- | --- |
| C1 · `js/site.js:90–210`, `scss/_player.scss:48–83, 111–123` | JS creates track buttons, radios and selected states, measures library height and coordinates `has-height-animation` / `is-expanded`. Preserve these hooks and native details behavior. Any restructuring needs separate interaction and reduced-motion tests. | High · player and keyboard behavior |
| C2 · `js/site.js:223–307`, `scss/_header.scss:11–61` | Header uses `is-open`, `menu-open`, `is-hidden`, `is-scrolled` and `--menu-scroll-offset`. Scroll locking and no-script fallback depend on the DOM. Preserve `aria-expanded`, Escape, focus and breakpoint behavior. | High · navigation and scroll restoration |
| C3 · `js/site.js:316–350`, `scss/_home.scss:63–69` | `has-parallax` and three inline properties control movement and fade. The mask is the reduced-motion fallback. Do not remove apparently unused rules from a static search. Test scroll boundaries and motion preference before changes. | High · continuous background appearance |
| C4 · `js/site.js:309–314`, `index.html:2, 24, 190–206`; `scss/_home.scss:41–42` | Authenticated MEMBERS is a cloned template controlled by a query parameter. Language switching is only a link and a banner CSS variant in this preview. WordPress, Bogo, Swup and real authorization are outside this static audit. Preserve integration hooks pending separate review. | High · localization and authentication |

## Iteration-specific CSS inventory

The following rules were reviewed against the current source and the associated revision history. Values describe the current implementation.

| Area | Current rules and revision context |
| --- | --- |
| HEADER | `_header.scss:11–26, 28–37, 39–61` · 50rem breakpoint, full-height opaque panel, no-script details, fixed toggle, scroll lock and desktop fade. Revisions `69cdfa8`, `d3cef8e`, `e78febd`, `215c9d6`. |
| VIDEO | `_home.scss:131–135, 156–170` · four-column grid, two-column links, shared mobile snap behavior and mobile full-width links. Revisions `fffacfb`, `83c7868`. |
| GOODS | `_home.scss:98–124, 178–205` · desktop bleed, cover crop and left fade, mobile absolute image and top/bottom gradients with no reserved row. Revisions `cc8de04`, `f8f2950`, `5c80385`. |
| INFO | `_home.scss:94–97, 177` and `_layout.scss:6` · responsive row grid and end-aligned action wrapper; mobile centering now overrides the action alignment. |
| HOW TO | `_home.scss:126–130, 207` · three-column list, image spacing and mobile single column. Check image wrapper spacing before consolidation. |
| FOOTER | `_footer.scss:1–24` · Saira 700 font, logo size, 360px adjustment and mobile grid. Revisions `7ccba6f`, `8fef257`. |
| MOBILE BUTTONS | `_home.scss:140–144` · targeted standalone buttons use fit-content and auto inline margins. Revision `9e750d7`. Full-width and paired controls are intentionally excluded. |
| PLAYER / EDITORIAL | `_player.scss:5–123`, `_home.scss:63–69` · dynamic height, selected states, fixed controls, parallax and reduced-motion fallback. Retain until integration testing. |

## Recommended order

1. Obtain OWNER approval for STEP 02. Capture the same baseline after each change.
2. Start with A1–A3 and verified duplicate declarations. Preserve the exact cascade and media boundaries.
3. Review A4–A10 individually. Compare computed styles, section heights, focus, scroll snapping and reduced motion at 1440, 390, 320 and breakpoint edges.
4. Review B separately with keyboard and accessibility checks. Keep HTML changes small and update dependent selectors together.
5. Defer C to an explicitly approved integration task with WordPress and browser regression coverage.

No merge, deployment or implementation cleanup has been performed.
