# REST API v1

SLmidi exposes a public, read-only JSON API for the visitor-facing music catalogue. The API is versioned under `/api/v1`. No API token or account is required.

## Base URL

Local development: `http://127.0.0.1:8000/api/v1`

Production base URL will be set after hosting is selected.

## Endpoints

| Method | Endpoint | Purpose |
|---|---|---|
| GET | `/music` | Browse public music with filters and pagination |
| GET | `/music/{slug}` | Retrieve one public music record |
| GET | `/categories` | List active categories |
| GET | `/search?q={term}` | Search titles and descriptions |

All endpoints are read-only. Unsupported write methods return a JSON 405 response.

## Music listing and search

Optional query parameters:

| Parameter | Rules | Default |
|---|---|---|
| `q` | Text, maximum 100 characters | No search |
| `language` | `si`, `en`, or `hi` | All languages |
| `category` | Existing active category slug | All categories |
| `categories[]` | Repeated active category slugs; a parent selection includes descendants | No category filter |
| `per_page` | Integer from 1 to 50 | 12 |
| `page` | Positive integer | 1 |

The dedicated `/search` endpoint requires `q`. Search matches music title and description. Results are ordered newest publication first. Filters can be combined.

## Success response

Collection endpoints return:

```json
{
  "success": true,
  "data": [
    {
      "id": 12,
      "title": "Example Sinhala Melody",
      "slug": "example-sinhala-melody",
      "language": "si",
      "description": "Fictional sample description",
      "categories": [{
        "id": 2,
        "name": "Film Songs",
        "slug": "film-songs",
        "localized_names": {"si": "චිත්‍රපට ගීත", "en": "Film Songs", "hi": null},
        "description": null,
        "parent_id": null
      }],
      "download_count": 4,
      "published_at": "2026-12-27T10:00:00.000000Z",
      "links": {
        "self": "http://127.0.0.1:8000/api/v1/music/example-sinhala-melody",
        "download": "http://127.0.0.1:8000/music/example-sinhala-melody/download"
      }
    }
  ],
  "meta": {"current_page": 1, "per_page": 12, "total": 1, "last_page": 1},
  "links": {"first": "...", "last": "...", "prev": null, "next": null}
}
```

The detail endpoint returns one `data` resource and an empty `meta` object. `category` remains as a compatibility alias for the first active category; `categories` contains the complete active assignment list. Categories return a `data` array and `meta.count`.

## Errors

Errors use a consistent envelope:

```json
{
  "success": false,
  "message": "The supplied query parameters are invalid.",
  "errors": {"language": ["The selected language is invalid."]}
}
```

- `400` is reserved for malformed requests handled by the HTTP stack.
- `404` means the requested music record or route is not publicly available.
- `405` means the HTTP method is not supported.
- `422` means query validation failed.
- `429` means the client exceeded the API rate limit.

## Public visibility and privacy

The API uses the same public catalogue eligibility rules as the website:
- The record must be active or published.
- Active records expose catalogue metadata only. Their download link is null.
- Published records must have a rights-confirmation timestamp and administrator reference, and the file must exist on the private disk under its safe record-scoped path.
- An assigned category must be active.

Drafts and inactive-category records are not returned. Active records may have no MIDI file; published records with missing files, unsafe paths or unconfirmed rights are not returned. The API never serializes internal file paths, original filenames, hashes, file sizes, rights audit IDs, administrator details or storage disk names.

When present, `links.download` points to the existing controlled, rate-limited download route; it is not a direct storage URL. Download access still rechecks the file and rights status.

## Limits

Requests are limited to 60 per minute per client IP. Pagination is capped at 50 records per page. Search uses the existing MySQL/MariaDB title and description `LIKE` query.

## Example requests

```http
GET /api/v1/music?language=si&per_page=20&page=1
GET /api/v1/music/example-sinhala-melody
GET /api/v1/categories
GET /api/v1/search?q=melody&language=si
```

## Current limitations

- Public read-only endpoints only; there are no create/update/delete endpoints.
- No API keys, user accounts, OAuth or third-party integrations.
- No public MIDI file URL; use the controlled download link.
- No formal external OpenAPI schema or SDK in this MVP.
- Database pagination is bounded to the requested page; private-file existence is checked only for records on that page. `meta.total` and page links count database-eligible records, so an externally missing file can make a page shorter until the missing file metadata is repaired. This avoids loading/scanning the full catalogue on every request. Revisit file-integrity indexing if the dataset grows substantially.
