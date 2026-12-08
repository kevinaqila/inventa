<p align="center">
  <img src="public/images/inventa-logo.svg" alt="INVENTA" width="64" />
</p>

<h1 align="center">INVENTA</h1>

<p align="center">
  Campus inventory lending &amp; return management portal for the Informatics Department, Faculty of Engineering, UNESA.
</p>

<p align="center">
  <a href="https://inventa-si.tech"><strong>Live Demo &rarr;</strong></a>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.3+" />
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 13" />
  <img src="https://img.shields.io/badge/Filament-v5-FDAE4B?style=flat-square" alt="Filament v5" />
  <img src="https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=flat-square&logo=tailwind-css&logoColor=white" alt="Tailwind CSS" />
  <img src="https://img.shields.io/badge/PHPUnit-12-3C9CD7?style=flat-square" alt="PHPUnit 12" />
</p>

---

## Features

- **Live Equipment Catalog** — Searchable inventory list with category filters (*Projectors*, *Cables & Adapters*, *Others*) and real-time counter operating status.
- **Multi-Item Loan Requests** — Borrow multiple items under a single loan code with custom item selectors, custom date/time picker, and double-submit protection.
- **Hybrid Verification Flow** — Online loan submission, 30-minute physical pickup window with student ID (KTM) collateral, and photo-verified return workflow.
- **Client-Side Photo Compression** — Automatically resizes and compresses mobile camera return photos before upload to keep transfers fast and reliable.
- **Admin Back-Office (`/admin`)** — Built with Filament v5 for inventory CRUD, loan approval/rejection, return photo & condition verification, overdue WhatsApp follow-up links, and user/role management.

## Getting Started

### Prerequisites

- PHP `>= 8.3` (`pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- Composer
- MySQL / MariaDB

### Local Setup

```sh
git clone https://github.com/kevinaqila/simaris.git
cd simaris
composer install
cp .env.example .env
php artisan key:generate
```

Configure your database credentials in `.env`, then run migrations and seeders:

```sh
php artisan migrate --seed
php artisan serve
```

- **Public Portal**: `http://localhost:8000`
- **Admin Panel**: `http://localhost:8000/admin`

### Default Accounts

| Role | Email | Password |
| :--- | :--- | :--- |
| Admin (Staff) | `admin@admin.com` | `password` |
| Student | `mahasiswa@unesa.ac.id` | `password` |

## Testing

Unit and feature tests run in-memory on SQLite without touching your local database:

```sh
php artisan test
```

## License

MIT &copy; [Tim NusaWorks](https://inventa-si.tech)
