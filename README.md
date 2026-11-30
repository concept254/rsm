# Rosebank Sunday Market portal

Laravel 13, Vue 3 (through Inertia 3) and Tailwind CSS 4. SQLite on your computer,
MySQL on the live host. This is **version 2** (charcoal block design).

This folder holds **only the portal's own files**. You create a fresh Laravel 13
project, then copy these files over it.

> **Tested so far:** the version 2 interface builds and was checked in a browser
> with sample data. The PHP changes were syntax checked but **have not been run
> inside Laravel** here. Run `php artisan test` before showing the client.

## Already running version 1? Update it

Your `.env`, database and uploaded photos stay as they are.

1. Copy your `rms` folder somewhere safe as a backup, and stop `npm run dev`.
2. Save `rsm-portal-v2.zip` to Downloads, right-click it and choose **Extract All**.
3. In PowerShell:

```powershell
cd $HOME\Herd\rms
Copy-Item "$HOME\Downloads\rsm-portal-v2\*" . -Recurse -Force
npm install
php artisan optimize:clear
php artisan migrate
php artisan db:seed
php artisan test
npm run dev
```

- `migrate` adds the subscriber first name column.
- `db:seed` adds the new pages (Our story, FAQs, Getting here, Privacy, Terms). It
  does not overwrite anything edited in the dashboard.
- **Do not use `migrate:fresh`.** It empties the database.
- If you have changed portal code yourself, compare before copying: the same files
  are replaced.

---

## A. Local setup: Herd on Windows

### 1. What you need

- [Laravel Herd for Windows](https://herd.laravel.com/windows). It includes PHP, nginx, Node.js and Composer.
- In Herd, install **PHP 8.4**. Current Laravel 13 packages need **8.4.1 or newer**,
  on your computer and on the host.

Check the tools in PowerShell:

```powershell
php -v        # 8.4.1 or newer
composer -V
node -v       # 20.19+, or 22.12+
```

### 2. Create the Laravel project

```powershell
cd $HOME\Herd
composer create-project "laravel/laravel:13.*" rms --no-install --no-scripts
cd rms
herd isolate 8.4
composer config platform.php 8.4.1
composer require "inertiajs/inertia-laravel:3.*"
```

`platform.php` stops Composer picking packages your host cannot run. If
`herd isolate` is not recognised, set the PHP version for the site in Herd's site list.
Windows can drop the `^` character, which is why the versions are written with `*`.

### 3. Copy the portal files in

Save `rsm-portal-v2.zip` to Downloads, right-click it and choose **Extract All**
(accept the suggested folder). Then, still inside `rms`:

```powershell
Copy-Item "$HOME\Downloads\rsm-portal-v2\*" . -Recurse -Force
Remove-Item tests\Feature\ExampleTest.php
```

Say yes to replacing files. The sample test removed here expects no database.

### 4. Create your settings file

```powershell
Copy-Item .env.example .env
php artisan key:generate
notepad .env
```

Change these lines:

```ini
APP_NAME="Rosebank Sunday Market"
APP_ENV=local
APP_URL=http://rms.test

DB_CONNECTION=sqlite

MAIL_MAILER=log
QUEUE_CONNECTION=sync
```

Leave the other `DB_` lines commented out, then create the database file:

```powershell
New-Item database\database.sqlite -ItemType File
```

### 5. Allow photo uploads

PHP often limits uploads to 2 MB. Run `herd ini` (or open the php.ini folder from
Herd's PHP list), set the values below, then run `herd restart`.

```ini
upload_max_filesize = 6M
post_max_size = 40M
```

Check that the `gd`, `exif` and `fileinfo` extensions are on (`php -m`).

### 6. Create the tables and sample data

```powershell
php artisan migrate --seed
```

With `APP_ENV=local` this also adds sample traders, products, news and events.

### 7. Start the site

```powershell
npm install
npm run dev
```

Leave that window open and visit **http://rms.test**.
Use `npm run build` instead if you only want to view it.

### 8. Run the tests

```powershell
php artisan test
```

The tests use a temporary SQLite database, so your data is not touched. If any
fail, copy the output back to me and I will fix it.

### Sample sign-ins (local only)

Password for all of them: `password`

| Email | Role | Lands on |
|---|---|---|
| admin@rsm.test | Super admin | /admin |
| manager@rsm.test | Manager | /admin |
| staff@rsm.test | Staff | /admin |
| trader@rsm.test | Trader (store owner) | /trader |
| shopper@rsm.test | Public account | /account |

---

## B. Deploying to a shared host (PHP and MySQL)

### Check the host first

- PHP **8.4.1 or newer**
- Extensions: ctype, curl, dom, exif, fileinfo, gd, mbstring, openssl, pdo_mysql, tokenizer, xml
- MySQL 8 or a current MariaDB, an SSL certificate, and an SMTP mailbox
- Node.js is **not** needed on the host

### 1. Build on your computer

Work on a copy of the project folder so your local one keeps its developer tools.

```powershell
npm run build
composer install --no-dev --optimize-autoloader
php artisan optimize:clear
Remove-Item public\hot -ErrorAction SilentlyContinue
```

Zip the project **without** `node_modules`, `.env`, `tests`, `database\database.sqlite`,
`storage\logs\*` and your local test uploads (the folders inside `public\uploads`;
keep `public\uploads\.htaccess`).

### 2. Upload

**Option 1 (best): point the domain at the `public` folder.** Upload the project to,
for example, `/home/youraccount/rms`, then set the domain's document root to
`/home/youraccount/rms/public`.

**Option 2: the host only serves `public_html`.** Upload the project to
`/home/youraccount/rms` (outside `public_html`). Copy the **contents** of
`rms/public`, including hidden `.htaccess` files, into `public_html`. Then
replace the last lines of `public_html/index.php` so they read:

```php
if (file_exists($maintenance = __DIR__.'/../rms/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../rms/vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../rms/bootstrap/app.php';

// Uploads and built assets live in public_html.
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
```

Never put the whole project inside `public_html`: visitors could reach your `.env`.

### 3. Live `.env`

Create `.env` in the project folder on the server. Start from `.env.example`.

```ini
APP_NAME="Rosebank Sunday Market"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://www.yourdomain.co.za
APP_KEY=            # run "php artisan key:generate --show" locally and paste

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=sync

MAIL_MAILER=smtp
MAIL_SCHEME=smtps
MAIL_HOST=mail.yourdomain.co.za
MAIL_PORT=465
MAIL_USERNAME=...
MAIL_PASSWORD="..."
MAIL_FROM_ADDRESS=info@yourdomain.co.za
MAIL_FROM_NAME="${APP_NAME}"

# Used once, when the database is first filled
RSM_ADMIN_EMAIL=you@yourdomain.co.za
RSM_ADMIN_PASSWORD="a-long-unique-password"
```

Make `storage`, `bootstrap/cache` and `public/uploads` (or `public_html/uploads`)
writable, usually 755 or 775. Set the host's `upload_max_filesize` to 6M and
`post_max_size` to 40M.

### 4. Create the live database

**With SSH or a terminal:**

```bash
php artisan migrate --seed --force
php artisan optimize
```

**Without SSH:** on your computer, create an empty database `rsm_live`. In a copy
of the project, set `.env` to use it, with `APP_ENV=production`, your
`RSM_ADMIN_...` values and `DB_COLLATION=utf8mb4_unicode_ci` (this keeps the export
compatible with MariaDB). Run `php artisan migrate --seed --force`, export the
database, and import it with phpMyAdmin. Do not run `php artisan optimize` locally
for upload, because it saves your computer's folder paths.

Sample traders are never added when `APP_ENV=production`. After your first sign-in,
remove the two `RSM_ADMIN_` lines.

### Updating later

Back up first: the database, `public/uploads` and `storage/app/private`
(proofs of payment). Upload the changed files and the new `public/build`, then run
`php artisan migrate --force` and `php artisan optimize` if there is a terminal.
Without one, delete the `.php` files in `bootstrap/cache`.

---

## C. First tasks after sign-in

1. **Settings:** phone numbers, address, fees, **banking details** and social links.
   An icon appears only for a link you save (Facebook, Instagram, TikTok, X,
   YouTube, WhatsApp). Only Facebook is filled in to start with.
2. **Market Sundays:** confirm dates and which ones have a car boot sale. The seeded
   boot sale on each third Sunday is a placeholder.
3. **Charities:** confirm the names and add descriptions and logos.
4. **Pages:** check the wording and fees on every page. The fees are typed into the
   text of New traders and FAQs, so change them there as well as in Settings.
   Confirm entry, parking, pets and accessibility on FAQs and Getting here.
   **Privacy policy** and **Terms** are drafts to be reviewed before launch.
5. **Slideshow:** upload real photos. Until then the site tries the online fallback
   image, then the artwork shipped in `public/images`. Check the fallback address
   under Settings, because it has not been verified.
6. **Users and staff:** add managers and staff.

## D. How it works

| Role | Can do |
|---|---|
| Public account | Order, book a car boot sale bay, apply to trade |
| Trader | Own store page, products, specials, photos, orders, bookings |
| Staff | News, events, announcements, gallery, enquiries |
| Manager | All of staff, plus approvals, bookings, orders, stores, adverts, pages, subscribers |
| Super admin | Everything, including users and settings |

- **Approvals:** trader applications, stores, products, specials, photos and staff
  news stay hidden until a manager approves them. A trader can change price and
  stock on a live product without a new review. An approved store profile stays
  live while its owner edits it.
- **Orders:** shoppers order online, then collect and **pay at the stall**. Each
  trader sees and updates only their own lines.
- **Bookings:** the person requests a space, pays by EFT and uploads proof. A manager
  approves and marks it paid.
- **Advertising:** add adverts under Advertising and choose a space. Empty spaces
  show an "Advertise here" panel. The space above the footer shows only paid adverts.
- **Newsletter:** the site collects subscribers (first name optional) with consent and
  exports them as CSV, with an unsubscribe link for each. It does not send newsletters itself.

**Not in this version:** online card payments, a stall floor plan, and server-side
page rendering.

## E. Where to change things

| To change | Edit |
|---|---|
| Colours and fonts | `resources/css/app.css` |
| Menu links | `resources/js/Components/MenuPanel.vue` |
| Side menu and phone bar | `resources/js/Components/SiteHeader.vue` |
| FAQ and Getting here headings | Pages in the dashboard: each `## ` line starts a folding section |
| Footer columns | `resources/js/Components/SiteFooter.vue` |
| Categories, fees, ad spaces | `config/rsm.php` |
| Dashboard form fields | `app/Support/Resources.php` (add the column in a migration too) |
| Logos and icons | `public/brand` and `public` |

## F. Problems

| You see | Try |
|---|---|
| "Vite manifest not found" | `npm run build`; on the host, upload `public/build` |
| Spinner never finishes | `npm run dev` is not running, or delete `public/hot` |
| Error 500 | Read `storage/logs/laravel.log` |
| Composer says your PHP is too old | Redo the `platform.php` line, then `composer update` |
| Home page works, other pages 404 | The host needs `mod_rewrite` and `public/.htaccess` |
| Photos will not upload | Upload limits, folder permissions, `gd` and `fileinfo` |
| Password emails do not arrive | Check the `MAIL_` lines and the log |
