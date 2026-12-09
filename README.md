# Foundation of Educational Transparency (FET)

A comprehensive CMS-driven website for a nonprofit educational organization based in Dhaka, Bangladesh, built with Laravel 12, Tailwind CSS 4, Alpine.js, and Vite.

## Tech Stack

- **Backend:** PHP 8.2+, Laravel 12
- **Frontend:** Blade, Alpine.js 3, Tailwind CSS 4
- **Build:** Vite 7, `@tailwindcss/vite`
- **Auth:** Laravel Breeze (Blade + Alpine.js)
- **RBAC:** spatie/laravel-permission
- **Database:** SQLite (dev), MySQL (production)
- **Testing:** PHPUnit 11, Mockery, Collision

## Quick Start

```bash
# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database (SQLite for development)
touch database/database.sqlite
php artisan migrate --seed

# Build assets
npm run build

# Start development
composer run dev
```

## Development

```bash
composer run dev  # Runs server, queue, logs, Vite concurrently
```

## Testing

```bash
composer run test          # Run all tests
php artisan test           # Run all tests
php artisan test --filter=Admin  # Run admin tests
```

## Documentation

- `docs/INSTALLATION.md` — Full installation guide
- `docs/DEPLOYMENT.md` — Deployment instructions
- `docs/PRODUCTION_CHECKLIST.md` — Production readiness checklist
- `docs/ENV_REFERENCE.md` — Environment variable reference
- `docs/QUEUE_SETUP.md` — Queue configuration guide
- `docs/SCHEDULER_SETUP.md` — Scheduler setup guide
- `docs/BACKUP_RESTORE.md` — Backup and restore procedures
- `docs/RBAC_GUIDE.md` — Role-based access control reference
- `docs/MEDIA_LIBRARY.md` — Media library usage guide
- `SUMMARY.md` — Project architecture summary

## Key Features

- CMS-driven public website (pages, blog, events, programs, books, PEN, gallery, resources, news)
- Feature-rich admin panel with full CRUD and bulk operations
- Role-based access control (Super Admin, Administrator, Editor, Content Manager, Media Manager, Viewer)
- Media library with image processing (thumbnails, WebP)
- Activity logging and audit trail
- Contact form with notifications
- Newsletter subscriber management
- Dynamic settings management
- SEO tools (meta fields, sitemap, RSS)
- Search with autocomplete suggestions
- Scheduled content publishing
- Queue-based background jobs
- Security headers and CSRF protection

## License

Proprietary — Foundation of Educational Transparency (FET)
