# Online Resort Management System (ORMS)

A full-stack PHP & **Cloudflare D1 (SQLite)** web application for managing resort rooms, activities, guest reservations, inquiries, reports, and staff accounts — containerized with Docker and ready for deployment on **Render**.

## Features

- **Public Resort Portal**
  - Home page with dynamic hero banner and editable welcome content
  - Room catalog with keyword search and **live date-availability filtering**
  - Room detail pages with **real-time reservation booking** (date validation, overlap prevention, auto-generated reservation codes like `202612-0001`)
  - Resort activities showcase with detail modal
  - About Us & Contact Us pages with live inquiry submission
- **Admin & Staff Panel (`/admin`)**
  - Role-based dashboard with live Cloudflare D1 summary metrics (active/inactive rooms, pending/confirmed/cancelled reservations, active/inactive activities, unread inquiries)
  - Reservations management: view estimated stay total, confirm/cancel/pending status updates, delete
  - Inquiries inbox: auto-mark as read on view, delete
  - Activities CRUD with image upload & resizing (GD) and rich text descriptions
  - Date-range Reservation Reports with print-ready view
  - **Administrator-only** maintenance:
    - Rooms CRUD with image upload & status management
    - System Users CRUD & verification (bcrypt passwords)
    - Resort Settings (name, contact info, logo, cover, welcome & about content persisted in D1)
- **Health Endpoint**
  - `/health.php` pings Cloudflare D1 and returns HTTP `200` JSON `{"status":"ok","database":"connected"}`

## Tech Stack

- **Backend:** PHP 8.2 (Apache) — compatible with PHP 7.4+ locally
- **Database:** Cloudflare D1 (SQLite via REST API `/query` client with parameterized `?` bindings and `batch()`)
- **Frontend:** AdminLTE 3, Bootstrap 4, jQuery, DataTables, Select2, Summernote, SweetAlert2, Font Awesome (all bundled locally under `plugins/` & `dist/`)
- **Deployment:** Docker on Render (`render.yaml`)

## Default Seeded Accounts

Change these passwords immediately after your first login in production.

| Role | Username | Password |
| :--- | :--- | :--- |
| Administrator (`type = 1`) | `admin` | `Admin@12345` |
| Staff (`type = 2`) | `cblake` | `Staff@12345` |

## Project Structure

```text
├── admin/                  # Admin & staff panel pages and modals
├── classes/                # DBConnection, Login, Master, SystemSettings, Users
├── dist/                   # Bundled AdminLTE CSS/JS/images
├── includes/
│   ├── D1Client.php        # Cloudflare D1 REST API client (curl + stream fallback)
│   ├── env.php             # .env loader (CLOUDFLARE_* and CF_* support)
│   └── security.php        # Secure sessions, escaping, HTML sanitizer, RBAC, uploads
├── inc/                    # Shared public header, navbar, footer
├── plugins/                # Bundled frontend libraries (jQuery, Bootstrap, etc.)
├── uploads/                # Uploaded avatars, room/activity images, logo, cover
├── .dockerignore
├── .env.example
├── .gitignore
├── .htaccess               # Blocks .env, *.sql, includes/, database/
├── Dockerfile              # php:8.2-apache with GD, rewrite, headers, $PORT binding
├── health.php              # Render health check endpoint
├── render.yaml             # Render Docker blueprint
└── schema.sql              # Cloudflare D1 SQLite schema & sample seed data
```

## Security Highlights

- **Parameterized SQL Everywhere:** All queries use `?` bindings via `D1Client` — zero string-concatenated SQL.
- **Bcrypt Passwords:** All accounts use `password_hash(..., PASSWORD_BCRYPT)` and `password_verify()`. Session IDs regenerate on login.
- **Role-Based Authorization:** Server-side checks protect every admin/staff page, modal include, and AJAX endpoint (`require_staff_auth` / `require_admin_auth`).
- **LFI & File-Write Protection:** Strict `?page=` allowlists on both public and admin routers; CMS content keys allowlisted to `welcome` and `about_us`.
- **XSS & Upload Safety:** Output escaped with `esc()`, rich HTML sanitized with `sanitize_rich_html()`, and image uploads validated by MIME type, size, and `getimagesize()`.
- **Secure Sessions:** Proxy-aware HTTPS detection (`X-Forwarded-Proto`), `HttpOnly`, `SameSite=Lax`, and strict mode enabled.
- **Apache Hardening:** `.htaccess` blocks HTTP access to `.env`, `schema.sql`, `includes/`, `database/`, and config files.

## Environment Variables

Both `CLOUDFLARE_*` and `CF_*` naming conventions are supported:

```env
CLOUDFLARE_ACCOUNT_ID=your_cloudflare_account_id
CLOUDFLARE_API_TOKEN=your_cloudflare_api_token
CLOUDFLARE_D1_DATABASE_ID=your_d1_database_id
APP_TIMEZONE=Asia/Kolkata
```

## Local Development

1. Copy `.env.example` to `.env` and fill in your Cloudflare D1 credentials.
2. Apply `schema.sql` to your Cloudflare D1 database (via Wrangler CLI or Cloudflare Dashboard Console — do **not** wrap in `BEGIN TRANSACTION` / `COMMIT`).
3. Start the built-in PHP server:
   ```bash
   php -S 127.0.0.1:8080
   ```
4. Visit `http://127.0.0.1:8080` (public portal), `http://127.0.0.1:8080/admin/` (admin panel), and `http://127.0.0.1:8080/health.php`.

## Deploying on Render (Docker)

1. Push this repository to GitHub.
2. On [Render](https://render.com), click **New + -> Web Service** and connect the repository.
3. Render automatically detects `Dockerfile` (and `render.yaml`):
   - **Runtime:** Docker
   - **Health Check Path:** `/health.php`
4. Open **Environment -> Add from .env** and paste your Cloudflare D1 environment variables (`CLOUDFLARE_ACCOUNT_ID`, `CLOUDFLARE_API_TOKEN`, `CLOUDFLARE_D1_DATABASE_ID`, `APP_TIMEZONE`).
5. Click **Create Web Service** / **Deploy** and verify `/health.php` returns `{"status":"ok","database":"connected"}`.
