# Setup and Configuration Manual

This document covers local setup, required dependencies, environment configuration, and first-run validation.

## 1. Prerequisites

Install the following:
- PHP 8.2 or newer
- Composer
- Node.js 18+ and npm

## 2. Installation Steps

Place the provided project folder in your web root (example: C:\xampp\htdocs\wapp-AssetLab), then open a terminal in that folder.

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate
```

## 3. Database Setup

Default setup uses SQLite.

Turnover-ready database baseline:
- The clean schema baseline is stored in database/schema/sqlite-schema.sql.
- The previous migration history is archived in Migrations (New) as backup.
- For new system setup, use the baseline flow below.

```bash
# Ensure this file exists when using SQLite:
# database/database.sqlite

php artisan migrate --seed
```

Note:
- Do not move archived files from Migrations (New) back into database/migrations unless you intentionally want to restore the legacy migration sequence.

For MySQL/PostgreSQL, update .env DB variables:
- DB_CONNECTION
- DB_HOST
- DB_PORT
- DB_DATABASE
- DB_USERNAME
- DB_PASSWORD

## 4. Build Assets

```bash
npm run build
```

For active development with hot reload:

```bash
npm run dev
```

## 5. Start the Application

```bash
php artisan serve
```

Open:
- http://localhost:8000

## 6. Combined Dev Runtime

To run app server, queue listener, log tailing, and Vite together:

```bash
composer run dev
```

## 7. Environment Variables Checklist

Core app:
- APP_NAME
- APP_ENV
- APP_DEBUG
- APP_URL
- APP_TIMEZONE

Database:
- DB_CONNECTION
- DB_DATABASE (or host credentials for MySQL/PostgreSQL)

Queue:
- QUEUE_CONNECTION (default: database)

Mail:
- MAIL_MAILER
- MAIL_HOST
- MAIL_PORT
- MAIL_USERNAME
- MAIL_PASSWORD
- MAIL_FROM_ADDRESS
- MAIL_FROM_NAME

## 8. Mail Configuration Notes

Local/dev:
- MAIL_MAILER=log is acceptable for non-delivery testing.

Staging/production:
- Use SMTP or Mailgun.
- Validate sender address/domain policies.

## 9. First-Run Validation Checklist

1. Can open login and register pages.
2. Can register a user and receive verification flow.
3. Can login as admin and access dashboard.
4. Can load equipment and laboratory pages without error.
5. Queue listener is running (if async notifications are used).
