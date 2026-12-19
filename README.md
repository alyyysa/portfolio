# Prpject Portfolio (PPWL)

## Deskripsi Domain
Aplikasi web portfolio dan manajemen project berbasis Laravel 12. Pengunjung dapat melihat daftar project, melakukan pencarian, filter kategori & teknologi, serta mengirim pesan melalui form kontak. Admin dapat mengelola project, galeri gambar, pesan masuk, cache, dan antrean (queue).

## Cara Instalasi (Lokal)
1. Clone repository dan masuk ke folder project.
2. Jalankan `composer install` dan `npm install && npm run build`.
3. Salin `.env.example` menjadi `.env`, sesuaikan konfigurasi database dan pastikan `QUEUE_CONNECTION=database`.
4. Jalankan `php artisan key:generate`.
5. Jalankan `php artisan migrate:fresh --seed`.
6. Jalankan `php artisan storage:link`.
7. Jalankan `php artisan serve` dan `php artisan queue:work`.

## Akun Admin Contoh
- **Email:** `admin@example.com`
- **Password:** `password`

## Daftar Endpoint API
- `GET /api/projects` - Daftar project published (JSON + pagination)
- `GET /api/projects/{slug}` - Detail project berdasarkan slug
- `GET /api/categories` - Daftar kategori beserta jumlah project
- `GET /api/technologies` (atau `/api/tags`) - Daftar teknologi beserta jumlah project

## Catatan Deployment (Docker)
Project ini menggunakan `docker-compose.yml` dengan 3 service: `app` (port `8015`), `queue` (`php artisan queue:work`), dan `db` (`mariadb:11.4`).
- Jalankan container: `docker compose up -d --build`
- Cek status container: `docker compose ps`V

## ERD

```mermaid
erDiagram
    CATEGORIES ||--o{ PROJECTS : "has many"
    PROJECTS ||--o{ PROJECT_IMAGES : "has many"
    PROJECTS }o--o{ TECHNOLOGIES : "belongs to many"
    PROJECTS ||--o{ PROJECT_TECHNOLOGY : "pivot"
    TECHNOLOGIES ||--o{ PROJECT_TECHNOLOGY : "pivot"

    USERS {
        bigint id PK
        string name
        string email
        string role
        string password
    }

    CATEGORIES {
        bigint id PK
        string name
        string slug
    }

    PROJECTS {
        bigint id PK
        bigint category_id FK
        string title
        string slug
        text short_description
        text description
        string status
        string thumbnail
        date project_date
        boolean is_featured
        string project_url
        string repository_url
    }

    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK
        string image_path
    }

    TECHNOLOGIES {
        bigint id PK
        string name
        string slug
    }

    PROJECT_TECHNOLOGY {
        bigint id PK
        bigint project_id FK
        bigint technology_id FK
    }

    CONTACTS {
        bigint id PK
        string name
        string email
        text message
        boolean is_read
    }

    EDUCATIONS {
        bigint id PK
        string institution
        string major
        string degree
        integer start_year
        integer end_year
    }

    EXPERIENCES {
        bigint id PK
        string title
        string company
        text description
        integer start_year
        integer end_year
    }
```

## Video UAS
- Video Demo & Bedah Kode: https://www.youtube.com/watch?is=gRsDCQcyDn7vwxcm&v=35jNSWXi614&feature=youtu.be
