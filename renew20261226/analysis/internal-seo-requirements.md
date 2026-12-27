# Internal SEO requirements

## Preserve at integration

- Render meaningful page content and links in server HTML. Use one descriptive H1, then H2 sections and H3 card headings where appropriate. Avoid heading levels chosen solely for appearance.
- Keep crawlable `href` destinations for music, story/history, members, press, archives and related articles. Use existing permalinks and language counterparts. Keep indexed paths stable and plan explicit redirects only if an approved URL change becomes necessary.
- Use a breadcrumb navigation landmark on appropriate inner pages. Provide useful alt text for informative imagery and empty alt text for decorative images. Keep meaningful artwork labels available as HTML.
- Preserve page-specific title and description output, including the existing `tuougm_seo_title` field and page excerpt fallback. Check that title, description, canonical, Open Graph and Twitter tags are not duplicated.
- Preserve self-referencing canonical URLs and reciprocal Bogo JP/EN hreflang links. Exclude referral and landing parameters from canonical URLs. Keep external landing selection and UTM behavior compatible with standard WordPress routing.
- Retain `wp_head()` and existing SEO/plugin integration. The current theme explicitly outputs canonical and social metadata in `header.php`; confirm ownership and duplication before replacing it. Preserve existing structured data without claiming unverified third-party coverage.
- Keep XML sitemap and robots behavior consistent with the approved environment. Verify indexability and HTTP status on published production pages at integration, including localized pages. Do not expose restricted content through new markup.

## Performance and interaction

- Prioritize the hero image and reserve image dimensions. Use appropriately sized responsive images and lazy-load below-fold media where suitable. Avoid shipping audio in the theme or preloading audio on landing selection.
- Track LCP, CLS and INP on desktop and mobile. Keep scripts small, preserve Core authorization and the existing player contract, and test Swup metadata updates if navigation remains enabled. No page-transition animation is planned.
- Verify title, description, canonical, hreflang and visible content after both direct loads and client navigation. Retain keyboard access, focus management and reduced-motion preferences for controls.

## Review boundary

The static mockup should use semantic HTML and representative links. WordPress-specific canonical, hreflang, sitemap, permissions and structured-data output require integration-time verification. No new SEO plugin, schema type or production setting is approved in this analysis.
