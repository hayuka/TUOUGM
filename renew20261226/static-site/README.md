# TUOUGM static TOP

This is the Phase D STEP 03 design preview. It is independent of WordPress and does not play audio.

From the repository root, compile the single Sass entry with Dart Sass 1.89.2.

```sh
npx --yes --package sass@1.89.2 sass --no-source-map renew20261226/static-site/scss/style.scss renew20261226/static-site/css/style.css
```

The compiled stylesheet is `css/style.css`. Edit the flat modules in `scss/`, with palette and semantic properties in `_theme.scss`. The entry uses `@use` in cascade order. No framework or bundler is required.

Start the loopback-only preview from the repository root.

```sh
python3 -m http.server 4173 --bind 127.0.0.1 --directory renew20261226/static-site
```

Open http://127.0.0.1:4173/ . The navigation links lead to the existing official site. The player transport is a non-playing visual mock. The mobile menu and library disclosure are interactive.

The SINGLES covers and PLAY ALL button are visual previews. PLAY ALL remains
disabled for keyboard and assistive technology users. WordPress integration
will connect the existing player actions and album IDs, including the
single-card play/pause state. The carousel can be scrolled without playback.

MEMBERS defaults to the guest preview. Append
`?members-preview=authenticated#members-title` to inspect the existing
authenticated layout with sample status values. This preview does not
authenticate users or grant access. WordPress supplies the actual login state,
level, class and destination URLs during theme integration.

See [implementation-report.md](implementation-report.md) for verification, asset provenance and limitations.
