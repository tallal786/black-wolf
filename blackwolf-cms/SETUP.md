# BlackWolf CMS: setup

Laravel 13 app (PHP 8.3+, MySQL). Public website + admin panel for blog, products, services, site text and contact messages.

## 1. Database (MySQL)
```bash
mysql -u root -p -e "CREATE DATABASE blackwolf_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
```
Then in `.env` set `DB_USERNAME` and `DB_PASSWORD` (host/port/database are already set).

## 2. Install and run
```bash
composer install            # only on a fresh checkout
php artisan migrate --seed  # creates tables, admin user, starter products/services/sample post
php artisan storage:link    # needed once, so uploaded blog images are visible
php artisan serve           # http://localhost:8000
```

## 3. Admin panel
- URL: `/admin`
- Login: `ADMIN_EMAIL` and `ADMIN_PASSWORD` from `.env` (used when seeding). Change the password in `.env` **before** running `migrate --seed`, or edit the user afterwards.
- Sections: Messages, Blog posts (Markdown editor, cover image, draft/schedule), Products, Services, Site content (hero, stats, about, process, contact text, phone, address).

## 4. Emails from the contact form
Every message is saved in Admin > Messages. A notification email is also sent to the address set in **Admin > Site content > Contact > "Email that receives contact messages"**.

Locally `MAIL_MAILER=log` writes emails to `storage/logs/laravel.log`. For real delivery set SMTP in `.env`, for example:
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.yourprovider.com
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_SCHEME=null
MAIL_FROM_ADDRESS="no-reply@yourdomain.com"
MAIL_FROM_NAME="BlackWolf Solutions"
```
If sending fails, the message is still saved and shown as "Not sent" in the admin.

## 5. Production checklist
- `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://yourdomain.com`
- Point the web server document root at `public/`
- `php artisan config:cache && php artisan route:cache && php artisan view:cache`
- Use a strong `ADMIN_PASSWORD`, serve over HTTPS
- Writable: `storage/` and `bootstrap/cache/`
