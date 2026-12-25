# Public Music Integration Guide v1.0

Status: specification finalized for PM review. The endpoint and URL selection are proposed and are not implemented by TASK EXT-000-A. See `docs/rebuild/external-integration-spec-v1.0.md` for the full contract.

## Public catalog

Proposed request `GET /wp-json/tuougm/v1/public-tracks`. The response is a JSON array containing only integer `id` and string `title`. Example values are illustrative.

```json
[
  { "id": 123, "title": "Example track" }
]
```

The endpoint returns general-public, normal-catalog tracks only, with no duplicates. It excludes restricted, archive-only, unpublished, password-protected, unavailable and ambiguously eligible content. A track shared with a restricted album qualifies only through an eligible public album. Results are identical for guests and authenticated users.

Use credentials omitted and no WordPress nonce. GET, HEAD and OPTIONS support wildcard CORS without credentials for this endpoint only. The proposed server TTL is 3600 seconds with immediate invalidation on relevant changes. HTTP TTL is 300 seconds, with up to 300 seconds of accepted stale public identifiers. Errors are not cached. Do not infer audio access from a cached entry or construct audio URLs. The site rechecks the authorized player catalog at landing time.

The external app may select a random item locally. Handle HTTP errors, invalid JSON and an empty array without redirect loops or repeated requests.

## Landing URLs

Use the site root or English TOP route with a positive decimal ID. These are placeholder IDs.

- `https://tuougm.zakubaka.com/?album=123`
- `https://tuougm.zakubaka.com/?track=456`
- `https://tuougm.zakubaka.com/en/?album=123`
- `https://tuougm.zakubaka.com/en/?track=456`

Selection occurs once on full TOP document initialization. It does not start or preload audio, expand the player, or navigate. A valid authorized track takes precedence. An invalid or unavailable track falls back to a valid authorized album. Restricted normal-catalog items may be selected only when the current user's player catalog authorizes them. Archive-only content is excluded. Existing article-based archive playback remains unchanged.

Malformed, nonpositive and overflowing values are ignored for that parameter. The JavaScript validator also ignores duplicates visible in the final browser URL. WordPress may normalize duplicate parameters during a standard canonical redirect before JavaScript runs, so the original duplicates cannot be reliably rejected. If neither target qualifies, normal initialization remains in effect. External applications must build URLs using the platform URL API and `searchParams.set()` to encode values and prevent duplicates. Do not use `append()` for album or track IDs. Preserve existing UTM parameters. Never include credentials, access codes or audio URLs.

## Analytics and navigation

`music_play` remains an actual playback event. Selection must not emit it. `music_landing` is a separate event after successful parameter selection, subject to verified consent and initialization. Its fields are `target_type`, `album_id` and `track_id` as strings, with an empty track ID for album-only selection. If safe consent integration cannot be established, defer the event. Raw URLs and UTM values are not event fields.

Swup navigation, browser history restoration and UI rerenders do not reapply selection or interrupt existing playback. A new full document load starts a new initialization.

## Acceptance checklist

1. Compare guest and authenticated public responses, schema, eligibility and deduplication.
2. Verify GET, HEAD and OPTIONS without credentials, scoped CORS, server invalidation and HTTP TTL behavior.
3. Test JP/EN TOP, valid and restricted authorized targets, archive exclusion, precedence, visible duplicates, canonical normalization, malformed values and fallback.
4. Confirm no audio request, autoplay, expansion or navigation from selection. Check actual playback analytics and consent behavior.
5. Verify Swup, history, desktop/mobile and external app error/empty states. Use separately authorized isolated fixtures for write-based testing.

No production access or database changes are required for this specification.
