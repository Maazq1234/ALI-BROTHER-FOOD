# Ali Brother Foods: putting the website on live hosting

Read this once before you buy hosting. Nothing here has been tried on a real server yet: do the "after upload" checklist at the end.

## 0. What the hosting must have
- PHP **8.3 or newer** (Laravel 13). In cPanel: "Select PHP Version".
- PHP extensions: `pdo_sqlite` (or `pdo_mysql`), `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `bcmath`, `gd`, `zip`.
- A free SSL certificate (https). SSH or the cPanel Terminal is very helpful but not strictly required.
- Ability to point the domain's **document root** to the project's `public` folder (best), or to copy `public` into `public_html`.

## 1. Build a clean upload package (on your laptop)
In the project folder (the one with `artisan`) run:
```powershell
powershell -ExecutionPolicy Bypass -File .\Make-Hosting-Package.ps1
```
It creates `ali-site-hosting.zip` next to the project folder. It leaves out `.env`, tests, old backup view folders, logs, `node_modules`, the local launcher files and the database. To include your current data (customers, bookings, menu, admin account) add `-IncludeDatabase`:
```powershell
powershell -ExecutionPolicy Bypass -File .\Make-Hosting-Package.ps1 -IncludeDatabase
```
The database file contains customer details: upload it over https/SFTP only and never share the zip.

## 2. Upload (cPanel example)
1. File Manager, go ABOVE `public_html` (your home folder) and create `ali-site`. Upload `ali-site-hosting.zip` there and Extract.
2. **Document root:** cPanel, Domains, your domain, set Document Root to `ali-site/public`.
   - If you cannot change it: copy everything inside `ali-site/public` into `public_html`, then edit `public_html/index.php` and change the two paths `__DIR__.'/../vendor/autoload.php'` and `__DIR__.'/../bootstrap/app.php'` so they point to `/home/YOURUSER/ali-site/...`.
3. Copy `.env.production.example` to `.env` inside `ali-site`, then fill in `APP_URL`, mail settings and (if MySQL) the database values. Keep `APP_ENV=production` and `APP_DEBUG=false`.

## 3. First-time commands (cPanel Terminal or SSH), inside `ali-site`
```bash
php artisan key:generate --force
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
- `vendor` is already in the package. If it is missing, run `composer install --no-dev --optimize-autoloader`.
- No terminal? The site still shows uploaded images because `/storage/...` is served by the app itself. You then need someone to run `migrate` once (hosting support can do it), or upload the database file prepared on your laptop (`-IncludeDatabase`) which is already migrated.
- Changed `.env` later? Run `php artisan config:clear` then `config:cache` again.

## 4. Permissions
`storage/` and `bootstrap/cache/` must be writable by PHP (folders 755 or 775, files 644). With SQLite also make the `database/` folder and `database.sqlite` writable. Never make `.env` public: it sits above the document root.

## 5. Database choice
- **SQLite (default, keeps all data):** simplest; fine for one small catering business. Keep the file outside `public`. Back it up daily (copy `database/database.sqlite`).
- **MySQL:** better for many visitors, but your SQLite data must be exported and imported (ask me to prepare it). Do not just change `DB_CONNECTION`: the tables would be empty.

## 6. Emails
Put the SMTP details in `.env`, then in the admin panel send a test quotation to yourself. With `QUEUE_CONNECTION=sync` emails go out immediately. If sending fails the order is still saved and the admin booking page shows the notification as "failed".

## 7. Security checklist
- `APP_DEBUG=false`, `APP_ENV=production`, https on, `SESSION_SECURE_COOKIE=true`.
- Change the admin password after the first login (Admin, Profile). Delete test bookings/messages.
- Do not upload: local `.env`, `database.backup-*` files, `.env.backup-*`, `Start-Website.bat`, `Share-Website.*`.
- The public-tunnel guard in the app hides `/admin` and `/login` only on tunnel addresses (trycloudflare etc.). On your real domain the admin panel is reachable at `/admin` and protected by login.

## 8. After upload: check each of these
1. `https://YOUR-DOMAIN.com/up` shows OK; the home page, `/menu`, `/gallery`, `/reviews`, `/contact` open with images.
2. Submit a Single Dish and a Multiple Dish order: you must see "Your Order Has Been Submitted Successfully!" and a short reference like `ABF-1001`.
3. `/track`: enter the reference and phone: status shows. A wrong phone shows nothing.
4. `/login` then `/admin`: new orders appear; send a quotation; confirm and cancel work.
5. Phone check: open the site on mobile data.
