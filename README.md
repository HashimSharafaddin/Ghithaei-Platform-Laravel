# Health Platform

This repository hosts the **Health Platform (Ghithaei)** — a web system for **health education and self-monitoring** for people with **diabetes**, **hypertension**, or **both**. It includes separate experiences for **administrators** (content and settings) and **patients** (dashboard, readings, tips, articles, foods), with **Arabic/English** support and **light/dark** themes.

---

## Repository layout

| Path | Description |
|------|-------------|
| **`ghithaei/`** | **Laravel 12** application (PHP, Blade, Vite). All setup, migrations, seeders, and deployment steps apply **inside this directory**. |

**→ Full technical documentation** (aims, features, data model, data flow, Laragon & production setup, testing): **[`ghithaei/README.md`](ghithaei/README.md)**

---

## Quick start

All commands below assume you open a terminal in **`ghithaei/`**:

```bash
cd ghithaei
copy .env.example .env    # Windows — use cp on Linux/macOS
composer install
npm install
php artisan key:generate
php artisan migrate
php artisan db:seed
npm run dev               # or npm run build for production assets
```

Point your web server document root at **`ghithaei/public`** (e.g. Laragon virtual host).

Default admin seed (change in production): see **`ghithaei/database/seeders/AdminSeeder.php`**.

---

## Requirements (summary)

- **PHP** ^8.2 (Laravel app); dev test runner may need **PHP 8.3+** depending on PHPUnit
- **Composer**, **Node.js** / **npm**
- **MySQL** / **MariaDB** (or SQLite for tests)

---

## Documentation index

| Topic | Where |
|--------|--------|
| Detailed aims, features, architecture, DB schema, routes | [`ghithaei/README.md`](ghithaei/README.md) |
| Environment example | [`ghithaei/.env.example`](ghithaei/.env.example) |
| Web routes | [`ghithaei/routes/web.php`](ghithaei/routes/web.php) |
| Migrations | [`ghithaei/database/migrations/`](ghithaei/database/migrations/) |

---

## License

The Laravel application follows the **MIT** license inherited from the Laravel skeleton unless your team adds other terms.
