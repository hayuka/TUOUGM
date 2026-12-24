# Core acceptance matrix

## Local integration status

The approved baseline is Core 0.7.0 with Ownership Contract 1.0. Pass means the required local checks passed. It does not establish production compatibility or physical-device sign-off.

| Step | Responsibility | Status | Evidence |
| --- | --- | --- | --- |
| 01 | Plugin foundation and ownership handshake | Pass | Contract fixtures, canonical ordering, atomic rejection, idempotence and real ownership transitions |
| 02 | Content registration | Pass | Runtime registration objects and rewrite fingerprint match across modes |
| 03 | Music data | Pass | 12 albums, 64 tracks, 68 relationships and 63 local audio Range responses |
| 04 | Membership policy | Pass | All 16 LEVEL/CLASS combinations, missing metadata, real registration, code and profile forms |
| 05 | REST and renderer adapter | Pass | 136 localized detail cases per mode, player/nonce comparisons, actual 400/404/503 and buffer failures |
| 06 | Shortcodes and administration | Pass | Published track/album output, invalid IDs, layout samples, editor save/reopen/preview, AJAX authorization |
| 07 | Bogo and routing | Pass | 170 actual HTTP routes per mode and 14 Bogo-unavailable cases |
| 08 | Final integration | Pass | Legacy → Core → fallback → Core, browser playback, visual comparison, data fingerprints and stopped environment |

## Verification dimensions

| Area | Result |
| --- | --- |
| Browser playback | Passed in Legacy, Core and fallback with fully muted Chrome. Actual media time advanced, including automatic next and repeat wrap. |
| Navigation | Passed Japanese/English Swup, back/forward, same player and audio element, modal navigation and retry. |
| Visual | 1440px and 390px, Japanese and English. Representative pages, player and modal compared against Legacy. All 18 disposable membership conditions were also compared. |
| Authorization | Existing access decisions matched. Unauthorized profile submissions did not modify target metadata. Restricted detail requests did not invoke the renderer. |
| Data | 11 of 11 persistent table fingerprints unchanged. Clone-only ordering and transient changes are documented in the integration report. |
| Rollback | Deactivating Core restored Legacy on the next request; reactivation restored Core. Exact original plugin option restored in the clone. |
| Environment | Disposable services stopped, storage retained. No reference or production access, deployment, URL replacement or rewrite flush. |

## Deferred and existing limitations

| Item | Disposition |
| --- | --- |
| Client-controlled membership cookie | Existing behavior, security remediation deferred |
| Native REST and direct media exposure | Existing behavior, security review deferred |
| Membership label inconsistencies | Preserved for compatibility |
| Physical iOS and background automatic-next | Deferred, existing limitation |
| Additional editor configurations | Not independently verified |
| Production PHP/WordPress compatibility | Not independently verified |
