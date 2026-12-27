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
        bigint category_id FK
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

    DOWNLOAD_EVENTS {
        bigint id PK
        bigint music_id FK
        timestamp downloaded_at
        timestamp created_at
        timestamp updated_at
    }

    USERS |o--o{ MUSIC : confirms_rights
    CATEGORIES |o--o{ MUSIC : categorizes
    MUSIC ||--o{ DOWNLOAD_EVENTS : records
```

## Relationship notes

- A category can contain zero or many music entries.
- A music entry may have no category or belong to one category.
- A music entry can have zero or many download events.
- Each download event belongs to exactly one music entry.
- An administrator may confirm rights for many music uploads; each current music file has zero or one confirming administrator.
- Admin roles are used for authorization; the rights-confirmation foreign key is nullable if that admin account is later removed.
