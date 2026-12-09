# Environment Variable Reference

## Application

| Variable | Default | Description |
|---|---|---|
| `APP_NAME` | `FET` | Application name |
| `APP_ENV` | `production` | Environment: `local`, `production`, `testing` |
| `APP_DEBUG` | `false` | Enable debug mode |
| `APP_URL` | `http://localhost` | Application base URL |
| `APP_KEY` | — | Application encryption key (run `key:generate`) |

## Database

| Variable | Default | Description |
|---|---|---|
| `DB_CONNECTION` | `sqlite` | Database driver: `sqlite`, `mysql`, `pgsql` |
| `DB_HOST` | `127.0.0.1` | Database host |
| `DB_PORT` | `3306` | Database port |
| `DB_DATABASE` | `fet` | Database name (or SQLite path) |
| `DB_USERNAME` | `root` | Database username |
| `DB_PASSWORD` | — | Database password |

## Cache

| Variable | Default | Description |
|---|---|---|
| `CACHE_STORE` | `file` | Cache driver: `file`, `redis`, `memcached`, `array` |
| `CACHE_PREFIX` | `fet_cache` | Cache key prefix |
| `REDIS_HOST` | `127.0.0.1` | Redis host |
| `REDIS_PASSWORD` | — | Redis password |
| `REDIS_PORT` | `6379` | Redis port |

## Session

| Variable | Default | Description |
|---|---|---|
| `SESSION_DRIVER` | `file` | Session driver: `file`, `cookie`, `database`, `redis` |
| `SESSION_LIFETIME` | `120` | Session lifetime in minutes |

## Queue

| Variable | Default | Description |
|---|---|---|
| `QUEUE_CONNECTION` | `database` | Queue driver: `sync`, `database`, `redis` |

## Mail

| Variable | Default | Description |
|---|---|---|
| `MAIL_MAILER` | `log` | Mail driver: `smtp`, `log`, `array` |
| `MAIL_HOST` | — | SMTP host |
| `MAIL_PORT` | `587` | SMTP port |
| `MAIL_USERNAME` | — | SMTP username |
| `MAIL_PASSWORD` | — | SMTP password |
| `MAIL_ENCRYPTION` | `tls` | SMTP encryption |
| `MAIL_FROM_ADDRESS` | — | From email address |
| `MAIL_FROM_NAME` | `FET` | From name |

## Filesystem

| Variable | Default | Description |
|---|---|---|
| `FILESYSTEM_DISK` | `local` | Filesystem disk: `local`, `public`, `s3` |
| `FILESYSTEM_CLOUD` | `s3` | Cloud filesystem |

## FET-Specific

| Variable | Default | Description |
|---|---|---|
| `FET_SITE_NAME` | — | Site display name |
| `FET_SITE_EMAIL` | — | Site contact email |
| `FET_SITE_PHONE` | — | Site contact phone |
| `FET_SITE_ADDRESS` | — | Site physical address |
| `FET_SOCIAL_FACEBOOK` | — | Facebook page URL |
| `FET_SOCIAL_TWITTER` | — | Twitter/X profile URL |
| `FET_SOCIAL_LINKEDIN` | — | LinkedIn page URL |
| `FET_SOCIAL_YOUTUBE` | — | YouTube channel URL |
| `FET_ANALYTICS_ID` | — | Google Analytics ID |

## Admin Account

| Variable | Default | Description |
|---|---|---|
| `ADMIN_EMAIL` | `admin@fet.org.bd` | Email for the seeded administrator |
| `ADMIN_PASSWORD` | — | Required password for `AdminUserSeeder`; set a strong, unique value |

## Logging

| Variable | Default | Description |
|---|---|---|
| `LOG_CHANNEL` | `stack` | Log channel |
| `LOG_LEVEL` | `debug` | Log level: `debug`, `info`, `notice`, `warning`, `error`, `critical`, `alert`, `emergency` |
| `LOG_DEPRECATIONS_CHANNEL` | — | Deprecation log channel |
