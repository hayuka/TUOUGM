# Component specification

The class names below are proposals for readable static HTML and later WordPress templates. Keep markup shallow. Use native elements first and avoid a general-purpose component framework.

| Purpose | Semantic structure and proposed classes | Shared styling and responsive behavior |
| --- | --- | --- |
| Site shell | `header.site-header` with linked logo image and `nav.site-nav`; `footer.site-footer` with labeled navigation groups | Container and link styles. Logo appears on desktop and mobile. Desktop header reveals on upward scroll; mobile header scrolls away and `.menu-toggle` stays fixed. |
| Page and sections | `main`, `section.section`, `.container`, `h2.section-title` with optional description and link | Shared width, spacing and typography. Hero provides the page H1. Full-width backgrounds remain outside the container. |
| Actions | `a.button` for navigation, `button.button` for actions, `.button--primary` and `.button--members` variants, `.text-link` for inline links | Shared focus and semantic colors. Use actual links for destinations and buttons for playback or disclosure. |
| Grids and cards | `.content-grid`, `.card` with image, heading and link, `.card-list` as a list when appropriate | Share gaps and image sizing. Stack or scroll by section; do not impose one card design on every area. |
| Hero | `section.hero` with `h1`, paragraph and responsive `picture` or full-bleed background | Preserve artwork focal points and centered copy. Full-screen intent and different mobile crop. Header overlays the initial view. |
| Featured video and social | `section.featured-video` with image, heading, description and watch control; `nav.social-links` | Two columns for feature, stacked on mobile. Social links wrap separately. Video opens through an accessible control or a real destination. |
| Latest release | `section.latest-release` with artwork, `h3`, metadata, ordered track list and play button; `.singles` list | Desktop cover and details side by side, mobile stacked. Singles use three cards or a horizontal list. Track and album IDs come from Core at integration. |
| About and history | `section.about`, `section.history` with text, artwork and timeline figure | Two columns on desktop, vertical on mobile. Keep editorial background continuous into MEMBERS. History timeline has an accessible text equivalent. |
| Members | `section.members` with H2, artwork, description and `.members-actions` | Two columns on desktop, stacked on mobile. Guest actions and authenticated level/class information are separate states. Existing authorization remains authoritative. |
| Information | `section.information` with `ul.information-list`, category, linked title and archive link | Ruled rows; category moves above title on mobile. Preserve real permalink destinations. |
| Goods and culture | `section.goods-culture` with product list, purchase link and culture figure | Desktop products alongside culture visual. Mobile culture image precedes the three products and purchase action. Keep approved products. |
| Player help and video | `section.player-help` with ordered help cards; `section.video` with figures and channel links | Three help columns and two video columns on desktop, stacked on mobile. APPS remains a distinct content decision. |
| Persistent player | `aside.music-player` with labeled transport buttons, seek control and `.music-library` | Full-width persistent bar, compact mobile controls. Preserve existing player selectors, state and Core API contracts during integration. No new playback engine. |
| Dialog and disclosure | Native `dialog` where supported by the chosen integration, or existing accessible modal markup; `button` with expanded state for accordion | Constrain to viewport, allow internal scrolling, restore focus on close, support Escape. Retain existing Track Detail and video behavior. |
| Footer | `footer.site-footer` with logo, brand text and labeled `nav` groups | Three groups on desktop, wrapped or stacked on mobile. Preserve privacy and social destinations. |

Use `<img alt="">` for decorative artwork and meaningful alt text for informative images. Provide accessible text for distressed lettering and icon-only buttons. Use link text that identifies the destination. Do not use audio files in the new theme. Preserve existing shortcodes, Core interfaces and LEVEL 01–04 / CLASS 01–03 behavior. The dedicated CLASS 03 screen is a removal candidate only; CLASS 03 music access remains.

Distinctive layouts for hero, release, history, members, goods and culture, APPS and player stay local to their sections. APPS placement and content require OWNER confirmation. No new template, selector contract or JavaScript implementation is introduced here.
