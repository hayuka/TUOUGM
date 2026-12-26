# EXT-05 — Official Local Integration Verification

## Result

The official local environment is running the approved application baseline
`8913bb5347388189969597a7c0a350f437b2b3f8`. Local main was fast-forwarded
from `b77840918177eb1939a3f780a2474906b11ef8ac`; Core and theme source were
updated together through the existing bind mounts. No plugin activation,
metadata migration, account creation, deployment or new environment was needed.

| Component | Observed |
| --- | --- |
| Compose | tuougm-site, WordPress on 127.0.0.1:8088, dedicated database volume |
| WordPress / PHP / MySQL | 7.1.5 / 8.3.37 / 8.0.46 |
| ACF / Bogo | 6.8.12 / 3.9.3 |
| Theme / Core | TUOUGM5pjax / 0.8.0 |
| Ownership | Contract 1.0 accepted content, music, membership, rest, shortcodes, admin and routing in a local WordPress bootstrap |

The twelve active plugins and their order were retained. No Docker resources
were recreated. Existing untracked matereal/, package-lock.json and
themes/twentytwentyfive/ were preserved. Compose configuration and Git
whitespace checks passed.

## Backup and integrity

Before the fast-forward, a private backup was created under
`~/.local/share/tuougm-ext05-backups/20261225T085110Z/`. The SQL export
contains 19 table definitions and a completion marker. The application tar
contains wp-config.php and the mounted themes and plugins. Sizes were
4,441,299 and 463,288,320 bytes respectively. The private SHA-256 manifest
was verified again after testing. The backup includes private configuration
and database data and must remain outside Git.

Read-only per-table fingerprints were collected before integration and after
verification. Seventeen of nineteen tables were unchanged. The differences
were limited to wp_options and wp_post_views. Comparing option values with the
backup identified only the theme file-pattern transient timeout and cron
transient. The view table gained nine rows and six existing counters changed,
with no rows removed, consistent with the page visits made during testing.
No content, user, relationship or plugin-option changes were observed.

## Verification

* Real HTTP returned 200 for Japanese and English TOP, MUSIC and MEMBERS,
  STORY, PRESS and the login page. The Player response remained private
  no-store. The public endpoint returned five unique positive integer IDs
  and string titles, with wildcard CORS without credentials and
  public max-age=300. GET, HEAD and OPTIONS returned 200.
* The guest catalog contained five normal public albums and three archive
  albums. Public results were a subset of the normal guest catalog. A
  restricted album and track were denied to the guest. Track Detail returned
  200 for public and archive samples, 404 for mismatched or nonexistent
  relationships and restricted content, and 400 for an invalid ID. The 400
  WordPress validation response did not include a Cache-Control header;
  callback-generated 200/404 responses used private no-store.
* Ten actual browser landing cases covered Japanese and English, album and
  track selection, invalid fallback, nonexistent, restricted and archive
  targets, and referral UTM parameters. No audio source, media request,
  expansion or music_play event occurred on selection. Chrome was fully
  muted and external browser requests were blocked.
* Manual playback progressed, and next, previous, repeat, seek and automatic
  progression were exercised. Swup navigation to MUSIC and English TOP
  retained the same playing audio element without reapplying the landing
  selection. No uncaught JavaScript exceptions were observed in these
  checks. A mobile-width Track Detail modal opened, navigated and closed.
* Existing published pages rendered track and album shortcode controls.
  An archive standalone track played in the muted browser. A matching
  archive shortcode was not found in the sampled pages, so actual archive
  shortcode playback was not verified here. An audio Range request returned
  206 audio/mpeg with the requested 1,024 bytes. Recent container logs
  showed no PHP fatal, parse, warning, notice or deprecated categories.

## OWNER acceptance URLs

Selections do not start playback. Expected album and track names are from the
actual guest catalog.

| Check | URL | Expected |
| --- | --- | --- |
| Japanese album | [TOP album](http://localhost:8088/?album=947) | It’s In Your Hands / It’s In Your Hands |
| Japanese track | [TOP track](http://localhost:8088/?track=580) | STACKISM / Stackism |
| English album | [English album](http://localhost:8088/en/?album=947) | It’s In Your Hands / It’s In Your Hands |
| English track | [English track](http://localhost:8088/en/?track=580) | STACKISM / Stackism |
| Public API | [Public tracks](http://localhost:8088/wp-json/tuougm/v1/public-tracks) | Public ID/title array |
| Invalid target | [Invalid track](http://localhost:8088/?track=999999999) | Default selection, no autoplay |
| Referral | [External referral](http://localhost:8088/en/?track=580&utm_source=external&utm_medium=referral) | STACKISM / Stackism, UTM retained |

## Remaining checks and LAN procedure

No authenticated browser session was provided. OWNER should verify authorized
restricted playback, logout denial, and existing LEVEL/CLASS presentation
using an existing account. Physical iPhone behavior and authenticated visual
checks remain unverified. The existing iOS background automatic-next limitation
remains deferred.

LAN access remains disabled. After separate OWNER approval, connect Mac and
iPhone to the same trusted LAN, identify the Mac's assigned private IPv4
address, and run `scripts/start-iphone-test.sh <private-LAN-IPv4>` from the
repository root. Open the printed port-8089 URL on the iPhone. The script
validates the assigned private address and uses the existing URL conversion
and CSS handling. Do not configure router forwarding or a tunnel. Check
Japanese/English selection, manual playback, Swup, login and lock-screen
controls. Run `scripts/stop-iphone-test.sh` afterward and verify localhost
8088 works and the LAN port is no longer reachable. No LAN command was run.

## Rollback

Preserve the current worktree and any new local changes. For an authorized
rollback, use the private application tar or the recorded pre-integration
revision to restore only the changed runtime files under
`plugins/tuougm-core/` and `themes/TUOUGM5pjax/` together. Compare the
restored files to the backup before serving requests. Keep the existing
plugin activation order and database. Verify the seven-domain claim, player
and detail responses, public/denied access, and muted playback. A full
database restore is not part of routine rollback and requires separate
authorization.
