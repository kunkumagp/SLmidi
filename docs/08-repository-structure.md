# 8. Repository Structure

The following is the planned structure, not a claim that all files already exist. Laravel's standard framework files remain intact; the layout below highlights project-owned organization.

```text
SLmidi/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   ├── Api/
│   │   │   │   └── V1/
│   │   │   └── Public/
│   │   ├── Middleware/
│   │   ├── Requests/
│   │   │   ├── Admin/
│   │   │   └── Api/
│   │   └── Resources/
│   │       └── Api/V1/
│   ├── Models/
│   ├── Policies/
│   ├── Services/
│   │   └── Midi/
│   └── Providers/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── docs/
│   ├── README.md
│   ├── 01-requirements.md
│   ├── 02-architecture.md
│   ├── 03-database-design.md
│   ├── 04-database-er-diagram.md
│   ├── 05-feature-breakdown.md
│   ├── 06-development-roadmap.md
│   ├── 07-testing-plan.md
│   ├── 08-repository-structure.md
│   └── 09-decisions-and-assumptions.md
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── admin/
│       ├── components/
│       ├── layouts/
│       └── public/
├── routes/
│   ├── web.php
│   └── api.php
├── storage/
├── tests/
│   ├── Feature/
│   │   ├── Admin/
│   │   ├── Api/
│   │   ├── Public/
│   │   └── Midi/
│   └── Unit/
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── package.json
└── README.md
```

## Organization rules

- Controllers coordinate HTTP requests; keep business/file lifecycle logic in focused services.
- Form Requests own request validation and authorization where appropriate.
- API Resources define the public JSON contract.
- Eloquent models define relationships and narrowly scoped query helpers.
- Policies/gates enforce admin permissions.
- MIDI file handling is centralized in `Services/Midi`; do not duplicate path or validation logic in controllers.
- Blade views are grouped by public/admin area and share layouts/components.
- Keep migrations, factories and seeders reproducible.
- Tests mirror public, admin, API and MIDI domain boundaries.
- Private MIDI files live on the configured private disk under storage, not in `public/`.
- Do not commit `.env`, credentials, private user data, copyrighted music or generated production uploads.
- Adjust this structure to the selected Laravel version's conventions after environment discovery; do not force nonstandard folders where framework defaults are preferable.
