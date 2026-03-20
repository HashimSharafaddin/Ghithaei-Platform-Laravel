# Health Platform (Ghithaei)

A **Laravel 12** web application for **health education and self-monitoring**, aimed at patients living with **diabetes**, **hypertension**, or **both**. The platform separates **administrator** tooling (content and configuration) from **patient** experiences (dashboard, readings, personalized tips, articles, and food guidance). The UI supports **Arabic and English**, **light/dark themes**, and responsive layouts.

> **Repository layout:** When this app lives under `health_platform/ghithaei/`, the parent folder has a short overview and pointers here — see **[`../README.md`](../README.md)** (Health Platform root).

---

## Table of contents

1. [Project aims](#1-project-aims)
2. [Key features](#2-key-features)
3. [Technical stack](#3-technical-stack)
4. [Architecture & data flow](#4-architecture--data-flow)
5. [Data structure (database)](#5-data-structure-database)
6. [Application routes (summary)](#6-application-routes-summary)
7. [Local setup — Laragon (Windows)](#7-local-setup--laragon-windows)
8. [Production setup — hosting server](#8-production-setup--hosting-server)
9. [Testing & quality](#9-testing--quality)
10. [Security & operations notes](#10-security--operations-notes)

---

## 1. Project aims

| Goal | Description |
|------|-------------|
| **Patient empowerment** | Let patients log **blood sugar** and **blood pressure** readings, see **trends (last 7 days)** aligned with their **declared disease type**, and access curated **tips**, **articles**, and **foods**. |
| **Personalization** | Filter content (tips, articles) by **disease type** (`diabetes`, `hypertension`, `both`) and show chart series only relevant to the patient’s profile. |
| **Administration** | Provide a single **admin** area to manage **food categories**, **foods**, **articles**, **tips**, **system settings** (thresholds, branding/contact), and to **view patient lists/detail**. |
| **Localization & UX** | Session-based **locale** (`ar` / `en`), RTL-aware layouts, and **theme** switching for usability across devices. |

---

## 2. Key features

### 2.1 Public

- **Welcome** landing page.
- **Locale switch** (`/locale/{locale}`) persisting language in session via middleware.

### 2.2 Administrator (`/admin`)

- **Authentication**: login / logout (session guard `admin`).
- **Dashboard**: high-level statistics and content analytics (e.g. recent articles/foods, charts).
- **Profile**: **password change only** (current password + new password confirmation).
- **CRUD**
  - **Food categories** (`food_categories`)
  - **Foods** (`foods`) with images, GI/sodium flags, diabetes/hypertension allowances, health score and impact metadata.
  - **Articles** with images, target disease, age range, reading time, difficulty, tags.
  - **Tips** with disease type, optional age and glucose/blood-pressure bands for targeting.
- **System settings**: key/value settings (e.g. sugar/pressure thresholds, platform name, contact).
- **Patients**: index and **read-only** show view for monitoring registered patients.

### 2.3 Patient (`/patient`)

- **Registration** (multi-step): account + **profile** (`disease_type`, targets, lifestyle fields, etc.).
- **Authentication**: login / logout (session guard `patient`).
- **Dashboard**:
  - Summary of latest readings and **status** messaging.
  - **Reading trends chart (7 days)** — datasets depend on `patient_profiles.disease_type` (sugar only, pressure only, or both).
  - Tips, alerts, article snippets, food highlights, insights/recommendation blocks (where implemented).
- **Readings**: list + **create** readings (blood sugar, systolic/diastolic, timestamp).
- **Tips / Foods / Articles**: browse + article detail.
- **Alerts**: view health alert definitions configured by admins.
- **Profile**: view and update patient profile data.

### 2.4 Default seeded data

- **`AdminSeeder`**: default super admin (see [Setup](#7-local-setup--laragon-windows) for credentials you define in documentation — change after first login in production).
- **`SystemSettingSeeder`**: default medical thresholds and platform contact/name keys in `system_settings`.

---

## 3. Technical stack

| Layer | Technology |
|--------|------------|
| **Backend** | PHP **^8.2**, Laravel **12** |
| **Database** | MySQL (recommended), SQLite supported for tests |
| **Frontend assets** | Vite **7**, Tailwind **4**, Alpine.js, Chart.js (CDN on patient dashboard chart) |
| **Auth** | Laravel session guards: `admin`, `patient` (`config/auth.php`) |
| **Testing (dev)** | Pest / PHPUnit (see [Testing](#9-testing--quality)) |

---

## 4. Architecture & data flow

### 4.1 High-level request flow

```text
Browser
   │
   ▼
┌──────────────────────────────────────────────────────────────┐
│  Laravel HTTP Kernel (web middleware)                         │
│  • Encrypt cookies, session, CSRF, etc.                     │
│  • SetLocale: reads session "locale" → App::setLocale()       │
└───────────────────────────┬──────────────────────────────────┘
                            ▼
┌──────────────────────────────────────────────────────────────┐
│  routes/web.php                                               │
│  • /           → WelcomeController                            │
│  • /admin/*    → auth:admin (except guest login routes)       │
│  • /patient/*  → auth:patient (except guest auth routes)      │
└───────────────────────────┬──────────────────────────────────┘
                            ▼
┌──────────────────────────────────────────────────────────────┐
│  Controller → Eloquent Models → MySQL                         │
│  • Validates input, stores uploads under public/uploads/...    │
│  • Redirects + session flash messages                        │
└───────────────────────────┬──────────────────────────────────┘
                            ▼
                        Blade views (admin / patient layouts)
```

### 4.2 Authentication & authorization

- **Two user tables**: `admins`, `patients` — no shared guard.
- Middleware **`auth:admin`** and **`auth:guest`** equivalents protect `/admin` and `/patient` route groups.
- **Patient dashboard** reads `Auth::guard('patient')->user()` and **`patient_profiles.disease_type`** to filter content and chart series.

### 4.3 Content personalization flow (patient)

```text
patient_profiles.disease_type
        │
        ├── diabetes      → tips/articles: diabetes OR both
        │                   chart: blood sugar series only
        │
        ├── hypertension  → tips/articles: hypertension OR both
        │                   chart: systolic + diastolic series only
        │
        └── both          → tips/articles: matching type OR both
                            chart: sugar + systolic + diastolic
```

### 4.4 File uploads

- Admin controllers may store images under **`public/uploads/{folder}/`** (e.g. articles, foods).  
- Ensure **`public/storage`** symlink is used only if you adopt `storage/app/public` — this project often writes directly under `public/uploads`.

---

## 5. Data structure (database)

The schema evolves through migrations under `database/migrations`. Core entities:

### 5.1 Identity & profiles

| Table | Purpose |
|-------|---------|
| **admins** | Admin users: name, email, password, optional `role` string, `status`. |
| **patients** | Patient accounts: name, email, password, status. |
| **patient_profiles** | One-to-one health profile: age, weight, `disease_type`, diagnosis, activity, JSON/text lists (preferences, allergies, medications), target glucose and BP ranges. |
| **users** | Default Laravel table (optional; seed may create a sample user — not required for app operation). |

### 5.2 Clinical readings & intelligence

| Table | Purpose |
|-------|---------|
| **health_readings** | Per-patient readings: `blood_sugar`, `systolic_pressure`, `diastolic_pressure`, `reading_time`, optional status fields (`status`, `sugar_status`, `pressure_status`). |
| **recommendations** | Patient-scoped suggestions linking to content types (`food`, `article`, `tip`) via `reference_id`, priority, read flag. |
| **health_insights** | Patient-scoped textual insights (`insight_type`, `message`, optional `value`/`meta`). |

### 5.3 Nutrition content

| Table | Purpose |
|-------|---------|
| **food_categories** | Category name, description, optional `image`. |
| **foods** | Belongs to category; description, optional `image`, GI, sodium; flags for diabetes/hypertension; `health_score`, `sugar_impact`, `pressure_impact`, recommendation text fields. |

### 5.4 Educational & operational content

| Table | Purpose |
|-------|---------|
| **articles** | Title, content, optional image, `target_disease`, `target_age_group`, `reading_time`, `difficulty_level`, `tags` (stored as text/JSON depending on app casting). |
| **tips** | Title, content, `disease_type`, age bounds, optional glucose and **blood pressure** bounds for targeting. |
| **alerts** | Title, message, `alert_type`, optional numeric min/max for rule display. |
| **system_settings** | Key/value pairs (`setting_key` unique) for thresholds and platform metadata. |

### 5.5 Infrastructure tables

| Table | Purpose |
|-------|---------|
| **cache**, **jobs**, **sessions** (if configured) | Laravel framework support when using database cache/queue/session drivers. |

### 5.6 Entity relationships (conceptual)

```text
patients 1 ── 1 patient_profiles
patients 1 ── * health_readings
patients 1 ── * recommendations
patients 1 ── * health_insights

food_categories 1 ── * foods

articles / tips / alerts / system_settings → standalone (referenced by IDs or keys)
```

---

## 6. Application routes (summary)

| Prefix | Auth | Main functions |
|--------|------|----------------|
| `/` | Public | Welcome |
| `/admin/login`, `POST /admin/login` | Guest admin | Admin login |
| `/admin/*` | `auth:admin` | Dashboard, profile (password), CRUD resources, system settings, patients |
| `/patient/register`, `/patient/login` | Guest patient | Register / login |
| `/patient/*` | `auth:patient` | Dashboard, profile, readings, tips, foods, articles, alerts |

> **Note:** Additional `GET` logout routes may exist for convenience during testing. For production, prefer **POST** logout with CSRF from your forms.

---

## 7. Local setup — Laragon (Windows)

### 7.1 Prerequisites

- **Laragon** (Full) with **PHP 8.2+** (match `composer.json`; for running full PHPUnit 12 dev stack, **PHP 8.3+** may be required by `phpunit/phpunit`).
- **Composer** (bundled or global).
- **Node.js LTS** (for Vite).
- **MySQL** / **MariaDB** (Laragon default).

### 7.2 Clone / open the project

Place the application in a folder served by Laragon, e.g.:

```text
C:\laragon\www\health_platform\ghithaei
```

### 7.3 Create a virtual host (optional but recommended)

1. Laragon → **Menu** → **Apache** → **sites-enabled** (or use Laragon *Quick add*).
2. Point document root to the **`public`** directory of this project:

   ```text
   C:\laragon\www\health_platform\ghithaei\public
   ```

3. Example local URL: `http://ghithaei.test` or `http://health_platform.test` (update `APP_URL` accordingly).

### 7.4 PHP & extensions

Enable typical extensions in `php.ini`:

- `openssl`, `pdo`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `curl`

Restart Apache/NGINX in Laragon after changes.

### 7.5 Create the database

Using **HeidiSQL**, **MySQL CLI**, or Laragon:

```sql
CREATE DATABASE ghithaei_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 7.6 Environment file

```bash
cd C:\laragon\www\health_platform\ghithaei
copy .env.example .env
```

Edit **`.env`** (minimal):

```env
APP_NAME="Health Platform"
APP_URL=http://ghithaei.test
APP_LOCALE=ar
APP_FALLBACK_LOCALE=en

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ghithaei_db
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

Generate key:

```bash
php artisan key:generate
```

### 7.7 Install dependencies

```bash
composer install
npm install
```

### 7.8 Run migrations (and seed)

```bash
php artisan migrate
php artisan db:seed
```

Default seeders typically include **admin** and **system settings**.  
If `DatabaseSeeder` also seeds a sample `User`, ensure your environment is acceptable or adjust `DatabaseSeeder.php` for production clones.

### 7.9 Sessions / cache tables (if using database driver)

If `SESSION_DRIVER=database` (as in `.env.example`), ensure the sessions table exists (Laravel default migrations include session support when published). If migrations fail for missing `sessions`, publish session migration or switch to `SESSION_DRIVER=file` for local dev.

### 7.10 Build front-end assets

Development (hot reload):

```bash
npm run dev
```

Production-style build:

```bash
npm run build
```

### 7.11 Default admin access (after seed)

The **`AdminSeeder`** defines a default administrator (email `admin@admin.com`, password **change in production**).  
**Immediately change** this password on any shared or internet-facing environment.

**Patient** accounts are created through **`/patient/register`**.

---

## 8. Production setup — hosting server

Below is a typical **Linux** deployment (VPS / shared cloud). Adapt paths and web server to your host.

### 8.1 Server requirements

- **PHP** ≥ **8.2** with required extensions (same as local).
- **Composer** 2.x
- **Node.js** + **npm** (on build server or CI; not strictly needed on production if you deploy built assets only)
- **MySQL** 8+ or **MariaDB** 10.6+
- **Web server**: **NGINX** or **Apache**
- TLS certificate (**Let’s Encrypt** recommended)

### 8.2 Deploy code

```bash
cd /var/www
git clone <your-repo> health-platform
cd health-platform/ghithaei   # if repo root contains the Laravel app in a subfolder
composer install --no-dev --optimize-autoloader
```

Or upload release artifacts with `vendor/` and `public/build/` pre-built.

### 8.3 Environment

```bash
cp .env.example .env
nano .env
```

Production-oriented settings:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database
```

```bash
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force   # only if you intend to seed production (usually avoid; load admin manually)
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 8.4 File permissions

Point the web root to **`public/`**.

```bash
chown -R www-data:www-data /var/www/health-platform/ghithaei/storage /var/www/health-platform/ghithaei/bootstrap/cache
find storage bootstrap/cache -type d -exec chmod 775 {} \;
```

Ensure **`public/uploads`** is writable if admins upload images to that path.

### 8.5 NGINX example

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/health-platform/ghithaei/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }
}
```

Enable HTTPS (`listen 443 ssl`) with certificates and redirect HTTP→HTTPS.

### 8.6 Queue worker (optional)

If you move mail/notifications to queues:

```bash
php artisan queue:work --daemon
```

Supervisor or systemd unit recommended.

### 8.7 Scheduler (optional)

Add cron:

```cron
* * * * * cd /var/www/health-platform/ghithaei && php artisan schedule:run >> /dev/null 2>&1
```

Only needed if you schedule Laravel tasks.

### 8.8 Post-deploy checklist

- [ ] `APP_DEBUG=false`, strong `APP_KEY`
- [ ] Secure DB credentials; dedicated DB user with least privilege
- [ ] Change default **admin** password; consider removing open registration or adding verification
- [ ] Restrict or remove **GET** logout routes if present
- [ ] Configure mail / SMS if you add notifications
- [ ] Off-site backups for database and `public/uploads`

---

## 9. Testing & quality

```bash
php artisan test
```

The project includes **Pest** / **PHPUnit**. Some PHPUnit 12 environments require **PHP 8.3+** and a complete Composer autoload (see project’s `phpunit.xml` and `tests/bootstrap.php` if present).

Code style (optional):

```bash
./vendor/bin/pint
```

---

## 10. Security & operations notes

- **CSRF**: Web forms use Laravel CSRF tokens; ensure `@csrf` in Blade forms.
- **Passwords**: Hashed via Laravel hashing; enforce strong passwords in production via validation rules.
- **Uploads**: Validate MIME types and sizes in controllers; never execute uploaded files.
- **Session fixation**: Login controllers regenerate session on success.
- **HTTPS**: Use TLS in production; set `SESSION_SECURE_COOKIE=true` when on HTTPS only.

---

## License

This application is based on the **MIT-licensed** Laravel skeleton; your organization may apply additional terms for deployment.

---

## Support / contribution

Document internal contacts or issue tracker links here for your team.
