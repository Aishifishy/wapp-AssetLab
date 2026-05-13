# SUM 2.0

## Introduction

AssetLab is a web-based system for managing equipment borrowing and computer laboratory reservations for academic operations.

### Intended Users

- Students, faculty, and staff requesting equipment or laboratory use
- Administrators handling approvals, inventory, schedules, and user management
- Super administrators managing system-wide accounts and reports
- IT support teams responsible for deployment and maintenance

### Scope and Overview

This manual covers:
- Basic system access and setup
- Core module behavior for admin and end users
- Essential interface functions
- Common issues and practical troubleshooting steps

AssetLab supports role-based access, request workflows, conflict checking, and notification-driven updates to streamline laboratory and equipment operations.

## Getting Started

### System Requirements

- PHP 8.2 or higher
- Composer
- Node.js 18+ and npm
- SQLite (default) or MySQL/PostgreSQL
- Web server stack (XAMPP/Apache/Nginx)
- Modern browser (Chrome, Edge, Firefox, Safari)

### Installation and Setup

1. Extract the provided project package into your web root.
Example: C:\xampp\htdocs\wapp-AssetLab

2. Open terminal in the project folder, then install dependencies:

```bash
composer install
npm install
```

3. Create environment file and application key:

```bash
cp .env.example .env
php artisan key:generate
```

4. Configure database values in .env.
Default SQLite setup:
- DB_CONNECTION=sqlite
- DB_DATABASE=database/database.sqlite

5. Run migrations and seeders:

```bash
php artisan migrate --seed
```

6. Build frontend assets:

```bash
npm run build
```

7. Start the application:

```bash
php artisan serve
```

8. Open the system:
- http://localhost:8000

Default seeded super admin account:
- Email: superadmin@assetlab.com
- Password: password123

## User Interface Overview

### Admin Interface

Core features:
- Dashboard with live stats and activity summaries
- Equipment management: create, update, delete, categorize, and track borrow requests
- Equipment request processing: approve, reject, checkout, return, cancel, and history tracking
- Barcode export tools: single, selected, and bulk export
- Laboratory management: create/edit laboratories and process reservation requests
- Schedule controls: laboratory schedules, conflict-aware updates, and schedule overrides
- Academic calendar management: academic years and terms
- User management: create/edit/reset credentials for users
- Super admin controls: admin account management, system reports, bulk user operations

### User Interface

Core features:
- Account registration and login with email verification flow
- Personal dashboard and profile management
- Equipment request submission and status tracking
- Equipment request cancellation/return actions (where applicable)
- Laboratory browsing and reservation request submission
- Conflict-aware reservation flow with schedule visibility
- Reservation history, confirmation view, and cancellation actions
- Notification-driven updates for request/reservation lifecycle changes

## FAQs and Troubleshooting

Q: The UI appears unstyled or broken after setup.
A: Reinstall dependencies and rebuild assets:

```bash
npm install
npm run build
```

Q: Setup fails during migrate --seed.
A: Verify DB settings in .env, ensure SQLite file exists (if SQLite), and check database permissions.

Q: Users cannot access dashboard after registering.
A: Confirm email verification has been completed.

Q: Emails are not being sent.
A: Development commonly uses MAIL_MAILER=log. For actual email delivery, configure SMTP fields in .env.

Q: Queue-related updates seem delayed.
A: Start a queue listener in another terminal:

```bash
php artisan queue:listen --tries=1
```

Q: Config changes in .env do not reflect immediately.
A: Clear cached config and optimization cache:

```bash
php artisan optimize:clear
php artisan config:clear
```

Q: Reservation conflict checks seem incorrect.
A: Review laboratory schedule entries, override records, and submitted date/time values.

Q: Useful recovery commands for unstable local setup?
A:

```bash
php artisan optimize:clear
php artisan route:clear
php artisan view:clear
composer dump-autoload
```
