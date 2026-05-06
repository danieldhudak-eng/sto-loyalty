# STO Loyalty — Deployment Guide

## Requirements

| Requirement | Version |
|-------------|---------|
| PHP | 8.3+ |
| MySQL | 8.0+ |
| Node.js | 20+ |
| Composer | 2.x |
| Redis | 6+ (optional but recommended) |

Hosting must support: PHP-FPM, MySQL, SSL certificate (HTTPS).

---

## Step 1 — Upload files

Upload the contents of this archive to the server (e.g. `/var/www/sto-loyalty`).

---

## Step 2 — Install dependencies

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
```

---

## Step 3 — Configure environment

Copy the example env file and fill in your values:

```bash
cp .env.example .env
php artisan key:generate
```

Open `.env` and set:

```dotenv
APP_NAME="STO Loyalty"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sto_loyalty
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your@email.com
MAIL_PASSWORD=your_mail_password
MAIL_FROM_ADDRESS=noreply@your-domain.com
MAIL_FROM_NAME="STO Loyalty"

# Redis (if available — improves performance)
REDIS_HOST=127.0.0.1
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# If Redis is NOT available:
# CACHE_STORE=database
# SESSION_DRIVER=database
# QUEUE_CONNECTION=sync
```

---

## Step 4 — Database setup

```bash
php artisan migrate --force
php artisan db:seed --force
```

This creates the admin user and demo data.

---

## Step 5 — Storage & permissions

```bash
php artisan storage:link
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## Step 6 — Optimize for production

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

---

## Step 7 — Web server

Point the web server document root to the **`public/`** folder.

**Nginx example:**
```nginx
server {
    listen 443 ssl;
    server_name your-domain.com;
    root /var/www/sto-loyalty/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## Step 8 — Queue worker (if using Redis)

Set up a process manager (Supervisor) to keep the queue running:

```bash
# /etc/supervisor/conf.d/sto-loyalty.conf
[program:sto-loyalty-worker]
command=php /var/www/sto-loyalty/artisan queue:work --sleep=3 --tries=3
directory=/var/www/sto-loyalty
autostart=true
autorestart=true
user=www-data
```

If Redis is not available, skip this step (`QUEUE_CONNECTION=sync` in `.env`).

---

## Default Logins

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@sto.sk` | `password` |
| Demo customer | `demo.customer@example.test` | `password` |

**Change all passwords immediately after first login.**

---

## Scheduled tasks

Add to the server's crontab (`crontab -e` as `www-data`):

```cron
* * * * * php /var/www/sto-loyalty/artisan schedule:run >> /dev/null 2>&1
```

---

## Troubleshooting

- **500 errors** → check `storage/logs/laravel.log`
- **Assets not loading** → run `npm run build` again, check `APP_URL` in `.env`
- **Permission denied** → re-run `chmod -R 775 storage bootstrap/cache`
