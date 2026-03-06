# Pro Bros Providore CRM

Full-stack CRM application built with Laravel 12 + React 18, bundled via Vite.

## Tech Stack

- **Backend**: Laravel 12, MySQL, Sanctum (token auth), Spatie Permission
- **Frontend**: React 18, TypeScript, TailwindCSS, React Router, React Query, Recharts
- **Build Tool**: Vite + laravel-vite-plugin

## Prerequisites

- PHP >= 8.2
- Composer
- Node.js >= 18 & npm
- MySQL

## Setup & Run

### 1. Install dependencies

```bash
composer install
npm install
```

### 2. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` sesuai database MySQL kamu:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=probros_crm
DB_USERNAME=root
DB_PASSWORD=

VITE_API_URL=http://localhost:8000/api
```

### 3. Setup database

```bash
mysql -u root -p -e "CREATE DATABASE probros_crm;"
php artisan migrate
php artisan db:seed
```

### 4. Jalankan development server

Buka **2 terminal** secara bersamaan:

```bash
# Terminal 1 — Laravel backend
php artisan serve
```

```bash
# Terminal 2 — Vite (frontend dev server + HMR)
npm run dev
```

Buka browser ke: **http://localhost:8000**

### 5. Build untuk production

```bash
npm run build
php artisan serve
```

Setelah build, cukup jalankan Laravel saja — asset frontend sudah di-bundle ke `public/build/`.

## Default Login

| Role  | Email              | Password |
|-------|--------------------|----------|
| Admin | admin@probros.com  | password |
| Sales | rana@probros.com   | password |
| Sales | budi@probros.com   | password |
| Sales | sari@probros.com   | password |

## Fitur Utama

- **Dashboard** — Sales pipeline (Kanban drag & drop), commission overview
- **Contacts** — CRUD kontak + activity logging
- **Companies** — CRUD perusahaan, filter by area
- **Areas** — Manajemen area distribusi
- **Deals** — CRUD deals, pipeline stage management, auto-commission
- **Commissions** — Review & approve commission (0.5% dari revenue)
- **Reports** — Activity trends (chart), recent activity log

## Deal Status Lifecycle

```
Lead → Contacted → Qualified → Quotes Sent → Trial Order → Active Customer → Retained/Growing
                                                                             ↘ Lost Customer
```

Ketika deal masuk status `active_customer`, commission 0.5% otomatis dihitung.

## API Endpoints

### Auth

| Method | Endpoint       | Description           |
|--------|----------------|-----------------------|
| POST   | /api/login     | Login & get token     |
| POST   | /api/register  | Register user         |
| POST   | /api/logout    | Logout (revoke token) |
| GET    | /api/user      | Current user info     |

### Resources (CRUD)

| Resource   | Base Endpoint      | Notes                         |
|------------|--------------------|-------------------------------|
| Companies  | /api/companies     | Filter: `area_id`             |
| Contacts   | /api/contacts      | Filter: `company_id`, `search`|
| Deals      | /api/deals         | Sales: own only, Admin: all   |
| Areas      | /api/areas         | Admin only                    |

### Others

| Method | Endpoint                     | Description          |
|--------|------------------------------|----------------------|
| GET    | /api/dashboard-stats         | Dashboard statistics |
| GET    | /api/deals/{id}/activities   | Deal activity log    |
| POST   | /api/deals/{id}/activities   | Log new activity     |
| GET    | /api/commissions             | List commissions     |
| GET    | /api/commissions/summary     | Commission summary   |
| PATCH  | /api/commissions/{id}/pay    | Mark as paid         |
| GET    | /api/reports                 | Reports (param: `period`) |

## Testing

```bash
php artisan test
```
