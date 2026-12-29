# TOP maintainability — STEP 03

## Phase 1

- Converted primary, no-script and footer navigation groups to lists. Preserved link labels, destinations, accessible names and language state. Updated `_header.scss` and `_footer.scss` for list layout and anchor sizing.
- Kept the featured title and MEMBERS as H2 headings. Removed the redundant unnamed-content section around SOCIAL while retaining its labelled navigation. No additional headings were needed.
- Commit `a544b5a` contains Phase 1.

## Phase 2

- `_home.scss` gives `.members-actions` responsibility for spacing between visible actions and status. Removed the corresponding child margins. On mobile, `.align-end` centers its action through parent alignment.
- Removed two `article` wrappers around VIDEO thumbnail links. The links remain the carousel items and the channel links remain outside the carousel. Their existing labels identify the destinations.
- Recompiled `css/style.css` from the Sass entry. No JavaScript changes.

## Structure

Chrome DOMParser counts include no-script markup and exclude template contents. Elements changed from 315 to 338, with maximum document depth unchanged at 12. Four navigation lists were added. VIDEO card wrappers changed from two to zero, with two links retained. Navigation link counts and the main heading sequence remained unchanged.

## Verification

- Compared local Chrome layout against the STEP 02 source at 320, 390, 767, 768, 769, 799, 800, 801, 1024 and 1440px. JP and English CSS variants were checked at 320, 390 and 1440px. Compared visible section, link and button geometry, typography and page overflow.
- Compared guest and authenticated preview layouts at 320, 390, 768, 799, 800, 1024 and 1440px in both language variants. No geometry mismatches remained in the measured elements.
- Checked mobile menu opening, Escape, focus return and scroll restoration. Checked the no-script menu, carousel scrolling and snap settings, reduced-motion styles and overflow. No page errors were observed in the interaction checks.
- Sass compilation, `docker compose config --quiet` and `git diff --check` passed.

## Limits

The English variant changes the document language in the static preview. It does not verify translated content or an independent English page. Authentication is a visual preview only. WordPress, Swup, Bogo and real authorization were not tested. Player structure and high-risk integration findings remain deferred.
