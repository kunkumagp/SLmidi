# Music category taxonomy

## Data model and safe migration

`categories.parent_id` is a nullable self-reference that supports trees of arbitrary depth. `categories.is_seeded` marks rows maintained by the bundled taxonomy seeder; editing such a row in the admin clears this marker so later dataset updates do not overwrite the administrator's work. `category_music` is the only source of song-category assignments and has a composite primary key plus timestamps. Its foreign keys prevent dangling assignments and restrict deletion of categories that still have music. Deletion is also blocked in the admin when a category has children.

The new migration copies each remaining `music.category_id` into the existing pivot, then removes the old column and its index/foreign key. Music IDs, category IDs, MIDI files, and download events are not changed. The down migration restores the old column only when every track has at most one category and no child categories exist. Otherwise it throws before schema changes, preserving assignments. Back up the database before applying or rolling back migrations.

## Dataset

`database/data/music_categories.json` uses a recursive list. Each item has `name`, unique URL-safe `slug`, `name_en`, nullable `name_si` and `name_hi`, nullable `description`, integer `sort_order`, boolean `is_active`, and optional `children`. Omitted `children` means a leaf category. Blank or uncertain translations are represented by `null`.

The current snapshot follows the user-provided genre list and has **652 categories**: **24 top-level genres** and **628 subgenres**, with a maximum depth of **2**. The Sri Lankan group has **20 subgenres**. `Europop` and `Sinhala Pop` appear under two requested families; those contextual entries use parent-qualified slugs so both branches can be shown. A genre repeated as its own child (such as `Pop` under `Pop`) is omitted. The category schema and importer do not impose a hierarchy-depth or dataset-size ceiling. This is the supplied working list, not a claim to include every genre or resolve every scholarly classification disagreement.

Regional groups organize browsing and do not assert that every child is exclusive to that region. Where a style appears in several traditions, the snapshot chooses one navigation home and does not create duplicate slugs. Language, mood, tempo, and file format remain separate concepts.

## Sources and licensing

The current labels and hierarchy are based on the list supplied for this project. Earlier taxonomy curation used these public references as general cross-checks:

- [MusicBrainz genre list](https://musicbrainz.org/genres) for examples of current genre labels. MusicBrainz documents genres as part of its tag system; the genre/tag data is supplementary and carries a non-commercial share-alike license. This project does **not** copy its database or claim to redistribute a MusicBrainz export.
- [Discogs genre/style guidelines](https://support.discogs.com/hc/en-us/articles/360005055213-Database-Guidelines-9-Genres-Styles) for the broad-genre versus more-specific-style distinction. No Discogs database dump or API content is embedded in this dataset.
- [Wikidata data access and license](https://www.wikidata.org/wiki/Help:Data_access) for broad cross-language and regional cross-checks. Wikidata structured data is CC0; this snapshot does not include copied descriptions or bulk entity records.
- Sri Lankan school references: the [National Institute of Education Western Music syllabus](https://nie.lk/pdffiles/other/eGr10OM%20Western%20Music.pdf), particularly its treatment of Nadagam and Nurthi, and the [University of the Visual and Performing Arts research repository](https://vpa.ac.lk/wp-content/uploads/2021/05/JOVPA_Volume_1_Number_1_2018.pdf) discussion of Kaffirinna. These sources inform local coverage; they are not copied into the JSON as prose.

Genre names are short labels and may exist in multiple sources or cultures. Source taxonomies are mutable, user-contributed, and sometimes disagree about whether a term is a genre, style, regional tradition, or performance form. The JSON is independently curated and should be reviewed before adding disputed or newly coined terms. It carries no external source IDs and makes no exhaustiveness claim.

## Seeding and updates

On Windows/XAMPP, after backing up the database, run:

```powershell
php artisan migrate
php artisan db:seed --class=MusicCategorySeeder
```

`php artisan migrate --seed` also invokes it through `DatabaseSeeder`. The seeder validates the entire JSON tree and existing slug/parent compatibility before opening a transaction. It updates matching seeded rows, adds missing taxonomy records, and removes obsolete seeded categories from the previous taxonomy. It preserves unrelated administrator-created categories. Before removing an obsolete seeded category it checks `category_music`; if any songs still use one, the seeder stops and reports the outstanding assignments. The currently installed database had no category assignments when this taxonomy was applied.

To add a genre, add a new node with a stable unique slug under its canonical parent, set `name_en`, use `null` for uncertain translations, and give it a sibling-relative sort order. Check the complete file for duplicate slugs and spelling aliases before seeding. Re-seeding updates rows that remain seeder-managed while preserving all administrator-edited rows and assignments.

## Admin and public behavior

Administrators can search names in supported labels, expand/collapse category groups, set a parent, sort order, translations, and active state. Category IDs are validated before a song's selected set is synced to the pivot. Inactive categories can still be managed and assigned by administrators, but public pages and API results expose only active categories and tracks with no active category are hidden when they have category assignments.

The public `/genres` page searches the taxonomy; `/genres/{slug}` lists available tracks for that category and its active descendants. The Songs page filter shows only active top-level genres; choosing one includes active descendants. Music filters compose with language and song/artist text search. The REST API returns active categories with `parent_id` and returns each public track's active categories.

Music records can be assigned multiple categories in the admin form. Artists remain selected from existing artist records, and bulk-imported records remain drafts.

## XAMPP backup and rollback

Back up the local database from PowerShell before applying the migration; use the actual XAMPP executable path and local database credentials:

```powershell
& 'C:\xampp\mysql\bin\mysqldump.exe' --host=127.0.0.1 --user=root --databases slmidi --result-file='C:\backups\slmidi-before-category-hierarchy.sql'
```

Apply with `php artisan migrate`. Do not use `migrate:fresh`, `db:wipe`, or table truncation against the existing database. To attempt rollback, first review current assignments and children, then use `php artisan migrate:rollback --step=1`; the migration refuses if a song has multiple category assignments or any category has a parent. If it refuses, keep the migration and forward-fix the code/data, or intentionally consolidate assignments only after a separately reviewed backup and admin decision. Never roll back against production as a test.

Automated migration-up/down checks create an isolated in-memory SQLite schema. They do not connect to the XAMPP database.

## Verification record

The consolidated issue-21 branch passes the full Laravel suite. The category migration preserves existing assignments and its rollback refuses to lose multiple assignments. The replacement seeder removes obsolete taxonomy rows only when they have no music assignments. The local `slmidi` database had zero category-pivot assignments before replacement; no production database was used.
