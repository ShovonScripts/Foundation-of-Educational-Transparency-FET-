# Backup & Restore Guide

## Database Backup

### MySQL

```bash
# Backup
mysqldump -u root -p fet_database > backups/fet-$(date +%Y%m%d_%H%M%S).sql

# Restore
mysql -u root -p fet_database < backups/fet-20260708_120000.sql
```

### SQLite

```bash
# Backup
cp database/database.sqlite backups/database-$(date +%Y%m%d_%H%M%S).sqlite

# Restore
cp backups/database-20260708_120000.sqlite database/database.sqlite
```

## Storage Backup

```bash
# Backup uploaded files
tar -czf backups/storage-$(date +%Y%m%d_%H%M%S).tar.gz storage/app/public/

# Restore
tar -xzf backups/storage-20260708_120000.tar.gz -C storage/app/public/
```

## Full Backup Script

Create `backup.sh`:

```bash
#!/bin/bash
BACKUP_DIR="/var/backups/fet"
DATE=$(date +%Y%m%d_%H%M%S)
mkdir -p $BACKUP_DIR

# Database
mysqldump -u root -p$DB_PASSWORD fet > $BACKUP_DIR/db_$DATE.sql

# Storage
tar -czf $BACKUP_DIR/storage_$DATE.tar.gz -C /var/www/fet storage/app/public

# Environment
cp /var/www/fet/.env $BACKUP_DIR/env_$DATE

# Clean old backups (keep 30 days)
find $BACKUP_DIR -type f -mtime +30 -delete
```

## Automated Backup (Cron)

```bash
# Daily at 2 AM
0 2 * * * /var/www/fet/backup.sh
```

## Recovery Procedure

1. Set `APP_ENV=local` and `APP_DEBUG=true` temporarily
2. Restore database from backup
3. Restore storage files
4. Restore `.env` if needed
5. Run `php artisan optimize:clear`
6. Verify application functionality
7. Reset `APP_ENV=production` and `APP_DEBUG=false`
8. Run `php artisan optimize`
