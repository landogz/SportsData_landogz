# SportsData Odds

A Laravel-based web application for **sports betting data and game-day insights** — odds, matchups, 4 Core performance, blog, and email newsletters.

**Tagline:** *Game Day Odds ○ Game Day Insights — Every Edge Imaginable*

---

## Table of contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Environment variables](#environment-variables)
- [Project structure](#project-structure)
- [Development](#development)
- [Key routes](#key-routes)
- [Email sender](#email-sender)
- [Configuration](#configuration)
- [Deployment](#deployment)
- [Troubleshooting](#troubleshooting)
- [License](#license)

---

## Features

### Public

| Area | Description |
|------|-------------|
| **Home** | Hero, PlaybookSports publications, featured content |
| **Blog** | Post listing and detail; comments; latest posts used in email templates |
| **Odds & results** | Odds data, finals, results, standings |
| **Matchups** | NBA, NFL, CFB matchups and lobbies |
| **2 Minutes** | NBA, NFL, CFB, CBB, MLB 2-minute reports |
| **4 Core** | NBA 4 Core, CFB 4 Core, NFL 4 Core — YTD stats and today’s tab settings |
| **Experts / SDXperts** | Expert picks and performance |
| **Members** | Member area, profile, subscriptions, orders, tokens, promo |

### Admin (authentication required)

| Area | Description |
|------|-------------|
| **Dashboard** | Post-login hub and navigation |
| **NBA 4 / CFB 4 / NFL 4** | Tab settings, today’s header (date, middle text, wins/loss), tendencies, boxes |
| **Email list** | CRUD for contacts; unique email validation on create/edit |
| **Email sender** | Bulk send with Dark, Blank, or Custom (Black Book) template; attachments |
| **Blog admin** | Create, edit, delete posts; media upload |
| **Other settings** | SOU, MLB, NFL, CFB, CBB, All Time, 2 Minutes overall, Four Core football, injuries, etc. |

### Tech stack

- **Back end:** PHP 7.3 | 8.0, Laravel 8.x, Laravel Sanctum, Guzzle, Laravel CORS
- **Front end:** Blade, jQuery, CKEditor (email body), Bootstrap-style layout
- **Build:** Laravel Mix (optional; `package.json` present)

---

## Requirements

- **PHP** >= 7.3 with extensions: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML
- **Composer**
- **MySQL** (or another database supported by Laravel)
- **Node.js / npm** — optional, for front-end assets (Laravel Mix)

---

## Installation

### 1. Clone and install PHP dependencies

```bash
git clone <repository-url> sportsdata-odds
cd sportsdata-odds
composer install
```

### 2. Environment file

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configure `.env`

Set at least:

- `APP_NAME`, `APP_URL`, `APP_ENV`
- `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_*`

See [Environment variables](#environment-variables) below.

### 4. Storage and cache

```bash
php artisan storage:link
# Do not run config:cache on production (breaks /picks) - see CLAUDE.md
```

### 5. Database

```bash
php artisan migrate
```

Optional seed:

```bash
php artisan db:seed
```

### 6. Run the application

```bash
php artisan serve
```

Open **http://127.0.0.1:8000**. The root `/` redirects to `/home`.

### 7. Front-end assets (optional)

If you change JS/CSS built by Mix:

```bash
npm install
npm run dev
# or for production: npm run production
```

---

## Environment variables

| Variable | Purpose |
|----------|---------|
| `APP_NAME` | Application name |
| `APP_ENV` | `local`, `staging`, `production` |
| `APP_DEBUG` | `true` / `false` |
| `APP_URL` | Base URL (e.g. `https://sportsdata.com`) — used in emails and links |
| `DB_CONNECTION` | Usually `mysql` |
| `DB_*` | Database host, port, database name, user, password |
| `MAIL_MAILER` | e.g. `smtp` |
| `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` | SMTP (or driver) settings |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | Default “From” for outgoing email |

---

## Project structure

```
sportsdata-odds/
├── app/
│   ├── Http/Controllers/   # AdminController, EmailSenderController, OddsController, etc.
│   ├── Mail/               # BulkEmail mailable
│   ├── Models/             # BlogPost, EmailList, User, Nba4, Odds, Teams, etc.
│   └── ...
├── config/                 # Laravel and app config
├── database/migrations/    # Schema migrations
├── public/                 # Entry point, assets
├── resources/
│   ├── views/
│   │   ├── auth/           # Login, dashboard, email-sender, email-list
│   │   ├── emails/         # bulk-email, bulk-email-blank, bulk-email-blackbook
│   │   └── pages/          # Home, blog, matchups, etc.
│   └── ...
├── routes/
│   └── web.php             # Web routes (~700+ lines)
├── .env.example
├── composer.json
├── package.json
└── README.md
```

---

## Development

### Run the dev server

```bash
php artisan serve
```

Server runs at **http://127.0.0.1:8000** by default.

### Stop all `php artisan serve` processes (Windows PowerShell)

```powershell
Get-CimInstance Win32_Process -Filter "Name='php.exe'" | Where-Object { $_.CommandLine -match 'artisan.*serve' } | ForEach-Object { Stop-Process -Id $_.ProcessId -Force }
```

### Rebuild config and caches

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### Run migrations

```bash
php artisan migrate
# Rollback last batch: php artisan migrate:rollback
```

---

## Key routes

| Purpose | Route(s) |
|--------|-----------|
| Home | `/`, `/home` |
| Blog | `/blog`, `/blog/{id}` |
| Odds / results | `/odds`, `/results`, `/finals`, `/allodds` |
| 4 Core (public) | `/nba4core`, `/cfb4core`, `/nfl4core` |
| 2 Minutes | `/nba2mins`, `/nfl2mins`, `/cfb2mins`, `/cbb2mins`, `/mlb2mins`, etc. |
| Matchups | `/matchup`, `/nbamatchup`, `/nflmatchuptom`, etc. |
| Auth | `/login`, `/register`, `/dashboard` |
| Admin 4 Core | `/nba4`, `/cfb4`, `/nfl4` (auth) |
| Email list | `/email-list`, `/email-list/create`, etc. (auth) |
| Email sender | `/email-sender` (auth) |
| Custom email preview | `/email-template/blackbook-preview` (auth) |

---

## Email sender

- **Templates:** Dark (header/footer), Blank (body only), Custom (Black Book layout).
- **Custom template** content:
  - Hero: logo, “SportsData ODDS”, “Every Edge Imaginable”, “Game Day Odds ○ Game Day Insights”.
  - What’s Trending: latest 2 blog posts (title, date, excerpt, “Read Full Blog →” to `https://sportsdata.com/blog/{id}`).
  - PlaybookSports publications (bullets + “Shop Publications Now”).
  - 2026 YTD — Core Performance: NBA 4 Core, CFB 4 Core, NFL 4 Core cards with date, middle text, and wins/loss from today’s tab settings (`nba4s`, `cfb4s`, `nfl4s` where `team_id = 0`, `game = 'today'`).
  - Footer: “Thanks 4 Playing”, legal line, ©, unsubscribe note.
- Middle text from the database is normalized so `&nbsp` / `&nbsp;` render as spaces in the email.
- Attachments are supported for all templates. When Custom is selected, the description field is disabled; body is sent empty and the template content is used as-is.

---

## Configuration

- **Mail:** `config/mail.php` and `.env` `MAIL_*`. Must be set for email sender to deliver.
- **App URL:** `APP_URL` should match the site (e.g. production domain) so links in emails and redirects are correct.
- **Session / auth:** Laravel default session and auth config; admin routes use `auth` middleware.

---

## Deployment

1. Set `APP_ENV=production`, `APP_DEBUG=false`, and a strong `APP_KEY`.
2. Point document root to `public/`.
3. Run `composer install --no-dev`, `php artisan migrate --force`, `php artisan view:cache`. Do not run `config:cache` or `route:cache` (breaks `/picks`, see `CLAUDE.md`).
4. Ensure storage is writable: `storage/`, `bootstrap/cache/`.
5. Configure queue worker or scheduler if you add queues/cron later.
6. Use HTTPS and a valid `APP_URL` in production.

---

## Troubleshooting

| Issue | Suggestion |
|-------|------------|
| 500 / white screen | Check `storage/logs/laravel.log`; ensure `storage/` and `bootstrap/cache/` are writable; run `php artisan config:clear`. |
| Emails not sending | Verify `MAIL_*` in `.env` and that the mail driver (e.g. SMTP) is reachable. |
| “&nbsp” showing in email | Middle content is normalized in code; ensure you’re on the latest `EmailSenderController` and preview route that use `$normalizeMiddle`. |
| Links point to wrong domain | Set `APP_URL` in `.env` to the correct base URL. |
| Class / view not found | Run `composer dump-autoload`, `php artisan config:clear`, `php artisan view:clear`. |

---

## License

This project is proprietary. All rights reserved.
