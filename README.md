# AssetFlow

**IT asset lifecycle management**

![Dashboard](docs/images/dashboard.png)

AssetFlow helps IT departments track every piece of hardware they own — from purchase, through assignment, maintenance, and repair, to retirement. It answers questions like: *Where is this laptop? Who has it? Is it still under warranty? How much have we spent repairing it? What's it worth today?*

Built with **Laravel / PHP 8.4**, **Blade + Tailwind CSS + Alpine.js** (Laravel Breeze), and **MySQL**, running in Docker via **Laravel Sail**.

---

## Table of Contents

- [Features](#features)
- [Roles & Permissions](#roles--permissions)
- [Tech Stack](#tech-stack)
- [Getting Started](#getting-started)
- [Demo Accounts](#demo-accounts)
- [Running Tests](#running-tests)
- [REST API](#rest-api)
- [Scheduled Tasks](#scheduled-tasks)
- [Before Real Use](#before-real-use)
- [Troubleshooting](#troubleshooting)
- [Development History](#development-history)
- [Roadmap](#roadmap)
- [License](#license)

---

## Features

| Asset list | Asset profile |
|---|---|
| ![Asset list](docs/images/assets.png) | ![Asset profile](docs/images/asset.png) |

### Core asset management
- **Full CRUD** for Assets, Departments, Vendors, and Employees, protected by Form Requests (validation) and Policies (authorization).
- **Search & filter** assets by tag, hostname, serial number, MAC/IP address, status, or department.
- **Bulk operations** on the asset list: multi-select assets and assign to an employee, change status, change department, or delete (delete is Administrator-only).
- **Bulk import/export**:
  - Import assets from CSV/Excel at `/assets/import` — includes a downloadable template, per-row validation with a report of skipped rows, and automatic lookup of departments/vendors by name.
  - Export the currently filtered asset list at `/assets/export`.
- **QR codes**: every asset gets a unique QR code (SVG, generated on the fly — no GD/Imagick required) at `assets/{asset}/qr-code`. Scanning it opens the asset's full profile page: identification, hardware specs, warranty, assignment, and complete maintenance/repair/movement history.
- **Depreciation calculator**: straight-line book value shown on the asset page and in the Asset Value report. Useful life is configurable in `config/assetflow.php`.

### Maintenance, repairs & movement tracking
Each asset carries three history trails, all accessible from its profile page:

| Module | Route | What it does |
|---|---|---|
| Maintenance records | `assets/{asset}/maintenance-records` | Logs each maintenance job: type, technician, cost, before/after notes, file attachment. |
| Repair tickets | `assets/{asset}/repair-tickets` | Status workflow: **Open → Waiting Parts → In Progress → Completed/Cancelled**, with vendor, cost, and photo. Opening a ticket automatically sets the asset's status to *Repair*; completing or cancelling it reverts the asset to *Available*. |
| Movement history | `assets/{asset}/movements` | Immutable audit trail of location changes (department, building, floor, room) with from/to snapshots. Recording a movement also updates the asset's current location fields. |

### Consumables
Non-asset inventory (mice, cables, toner, etc.) with min/max quantity tracking. Items below their minimum are automatically flagged: a low-stock card and widget appear on the dashboard, and affected rows are highlighted in red.

### Dashboard
- Summary cards: total assets, repairs waiting, low-stock consumables, and more.
- Distribution breakdowns by department, status, category, and manufacturer.
- Activity lists: upcoming warranty expirations, recent assets, recent maintenance, repairs waiting, and a recent-activity feed.

### Audit log
Every create/update/delete on Assets, Employees, Departments, Vendors, Maintenance Records, Repair Tickets, and Consumables is recorded (via `spatie/laravel-activitylog`) with before/after values and the acting user.
- Full log viewer at `/activity-log`, filterable by entity and user — **Administrator only**.
- A "Recent Activity Feed" widget on the dashboard is visible to everyone.

### Notifications
A bell icon in the nav shows an unread badge and dropdown; full history lives at `/notifications`. Two kinds of triggers:

- **Event-driven** (fired immediately via an `AssetObserver`): new asset added, asset assigned.
- **Threshold-driven** (checked daily by a scheduled command — see [Scheduled Tasks](#scheduled-tasks)): warranty expiring soon, consumable low stock, maintenance overdue (180+ days), repair ticket open too long (7+ days). The check is idempotent: it will not re-notify while an earlier notification for the same condition is still unread.

### Reports
Reports module at `/reports` with 10 report types, each with an on-screen preview plus **PDF** and **Excel** export:

1. Assets by Department
2. Warranty Report
3. Asset Value Report (includes depreciated book value)
4. Assets Purchased This Year
5. Maintenance Costs
6. Repair Costs
7. Inventory Summary
8. Consumables Report
9. Employee Assets
10. Lost Assets

All 10 are built on a single generic tabular report service, export class, and PDF template — not 10 duplicated implementations. Reports are viewable by every role.

---

## Roles & Permissions

Role-based access control via `spatie/laravel-permission`. Four roles:

| Capability | Administrator | IT Technician | Manager | Read Only |
|---|:---:|:---:|:---:|:---:|
| View everything (assets, histories, dashboard, reports) | ✅ | ✅ | ✅ | ✅ |
| Create / update records | ✅ | ✅ | ❌ | ❌ |
| Delete records | ✅ | ❌ | ❌ | ❌ |
| View audit log (`/activity-log`) | ✅ | ❌ | ❌ | ❌ |

The Administrator bypasses all policy checks. The same rules apply to the REST API.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel (PHP 8.4) |
| Frontend | Blade templates, Tailwind CSS, Alpine.js (scaffolded by Laravel Breeze) |
| Database | MySQL 8.4 |
| Auth | Laravel Breeze (web) + Laravel Sanctum (API tokens) |
| Roles/permissions | spatie/laravel-permission |
| Audit logging | spatie/laravel-activitylog |
| PDF export | barryvdh/laravel-dompdf |
| Excel/CSV import & export | maatwebsite/excel |
| QR codes | simplesoftwareio/simple-qrcode |
| Dev environment | Docker via Laravel Sail |
| Build tooling | Vite + laravel-vite-plugin |

---

## Getting Started

### Prerequisites
- Docker Desktop (Windows/macOS) or Docker Engine + Compose (Linux). Nothing else — PHP, Composer, Node, and MySQL all run inside the containers.

### Setup

```bash
# 1. Clone and enter the project
git clone https://github.com/malkhurayji/assetflow.git
cd assetflow

# 2. Install PHP dependencies with a throwaway container.
#    This comes first because compose.yaml builds from files inside vendor/.
docker run --rm -v "$(pwd):/var/www/html" -w /var/www/html \
  laravelsail/php84-composer:latest \
  composer install --ignore-platform-reqs

# 3. Create your environment file (the defaults work for local use)
cp .env.example .env

# 4. Build and start the containers
docker compose up -d --build

# 5. Generate the application key
docker compose exec laravel.test php artisan key:generate

# 6. Install JS dependencies and build assets
docker compose exec laravel.test npm install
docker compose exec laravel.test npm run build   # or `npm run dev` while developing

# 7. Create the database schema and demo data
docker compose exec laravel.test php artisan migrate --seed

# 8. Link public storage (for uploaded attachments/photos)
docker compose exec laravel.test php artisan storage:link
```

On Windows, run step 2 in PowerShell and put the command on one line with
`${PWD}` instead of `$(pwd)`, or use WSL.

The app is now running at **http://localhost** (port configurable via `APP_PORT` in `.env`).

> **Tip:** to avoid typing `docker compose exec laravel.test` before every command, you can use Sail's wrapper: `./vendor/bin/sail artisan migrate`, `./vendor/bin/sail npm run dev`, etc.

---

## Demo Accounts

`php artisan migrate --seed` creates one account per role. All passwords are `password`:

| Role | Email | Password |
|---|---|---|
| Administrator | admin@assetflow.test | `password` |
| IT Technician | tech@assetflow.test | `password` |
| Manager | manager@assetflow.test | `password` |
| Read Only | viewer@assetflow.test | `password` |

All demo data is randomly generated. These accounts are for local use only; never seed them on a reachable server.

---

## Running Tests

The automated feature test suite (71 tests) covers CRUD + RBAC for every module, the repair-ticket status-sync workflow, movement/location updates, audit log creation and access control, QR access control, every report's render + PDF + Excel export, notifications (including idempotency), import/export, bulk actions, depreciation math, and the API (auth, RBAC, token revocation).

```bash
docker compose exec laravel.test php artisan test
```

Tests run against a separate `testing` database that Sail creates automatically on first boot.

---

## REST API

A token-authenticated REST API lives under `/api`, secured with **Laravel Sanctum** (Bearer tokens) and governed by the same Policies as the web app.

| Resource | Access |
|---|---|
| Assets | Full CRUD |
| Departments, Vendors, Employees, Consumables | Read-only |

**Getting a token:** log in to the web app, open your **Profile** page, and create an API token there (tokens can also be revoked from the same page).

**Example request:**

```bash
curl http://localhost/api/assets \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

---

## Scheduled Tasks

Threshold-based notifications (expiring warranties, low stock, overdue maintenance, stale repair tickets) are generated by:

```bash
php artisan assetflow:check-notifications
```

It is registered in the Laravel scheduler to run daily. In production, make sure the scheduler itself is running (a cron entry calling `php artisan schedule:run` every minute, or `php artisan schedule:work` in a container). The command is idempotent — running it repeatedly will not create duplicate notifications for a condition that already has an unread one.

---

## Before Real Use

AssetFlow is a portfolio project and has not had an independent security review. Known gaps to close before putting real data in it:

- **Registration is open.** Anyone who can reach `/register` can create an account. New accounts have no role, but view access doesn't require one, so they can read all assets, employees and reports. Remove the registration routes or require a role to view.
- **Maintenance attachments accept any file type** and are stored on the public disk, where anyone with the link can open them. Restrict the types and serve them through an authorized route.
- **Demo passwords** are all `password`.
- **`APP_DEBUG` is on** in `.env.example`. Turn it off outside development.

---

## Troubleshooting

**`tempnam(): file created in the system's temporary directory` / permission errors (Windows + Docker Desktop):**
Bind-mounted files are root-owned inside the container, but PHP runs as the `sail` user, so `storage/` and `bootstrap/cache` must be writable:

```bash
docker compose exec laravel.test chmod -R 777 storage bootstrap/cache
```

**Vite assets not loading:** make sure you ran `npm run build`, or keep `npm run dev` running during development (the Vite dev server is exposed on port 5173).

**MySQL not ready on first boot:** the MySQL container can take ~30 seconds to initialize the first time. If `migrate` fails immediately after `docker compose up -d`, wait a moment and retry.

---

## Development History

The project was built in five phases, each shipped working end-to-end:

1. **MVP walking skeleton** — Auth + RBAC, core CRUD (Departments, Vendors, Employees, Assets), dashboard, search/filter.
2. **Maintenance, repair & movement history** — the three per-asset history modules, including the automatic asset-status sync for repair tickets.
3. **Audit log, consumables & automated tests** — activity logging across all entities, consumables with low-stock detection, first 41 feature tests.
4. **QR codes & reporting** — per-asset QR codes, the 10-report module with PDF/Excel export built on one generic report engine (48 tests).
5. **Notifications, bulk import/export, depreciation & REST API** — the notification center, CSV/Excel import/export, bulk actions, straight-line depreciation, and the Sanctum-secured API (71 tests).

---

## Roadmap

The core modules are complete. Still to do:

- [ ] ER diagram documentation
- [ ] Production deployment guide
- [ ] Dark mode
- [ ] Saved search filters
- [ ] Close registration and restrict attachments (see [Before Real Use](#before-real-use))

---

## License

[MIT](./LICENSE)
