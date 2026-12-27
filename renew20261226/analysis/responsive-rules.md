# Responsive rules

## Reference behavior

The desktop reference is 1920 px wide. The mobile PNG is 780 physical pixels wide, interpreted as 390 CSS px at 2×. The 90% container capped at 1440 px gives 240 px desktop gutters and about 20 px mobile gutters. Full-width backgrounds and the player are not constrained by the container.

Desktop uses paired columns for the featured video, release, about, history, members and goods. Singles and help use three columns, and video uses two. On mobile, artwork generally precedes copy, the culture visual precedes products, information categories sit above titles, and singles form a horizontal row. The mobile header scrolls naturally, with only the hamburger fixed. Desktop navigation reappears on upward scroll. Both retain the logo on initial display.

## Proposed breakpoints

These thresholds are proposals for intermediate widths, not measured design specifications.

| Width | Behavior |
| --- | --- |
| Below 48rem | Single-column sections, fixed hamburger, compact player, horizontal singles list |
| 48rem to below 64rem | Retain stacked editorial sections where needed, allow two-column cards, use the hamburger if navigation does not fit |
| 64rem and above | Desktop navigation and paired layouts, three-column singles/help, two-column video |

Use a small number of shared media queries. Confirm navigation fit with real JP/EN labels before fixing thresholds. At narrow widths use fluid images and wrap text rather than reducing it below readable size. Check 320, 390, 768, 1024, 1280 and 1920 px during later implementation.

## Typography and spacing

Propose fluid heading sizes between approximately 32 and 60 px, and body text between 16 and 24 px. Use Noto for body text. Exact heading font, weight and line height require visual review. Start with 96 px desktop and 48 px mobile section padding, adjusted for specific reference sections. Keep spacing inside sections and component gaps separate from section padding. Use an 8 px rhythm where it matches the design.

## Media and controls

- Preserve image aspect ratios. Use separate mobile hero and editorial artwork where supplied, and set focal positions deliberately.
- Let the singles row scroll horizontally within its own region. Keep controls keyboard accessible and avoid page-wide overflow.
- Reserve player space when fixed so it never covers content or focused controls. Compact the seek and transport layout on mobile. Library expansion and dialogs must fit the available viewport and scroll internally.
- Keep touch targets comfortable, provide visible focus, restore focus after dialogs and respect reduced-motion preferences. No page-transition animation is planned.
- Keep membership actions readable in both states. Preserve existing access decisions and playback persistence across navigation.
