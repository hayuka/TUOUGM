# Phase D STEP 03 — Static TOP implementation

## Scope

Implemented the Japanese TOP preview with header, full-bleed hero, visual player, featured video and social links, latest release and singles, ABOUT, HISTORY, guest MEMBERS, INFORMATION, GOODS & CULTURE, player help, VIDEO and footer. APPS remains deferred pending placement approval. No WordPress, Core, database, existing theme or audio files were changed.

## Files and build

- `index.html` contains the semantic page and links.
- `scss/style.scss` loads the flat Sass modules. `css/style.css` is the compiled output.
- `js/site.js` handles the menu, desktop header visibility and persistent player positioning.
- `assets/images/` contains local artwork. `screenshots/` contains full-page Chrome review captures.
- See [README.md](README.md) for the pinned Dart Sass build and loopback preview commands.

## Verification

Chrome headless was run with audio muted against the local HTTP preview. All seven widths were checked.

| Width | Page overflow | Broken images | Console/page errors |
| --- | --- | --- | --- |
| 1920 | None | None | None |
| 1440 | None | None | None |
| 1280 | None | None | None |
| 1024 | None | None | None |
| 768 | None | None | None |
| 390 | None | None | None |
| 320 | None | None | None |

The checks also confirmed one H1, the expected section order, the player becoming fixed on scroll, and menu opening and Escape dismissal at narrow widths. Dart Sass compilation, `docker compose config --quiet` and `git diff --check` passed. No Docker services were started.

Review captures: [desktop 1920](screenshots/desktop-1920.jpg) and [mobile 390](screenshots/mobile-390.jpg).

## Design comparison and assets

The desktop and mobile references informed the hero crop, navigation, section order, 90% container capped at 1440px, paired desktop layouts and mobile stacking. The preview uses the original theme's hero, logo, history, MEMBERS, goods, video and help assets. The three single covers were retrieved from the public homepage's referenced images. The feature thumbnail and ABOUT lettering were cropped from the supplied desktop reference. The lettering background was made transparent for placement over the editorial artwork. These crops are preview assets and should be replaced with original artwork if available for final integration.

The editorial background uses a compressed copy of the existing history background with a dark overlay. Hero sizing follows the full-screen intent with a desktop height cap and a separate mobile image. Font rendering and intermediate breakpoints are approximations because the PNGs do not specify font files or exact layout rules. The player controls are visual only, with no audio engine or authentication simulation. The information entries are static snapshots linking to the confirmed public permalinks.

## Remaining review

- Confirm the typography, responsive crops and spacing against the supplied references on the OWNER's devices.
- Confirm the privacy policy destination before integration. The guessed default URL returned 404, so the preview displays the label without a link.
- Confirm the final original artwork for the two reference-derived preview images.
- Logged-in MEMBERS presentation and APPS placement remain deferred. Existing authorization and CLASS 03 behavior remain untouched.
- WordPress routing, Bogo, SEO output, Core integration, actual playback and physical Safari were not tested in this static-only step.
