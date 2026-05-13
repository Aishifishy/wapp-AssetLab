# Software User Manual Guide

## Introduction

AssetLab is an integrated web application for managing equipment borrowing and computer laboratory reservations in an academic environment.

It supports multiple user roles, request approval workflows, schedule conflict checks, and email notifications for request updates.

This guide is intended for:
- End users (students, faculty, staff)
- Administrators and super administrators
- IT support and deployment teams

## System Requirements

### Minimum Requirements

- PHP 8.2 or higher
- Composer (latest stable)
- Node.js 18+ and npm
- SQLite (default) or MySQL/PostgreSQL
- Web server environment (Apache/Nginx, or local development stack like XAMPP)
- Modern browser (Chrome, Edge, Firefox, Safari)

Recommended:
- At least 8 GB RAM for smoother local builds and database operations
- Stable internet connection for npm/composer package installation

### Supported Platforms

Server/Development:
- Windows
- Linux
- macOS

Browser:
- Google Chrome (recommended)
- Microsoft Edge
- Mozilla Firefox
- Safari

## Installation and Setup

### Download Instructions / Installation Steps

1. Obtain the provided project package and extract it to your web root.
Example path on Windows:
- C:\xampp\htdocs\wapp-AssetLab

2. Open a terminal in the project folder.

3. Install backend and frontend dependencies.

```bash
composer install
npm install
```

4. Create environment configuration and app key.

```bash
cp .env.example .env
php artisan key:generate
```

5. Configure database in .env.
Default setup uses SQLite:
- DB_CONNECTION=sqlite
- DB_DATABASE=database/database.sqlite

6. Run database setup.

```bash
php artisan migrate --seed
```

7. Build frontend assets.

```bash
npm run build
```

8. Start the application.

```bash
php artisan serve
```

9. Access the system at:
- http://localhost:8000

Default seeded super admin account:
- Email: superadmin@assetlab.com
- Password: password123

## System Overview

### What It Can Do

AssetLab provides a centralized workflow for:
- Equipment inventory management
- Equipment borrowing requests and returns
- Computer laboratory reservation requests
- Reservation conflict detection
- Academic year and term organization
- Administrative approvals and monitoring
- Barcode-based equipment labeling/export
- Email notifications for lifecycle events

### How Processes Are Done

User-side process (equipment):
1. User logs in and opens equipment module.
2. User submits a borrow request.
3. Admin reviews and approves/rejects request.
4. If approved, equipment is checked out and later marked returned.

User-side process (laboratory):
1. User browses laboratory availability.
2. User submits reservation details.
3. System checks conflicts against schedules/overrides.
4. Admin approves/rejects reservation.
5. User receives status updates via the system and email.

Admin process:
1. Monitor dashboard and pending requests.
2. Manage equipment records and categories.
3. Manage laboratories, schedules, and schedule overrides.
4. Maintain academic years/terms and user accounts.
5. Generate exports/reports (barcode and usage-related outputs).

### Access, Roles, and Security Behavior

- Regular users authenticate through the standard user guard.
- Admin users authenticate under the admin route group.
- Email verification is required for regular users before full access.
- Protected actions use validation and role-based route access.
- Session, queue, and cache are database-backed by default configuration.

### Core Features and Functions

- Multi-role authentication and dashboards
- Equipment CRUD and category management
- Borrow request lifecycle (request, approve/reject, checkout, return, cancel)
- Laboratory reservation lifecycle with conflict checks
- Academic calendar (year/term) management
- Schedule override management for laboratory operations
- Super admin user/admin management and reporting tools
- Notification mail classes for request/reservation events
- PDF/barcode export capabilities

## Troubleshooting and FAQs

Q: The app opens but CSS/JS looks broken. What should I do?
A: Rebuild frontend assets.

```bash
npm install
npm run build
```

Q: Migrations fail during setup. What should I check?
A: Verify .env database settings, database file existence for SQLite, and write permissions.

Q: SQLite setup is configured but migration still fails.
A: Ensure database/database.sqlite exists and DB_CONNECTION is sqlite.

Q: Emails are not being delivered.
A: For development, MAIL_MAILER may be set to log (expected no real email). For real delivery, configure SMTP values (MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_FROM_ADDRESS).

Q: Queue-related actions are delayed.
A: Run a queue listener in another terminal.

```bash
php artisan queue:listen --tries=1
```

Q: A user cannot access dashboard after registering.
A: Confirm email verification is completed and account status is active.

Q: I changed .env values but app behavior did not change.
A: Clear cached configuration.

```bash
php artisan optimize:clear
php artisan config:clear
```

Q: Reservation conflict checking gives unexpected results.
A: Validate requested date/time input, laboratory schedule records, and active schedule overrides.

Q: What are the most useful recovery commands?
A:

```bash
php artisan optimize:clear
php artisan route:clear
php artisan view:clear
composer dump-autoload
```

## Additional Notes for Turnover

- Use this manual as the user-facing operations guide.
- Keep credentials and .env values out of version control.
- If onboarding a new team, pair this with the turnover docs under docs/turnover for technical operations and security handoff.
