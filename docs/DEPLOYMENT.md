# Deployment Guide

## Production Server Requirements

- PHP 8.2+ with extensions: `bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `PDO`, `pdo_mysql`, `tokenizer`, `xml`, `gd` or `imagick`
- MySQL 8+ or MariaDB 10.6+
- Composer 2.x
- Node.js 18+ and npm (for building assets only)
- Redis (recommended for cache/queue)
- Supervisor (for queue worker)
- Nginx or Apache

## Deployment Steps

### 1. Prepare the Application

```bash
git pull origin main
composer install --no-dev -o
npm ci --production && npm run build
```

### 2. Environment

```bash
cp .env.example .env
php artisan key:generate
# Edit .env with production values
```

### 3. Database

```bash
php artisan migrate --force
php artisan db:seed --class=RoleSeeder --force
```

### 4. Optimization

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

### 5. Storage

```bash
php artisan storage:link
chmod -R 775 storage bootstrap/cache
```

### 6. Nginx Configuration

```nginx
server {
    listen 80;
    server_name your-domain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name your-domain.com;
    root /var/www/fet/public;

    ssl_certificate /etc/ssl/certs/your-domain.crt;
    ssl_certificate_key /etc/ssl/private/your-domain.key;

    add_header X-Content-Type-Options nosniff;
    add_header X-Frame-Options SAMEORIGIN;
    add_header X-XSS-Protection "1; mode=block";
    add_header Referrer-Policy "strict-origin-when-cross-origin";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 7. Supervisor (Queue Worker)

```ini
[program:fet-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/fet/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/fet/storage/logs/queue-worker.log
stopwaitsecs=3600
```

### 8. Cron (Scheduler)

Add to crontab:
```
* * * * * cd /var/www/fet && php artisan schedule:run >> /dev/null 2>&1
```
