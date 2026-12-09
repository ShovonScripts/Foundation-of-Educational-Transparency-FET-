# Installation Guide

## Prerequisites

- PHP 8.2 or higher
- Composer 2.x
- Node.js 18+ and npm
- Database: SQLite (development) or MySQL 8+ (production)
- Queue driver: Database (default) or Redis (recommended for production)
- GD or Imagick PHP extension (for image processing)

## Step 1: Clone & Install Dependencies

```bash
git clone <repository-url> fet
cd fet
composer install --no-dev -o
npm ci --production
```

## Step 2: Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your settings (see [ENV_REFERENCE.md](ENV_REFERENCE.md)).

## Step 3: Database Setup

### SQLite (Development)
```bash
touch database/database.sqlite
php artisan migrate --seed
```

### MySQL (Production)
```bash
php artisan migrate --seed
php artisan db:seed --class=RoleSeeder
```

## Step 4: Storage & Assets

```bash
php artisan storage:link
npm run build
```

## Step 5: Create Admin User

```bash
php artisan tinker
>>> App\Models\User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('password')]);
>>> exit
php artisan db:seed --class=RoleSeeder
```

## Step 6: Verify Installation

```bash
php artisan serve
# Visit: http://127.0.0.1:8000
# Admin: http://127.0.0.1:8000/admin/login
```

## Troubleshooting

| Issue | Solution |
|---|---|
| Blank page | Check `storage/logs/laravel.log` |
| 500 error | Run `php artisan optimize:clear` |
| Image upload fails | Check `storage/` permissions |
| Queue not working | Run `php artisan queue:work` |
| Vite assets not loading | Run `npm run build` |
