# Entity Relationship Diagram (ERD) - Sistem Management Aset Digital (DAM Ponpes)

Dokumen ini memuat **Relational Database Diagram / Physical Data Model** yang disusun berdasarkan seluruh skema tabel migrasi dan relasi model Eloquent pada proyek DAM Ponpes.

Format diagram disesuaikan dengan standar **MySQL Workbench** (lengkap dengan penanda Primary Key gold, Foreign Key red diamond, tipe data SQL, indeks, dan notasi kardinalitas relasi).

---

## 1. Diagram Relasi Database (MySQL Workbench Style)

> Berkas diagram vektor dapat diunduh langsung:
> - **Format Vektor SVG (Kualitas Cetak / Word):** [`docs/diagrams/erd_relasi_database.svg`](diagrams/erd_relasi_database.svg)
> - **Format Interaktif di Browser:** [`public/docs/erd.html`](erd.html)

![ERD Relasi Database DAM Ponpes](diagrams/erd_relasi_database.svg)

---

## 2. Definisi Hubungan Antar Tabel (Relationship Mapping)

| Tabel Asal (1 / Parent) | Kolom Asal | Tabel Tujuan (Many / Child) | Kolom FK | Jenis Relasi | Keterangan Bisnis |
|:---|:---|:---|:---|:---:|:---|
| **users** | `id` | **assets** | `user_id` | 1 : N | Satu user/staf dapat mengunggah banyak aset digital. |
| **users** | `id` | **collections** | `user_id` | 1 : N | Satu user dapat membuat banyak album/koleksi aset. |
| **users** | `id` | **asset_versions** | `user_id` | 1 : N | Mencatat akun staf yang mengunggah versi revisi baru dari aset. |
| **users** | `id` | **sessions** | `user_id` | 1 : N | Sesi autentikasi aktif pengguna di sistem. |
| **categories** | `id` | **assets** | `category_id` | 1 : N | Setiap aset diklasifikasikan ke dalam 1 kategori utama. |
| **assets** & **tags** | `id` | **asset_tag** | `asset_id`, `tag_id` | N : M | Relasi many-to-many: aset dapat memiliki banyak label/tag. |
| **assets** & **collections** | `id` | **asset_collection** | `asset_id`, `collection_id` | N : M | Relasi many-to-many: aset dapat dimasukkan ke dalam banyak koleksi. |
| **assets** | `id` | **asset_versions** | `asset_id` | 1 : N | Riwayat revisi/versi berkas lama dari sebuah aset. |
| **assets** / **collections** | `id` | **share_links** | `shareable_id`, `shareable_type` | Polymorphic (1:N) | Tautan berbagi publik yang terproteksi password & expiry date. |

---

## 3. Notasi Diagram Mermaid (ER Diagram)

```mermaid
erDiagram
    users ||--o{ assets : "uploads (user_id)"
    users ||--o{ collections : "creates (user_id)"
    users ||--o{ asset_versions : "uploads (user_id)"
    users ||--o{ sessions : "has (user_id)"

    categories ||--o{ assets : "categorizes (category_id)"

    assets ||--o{ asset_tag : "has"
    tags ||--o{ asset_tag : "tagged"

    assets ||--o{ asset_collection : "grouped"
    collections ||--o{ asset_collection : "contains"

    assets ||--o{ asset_versions : "has history (asset_id)"

    assets ||--o{ share_links : "shared as (shareable_id)"
    collections ||--o{ share_links : "shared as (shareable_id)"

    users {
        bigint id PK
        string name
        string username UK
        string email
        string password
        enum role
        timestamp email_verified_at
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    categories {
        bigint id PK
        string name
        text description
        timestamp created_at
        timestamp updated_at
    }

    tags {
        bigint id PK
        string name
        timestamp created_at
        timestamp updated_at
    }

    assets {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        string title
        string file_path
        string thumbnail_path
        string file_type
        int file_size
        int download_count
        boolean is_public
        string resolution
        text description
        timestamp created_at
        timestamp updated_at
    }

    asset_tag {
        bigint id PK
        bigint asset_id FK
        bigint tag_id FK
    }

    collections {
        bigint id PK
        string name
        text description
        bigint user_id FK
        boolean is_public
        timestamp created_at
        timestamp updated_at
    }

    asset_collection {
        bigint asset_id PK,FK
        bigint collection_id PK,FK
    }

    asset_versions {
        bigint id PK
        bigint asset_id FK
        int version_number
        string file_path
        int file_size
        bigint user_id FK
        text description
        timestamp created_at
        timestamp updated_at
    }

    share_links {
        bigint id PK
        string token UK
        string shareable_type
        bigint shareable_id
        string password
        timestamp expires_at
        timestamp created_at
        timestamp updated_at
    }

    sessions {
        string id PK
        bigint user_id FK
        string ip_address
        text user_agent
        longtext payload
        int last_activity
    }

```
