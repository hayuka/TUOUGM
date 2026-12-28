# TOP maintainability — STEP 02

## Scope

The [STEP 01 audit](maintainability-audit-step-01.md) is the baseline. The approved design and HTML, JavaScript and PHP are unchanged. Phase 1 and Phase 2 are separate commits. STEP 03 remains pending OWNER approval.

## Phase 1

Commit `ac7c4b2` consolidates A1–A3.

| Audit item | Change |
| --- | --- |
| A1 | In `static-site/scss/_home.scss`, keep the shared social/channel flex, border and padding rules. Move social typography to `.social-links a`. Keep channel typography in `.channel-link` and consolidate its small-label display, size and color. Remove the superseded muted label color. |
| A2 | In `_home.scss`, keep shared mobile width, padding and gap on `.singles-list, .video-grid`. Apply the mobile flex and scroll settings to `.video-grid`, which needs them. SINGLE already has these settings at its base rule. Card sizing, snapping and scrollbar rules remain intact. |
| A3 | In `static-site/scss/_header.scss`, group the below-50rem logo, no-script toggle and scrolled-background rules in the existing mobile query. Remove the global scrolled background that was overridden on both sides of the breakpoint. Desktop visibility and focus rules remain separate. |

## Phase 2

| Audit item | Decision |
| --- | --- |
| A4 | No breakpoint changes. The 47.99rem, 48rem and 48.01rem rules have distinct boundaries. Combining them across modules would change precedence or require extra coupling. |
| A5 | Retain reduced-motion rules. The global duration override and component-level `transition: none` have different computed transition properties. The player also needs its animation fallback. |
| A7 | Remove mobile `.culture-art img` inset and max-width overrides. The base top/bottom/left inset and explicit mobile width already fill the section. Keep the mobile stacking order, gradient and content-driven height. |
| A8 | Move the HOW TO image's bottom margin from the image to its `picture` parent. The computed picture/image margins change ownership while section and element bounds remain equal in the tested layouts. |
| A10 | Keep separate semantic color tokens. The current equal values serve different roles, and aliasing them would couple future changes. |

A6, A9, B1–B5 and C1–C4 remain deferred. No MEMBERS tokens, standalone-action structure, markup or integration hooks were changed.

## Verification

- Dart Sass compiled `scss/style.scss` to `css/style.css` without manual edits. `git diff --check` passed for each phase.
- Compared the original `9e750d7` CSS with each phase in muted Chrome using the same local HTML and assets. Compared element bounds, layout, typography, colors, image fit/position, gradients, pseudo-elements, snapping and responsive styles at 320, 390, 767, 768, 769, 799, 800, 801, 1023, 1024, 1025 and 1440px.
- The final comparison found no unexpected differences. Phase 2 explicitly allowed the moved HOW TO margin and the removed mobile GOODS max-width constraint. An initial Phase 1 run reported three transient computed auto-margin differences with identical bounds. Rechecking those states returned no differences.
- Initial, scrolled, expanded library, authenticated preview, no-script and reduced-motion states were checked at the main widths. Mobile menu open/Escape restored focus, scroll position and unlocked the page. SINGLE and VIDEO snapped to the last card at the same position as the baseline.
- Separate checks with transitions enabled confirmed equal keyboard focus, transition durations and reduced-motion behavior. INFO, HOW TO and GOODS section heights and button sizes matched at 1440, 390 and 320px.
- The EN check sets the document language in the static preview. It exercises language-dependent CSS, including the social banner. There is no independently translated EN document in this preview.

The [STEP 01 captures](step-01-baseline/) remain the visual reference. The comparison freezes animation for computed-style checks and tests live interactions separately. WordPress, Bogo and Swup integration remain outside this static preview.
