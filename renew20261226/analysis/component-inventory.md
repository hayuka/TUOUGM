# Component inventory

This is a usage inventory. Component boundaries, Sass modules and breakpoints are for the next review.

| Component | Usage and variations | Responsive behavior |
| --- | --- | --- |
| Container | Centered content, full-bleed hero and backgrounds | Approximately 1440 px content at 1920 px; 20 px side gutters at 390 px |
| Header and navigation | Logo, text links, active language indicator, desktop upward-scroll reveal | Mobile header scrolls away; hamburger remains fixed and opens navigation on demand |
| Section heading | Large section title, optional subtitle and trailing link | Link can align beside or below heading when space is limited |
| Button and text link | Filled light action, outlined action, red MEMBERS action, red text link | Maintain touch targets and visible keyboard focus; allow wrapping |
| Hero | Artwork, H1 and description | Full-screen intent; use separate mobile art and preserve focal point |
| Player bar and library | Persistent track status, seek, previous/next, play/pause, repeat and library | Compact mobile arrangement. Retain Core data and existing playback state |
| Featured video | Thumbnail, play control, title, description and watch action | Two columns on desktop, stacked on mobile |
| Release and track list | Artwork, album type, title, description, ordered tracks and play action | Paired desktop columns, artwork above details on mobile |
| Singles | Square artwork cards and play controls | Three visible desktop cards; mobile horizontal row needs an accessible scrolling pattern |
| Editorial feature | About typography and copy; History image, timeline and link | Two columns on desktop, sequential stack on mobile |
| Members panel | Typography artwork, description and state-dependent actions or level/class display | Two columns on desktop, artwork and copy before actions on mobile |
| Information list | Category, title and arrow with separators, archive link | Category above title on mobile |
| Goods and culture | Three product cards, purchase link and culture art | Culture art above product row on mobile |
| Help card | Number, control label, screenshot and explanation | Three desktop columns, stacked on mobile |
| Video card | Thumbnail, play control and channel link | Two desktop columns, stacked on mobile |
| Footer | Brand, explore links, social links, copyright and privacy | Groups wrap on mobile |
| Modal and accordion | Existing track detail, video modal and library expansion | Preserve focus, close and keyboard behavior; fit viewport and allow scrolling |

Use existing artwork for distressed lettering. Do not render decorative lettering as the only accessible heading. Preserve player selectors and Core presentation adapters during later integration. No audio binaries are part of the new theme.
