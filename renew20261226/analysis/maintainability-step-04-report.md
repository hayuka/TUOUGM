# TOP maintainability — STEP 04

## Decision

**GO for a separately authorized WordPress integration test.** The static preview passed the measured regression checks. This is not approval to integrate, merge or deploy.

## Baseline and method

- STEP 02 reference `a3dd6fe2d90b71576eb26611aee58d5571279293` and STEP 03 HEAD `d11f58d2af3ffa3e456e22ce65526f3bce37640e`. The STEP 03 report records the intervening changes.
- Compared the STEP 02 HTML/CSS with the current preview in muted Chrome on loopback, using the same local assets and JavaScript. Compared visible element bounds, typography, colors, image fit/position, backgrounds and scrolling properties. The layout comparison used reduced motion to stabilize rendering.
- Compared full-page screenshots at 1440, 390 and 320px for both language CSS variants. Pixel differences were present in some captures, but no RGB channel difference exceeded 20 on a 0–255 scale. These captures are not pixel-identical.
- EN sets `html.lang=en` in the same document. It exercises the CSS variant, including the social banner, and does not establish translated content or independent EN routing.

## Test matrix

| Coverage | Result |
| --- | --- |
| 1440, 1024, 801, 800, 799, 769, 768, 767, 390, 320px | JP and EN CSS variants matched measured section, heading, image, navigation, action, carousel and footer geometry/styles. No page overflow or broken images found. |
| Guest and authenticated preview | Both variants at 1440, 390 and 320px matched STEP 02. Status data is synthetic. |
| Mobile menu | Open, Tab/Shift+Tab, Escape, focus and scroll restoration, and closing on desktop resize passed. HOME navigation also closed the menu. |
| Desktop and no-script navigation | Desktop keyboard focus order passed. No-script menu checked at 320, 390 and 799px, desktop navigation at 800 and 1440px. |
| SINGLE and VIDEO | Scroll and snap checked where content overflowed. Mobile keyboard scrolling passed. |
| Actions and links | Button geometry matched the baseline. Active-document link destinations, labels and accessible names matched. External destination availability was not tested. |
| Motion and player preview | Normal and reduced-motion interactions passed across the width matrix. Visual Play/Pause, library expansion, album and track selection, and collapse passed. No audio engine is present. |
| Build checks | Sass output matched the committed CSS. `node --check`, `docker compose config --quiet` and `git diff --check` passed. |

## Remaining maintainability findings

| Risk | Location | Assessment |
| --- | --- | --- |
| Low | `static-site/scss/_home.scss:140–146` | The mobile standalone-button selector couples alignment to several parent classes. Retain until an integration layout provides a clearer common parent. Paired and full-width actions remain separate. |
| Low | `static-site/scss/_header.scss:13–22` | Mobile link padding also applies to language links. The current-language span needs the separate child rule. Avoid removing it without keyboard and spacing checks. |
| Medium | `static-site/scss/_home.scss:137–151, 211–217`, `_header.scss:13, 45` | Section and header boundaries differ intentionally. Recheck widths near 48rem and 50rem when integrating real content. |
| Medium | `static-site/scss/_player.scss:32–37, 86–112`, `js/site.js:155–215` | Responsive placement, `display: contents` and measured library height depend on the player DOM. Preserve hooks and verify accessibility and resizing in the integrated theme. |
| Low | `static-site/scss/_base.scss:17–19`, `_player.scss:120–122` | Global motion durations and component transition removal overlap. They have different computed effects. Keep until tested across target browsers. |
| Medium | `static-site/scss/_home.scss:79–90`, `index.html:195–210` | The MEMBERS grid accommodates preview-only status and hidden actions. Real authentication markup and visibility need integration tests. |

No confirmed regression required an implementation change. Intentional dynamic selectors and responsive overrides remain in place.

## Integration readiness

| Dependency | Status | Required follow-up |
| --- | --- | --- |
| HTML landmarks, navigation, buttons | Static-preview verified only | Check rendered WordPress markup and keyboard navigation. |
| WordPress templates and asset URLs | Requires WordPress integration test | Verify template hooks, enqueued assets, uploads and URL resolution. |
| Bogo and English content | Requires WordPress integration test | Verify actual translated pages, language links and missing translations. |
| Swup lifecycle and carousel initialization | Requires WordPress integration test | Check navigation, history, repeated initialization and scroll position. |
| Membership and authentication | Static-preview verified only | Test existing guest and authorized sessions, CTA destinations and access decisions. |
| Player playback continuity | Deferred | Verify the real audio element, controls, playback and navigation continuity. |
| Physical devices and production | Deferred | Test after separately approved integration. |

## Regressions and next steps

No confirmed regression was found. Two initial interaction assertions selected an offscreen carousel or the hidden desktop HOME link. Focused baseline checks and corrected assertions passed.

With OWNER approval, first map the approved markup to existing WordPress hooks, then test actual JP/EN pages, authentication, Swup transitions and player continuity in the official local environment. Recheck the responsive matrix and keyboard behavior before requesting release approval.
