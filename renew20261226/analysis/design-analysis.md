# Design analysis

## References

| File | Format | Native size | Interpretation |
| --- | --- | --- | --- |
| `TUOUGM_TOP_PC_1920_FINAL.png` | PNG | 1920 × 9296 | Desktop reference |
| `TUOUGM_TOP_SP_390_FINAL.png` | PNG | 780 × 19528 | Mobile reference, apparently 390 CSS px at 2× |

The directory also contains `.DS_Store`. No competing design revision was found. Both references were inspected at overview and section scale. Originals remain untouched.

## Desktop

The full-width hero is followed by the player bar, featured video and social links, LATEST RELEASE and SINGLES, ABOUT, HISTORY, MEMBERS, INFORMATION, GOODS & CULTURE, HOW TO USE THE PLAYER, VIDEO, and footer. The hero contains large artwork and a centered Japanese title and description. Navigation sits over the hero. The player spans the viewport below it, with track information, transport/seek controls and library access.

The main content edges are approximately x=240 and x=1680 on the 1920 px canvas, giving a 1440 px content width. The hero ends near y=1000 in the reference; use the approved full-screen behavior as the layout intent. The featured video uses a wide image and adjacent text. The release block has a roughly 600 px square cover, a 64 px gap and a wider track-list column. Singles use three square covers. ABOUT and HISTORY use paired columns, with a textured background continuing behind HISTORY and MEMBERS. MEMBERS pairs typography artwork and copy with access buttons. Information is a ruled list. Goods cards and the culture image share a row; player help uses three cards and video uses two columns. Footer groups brand, navigation and social links.

## Mobile

At the inferred 390 CSS px width, content generally has 20 px side gutters. The hero is full bleed and ends near 744 CSS px; the compact player follows. The reference stacks featured video and copy, then release artwork and details. Singles extend horizontally beyond the content column as a carousel-like row. ABOUT, HISTORY and MEMBERS stack vertically; the background continues through them. Goods places the culture visual above the three product thumbnails. Player help and videos stack. Footer groups wrap. Only the hamburger control is intended to remain fixed while scrolling.

## Visual values

The PNG sample grid is dominated by `#151515` and `#F7F7F7`, with muted blue-gray accents and red accents including sampled `#C42E23`. Sampling reflects the raster and color conversion, not original design tokens. The approved primary background remains `#111111`. Red appears in active navigation, the designated MEMBERS action and some links and video controls. Approximate visual sizing is 60 px desktop section headings and 30–32 px mobile headings, with body text around 22–26 px desktop and 15–16 px mobile. Exact font files, weights, line heights, tracking and breakpoints cannot be recovered from PNGs. Noto is the approved body preference; heading and artwork lettering need separate confirmation. Spacing values and grid widths above are observations or estimates, not finalized CSS tokens.

## Decisions and open points

Keep the header logo on desktop and mobile as shown in the references. Desktop navigation reappears on upward scrolling. The mobile header scrolls away while the hamburger remains fixed. No page-transition animation is planned. APPS is required in the renewed content structure but has no distinct labeled section in these TOP references. Confirm whether player help represents it or whether a separate entry is needed. Confirm any unavailable logged-in MEMBERS visual and intermediate-width behavior before finalizing component rules.
