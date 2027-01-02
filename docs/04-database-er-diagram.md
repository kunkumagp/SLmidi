# 4. Database ER Diagram

The diagram describes the MVP's core relational model. Laravel's standard migrations may include additional framework-required columns if the chosen authentication scaffold needs them.

```mermaid
erDiagram
    USERS {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
        varchar role
        timestamp created_at
        timestamp updated_at
    }

    CATEGORIES {
        bigint id PK
        bigint parent_id FK
        boolean is_seeded
        varchar name
        varchar slug UK
        varchar name_si
        varchar name_en
        varchar name_hi
        text description
        boolean is_active
        smallint sort_order
        timestamp created_at
        timestamp updated_at
    }

    MUSIC {
        bigint id PK
        varchar title
        varchar slug UK
        char language
        text description
        varchar status
        varchar midi_disk
        varchar midi_path
        varchar original_filename
        bigint midi_size_bytes
        char midi_sha256
        timestamp rights_confirmed_at
        bigint rights_confirmed_by FK
        bigint download_count
        timestamp published_at
        timestamp created_at
        timestamp updated_at
    }

    CATEGORY_MUSIC {
        bigint category_id PK,FK
        bigint music_id PK,FK
        timestamp created_at
        timestamp updated_at
    }

    DOWNLOAD_EVENTS {
        bigint id PK
        bigint music_id FK
        timestamp downloaded_at
        timestamp created_at
        timestamp updated_at
    }

    USERS |o--o{ MUSIC : confirms_rights
    CATEGORIES |o--o{ CATEGORIES : contains
    CATEGORIES ||--o{ CATEGORY_MUSIC : assigned_to
    MUSIC ||--o{ CATEGORY_MUSIC : classified_by
    MUSIC ||--o{ DOWNLOAD_EVENTS : records
```

## Relationship notes

- Categories can form a tree of unlimited depth.
- A category can be assigned to many music entries and a music entry can have many categories through the timestamped pivot.
- A music entry can have zero or many download events.
- Each download event belongs to exactly one music entry.
- An administrator may confirm rights for many music uploads; each current music file has zero or one confirming administrator.
- Admin roles are used for authorization; the rights-confirmation foreign key is nullable if that admin account is later removed.
