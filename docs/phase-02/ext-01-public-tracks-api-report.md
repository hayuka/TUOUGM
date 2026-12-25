# EXT-01 — Public Tracks API

## Scope and baseline

Implemented against `44061412e5cdd6c18c6d23c4d77729ad362f1d4e`. Core is 0.8.0, with Ownership Contract 1.0 unchanged. The REST domain registers the new route only after the existing complete ownership claim succeeds. The theme, existing player and track-detail responses, and stored content are unchanged. EXT-02 is not included.

## Public projection

`GET /wp-json/tuougm/v1/public-tracks` returns an array of objects containing only integer `id` and decoded canonical `title`. Albums are ordered by menu order ascending and ID descending, then tracks by stored relationship order. The first eligible occurrence of a track wins. The query does not construct the player catalog or use the current user's membership level.

Published, passwordless normal albums must have an explicit valid zero access level. Missing required values, malformed values, missing definitions and ambiguous flags fail closed. An optional select with an explicit zero default can resolve an unset value. A known false-default archive flag can resolve an unset value. Published, passwordless tracks require a resolvable HTTP(S) audio reference. Attachment references must point to an audio attachment that is not trashed. URL and array formats are supported. No network request is made to verify audio bytes, and a metadata-valid URL does not establish actual remote availability.

## HTTP and caching

The route supports GET, HEAD and OPTIONS. A route-scoped response filter replaces WordPress's credentialed CORS header with wildcard origin and GET, HEAD, OPTIONS methods. Other routes retain their existing headers. Successful anonymous responses advertise `public, max-age=300, must-revalidate`. Requests carrying cookies or authorization and OPTIONS responses use private no-store; errors are not cached. Standard WordPress authentication errors remain in effect. Hosting or proxy header rewriting must be checked on a real HTTP server before release.

Successful projections use a 3600-second transient keyed by a shared database generation and Core version. Relevant post saves, deletion, changes away from music/attachment/ACF types, post metadata changes, ACF saves, and URL/upload/ACF option changes rotate the generation. Rebuilds check the generation before publishing and retry on a change; old-generation keys cannot become the current cache. A generation read failure bypasses the cache. Two consecutive concurrent changes produce a non-cacheable 503. HTTP clients may retain public identifiers for up to 300 seconds after a change.

Direct SQL, filesystem ACF definition edits, external storage mappings and changes outside WordPress hooks require explicit invalidation. After such changes, invoke the `tuougm_core_invalidate_public_tracks` action in the authorized WordPress integration context and verify a new generation and response before relying on the cache. If an integration cannot guarantee invalidation, disable server caching before release. Database write failures during invalidation and upstream cache behavior require runtime verification.

## Verification

Standalone PHP 8.3 fixtures passed for eligibility, malformed and missing values, shared tracks, ordering, audio references, authentication-independent projection, TTL, invalidation, concurrent rebuilds, failure handling, scoped headers and route registration. Existing ownership, music, membership, REST, renderer, routing, shortcode and administration fixtures also passed. Core PHP syntax checks, `git diff --check` and read-only Compose configuration validation passed.

These are synthetic fixtures, not actual WordPress HTTP tests. Real GET/HEAD/OPTIONS headers, WordPress authentication and CORS interactions, multi-worker transient behavior, live ACF definitions, offloaded media, proxy caching, and actual player/track-detail HTTP regression remain unverified. No official database, Docker service, production environment or theme was modified. No disposable environment was created.

## Runtime verification proposal

For separate OWNER approval, use a new isolated loopback-only WordPress/PHP 8.3 and database project with independent credentials, network and volumes, outbound safeguards, and read-only source mounts. Seed synthetic public, restricted, archive, password-protected, malformed and shared-track fixtures and disposable test users. Verify actual HTTP responses, authorization, cache headers, invalidation and existing endpoints. Allow roughly 1–3 GiB excluding image downloads; confirm available storage before starting. Stop services after testing and retain storage until explicit cleanup approval. Do not reuse retired environments or the official database.

## Release limitations

PM review and separately authorized HTTP verification are required before release. No production deployment or version activation was performed.
