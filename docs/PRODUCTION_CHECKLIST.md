# Production Checklist

## Pre-Deployment

- [ ] All `.env` values configured for production
- [ ] `APP_ENV=production` and `APP_DEBUG=false`
- [ ] Strong `APP_KEY` generated
- [ ] Database credentials secured
- [ ] `DB_CONNECTION=mysql` (not sqlite)
- [ ] `MAIL_MAILER=smtp` configured with valid credentials
- [ ] `QUEUE_CONNECTION=database` or `redis`
- [ ] `CACHE_STORE=redis` or `file` (not `array`)
- [ ] `SESSION_DRIVER=redis` or `file` (not `array`)
- [ ] `FILESYSTEM_DISK=public` or `s3`

## Security

- [ ] HTTPS enabled and forced
- [ ] Security headers configured (X-Content-Type-Options, X-Frame-Options, HSTS)
- [ ] Rate limiting configured on login routes
- [ ] File upload validation (MIME, size, extension)
- [ ] CSRF protection active on all forms
- [ ] Passwords hashed (bcrypt)
- [ ] Sensitive data excluded from activity logs
- [ ] `robots.txt` disallows `/admin`
- [ ] Admin routes protected by `check.permission` middleware
- [ ] Regular security updates via `composer update`

## Performance

- [ ] `php artisan config:cache` run
- [ ] `php artisan route:cache` run
- [ ] `php artisan view:cache` run
- [ ] `php artisan event:cache` run
- [ ] `npm run build` run
- [ ] Queue worker running via Supervisor
- [ ] Scheduler active in crontab
- [ ] Database indexes applied (run migration)
- [ ] CDN configured for static assets (optional)
- [ ] Image processing enabled and tested

## Monitoring

- [ ] Error logging configured (`LOG_CHANNEL=stack` or external service)
- [ ] Queue failed job monitoring
- [ ] Disk space monitoring for uploads
- [ ] Database backup schedule configured
- [ ] Activity log pruning (default: 90 days)

## Backup

- [ ] Daily database backups configured
- [ ] Storage backup (uploads, media) configured
- [ ] Backup retention policy defined
- [ ] Restore procedure documented and tested

## Post-Deployment

- [ ] Application URLs verified
- [ ] Sitemap accessible: `/sitemap.xml`
- [ ] RSS feed accessible: `/rss`
- [ ] robots.txt accessible: `/robots.txt`
- [ ] Admin login working
- [ ] File upload working
- [ ] Email sending working (contact form, newsletter)
- [ ] Search functionality working
- [ ] All public pages loading
- [ ] Test suite passing
