# PAWCARE — Laravel 13 + MySQL

Fresh source release for the IMS560 / IMS566 animal rescue and adoption system.
All public pages, admin/staff modules, account registration, customer-only histories,
animal catalogue IDs, REST API, filters, charts and direct PDF downloads are retained.

## 1. Fresh database and fresh project

This release contains exactly one importable SQL file:

**`database/pawcare.sql`**

It creates a new MySQL database named **`pawcare_laravel13`**; the included
`.env` and `.env.example` use that name. The import contains the full current
schema, original demonstration records (20 catalogue animals), new name/email
fields, rescue-to-animal linkage and the migration history for both PHP migrations.
It contains no data from an old database on your laptop.

1. Export your old database in phpMyAdmin as a backup, and keep the backup safe.
2. Extract this ZIP to a separate folder and open the inner `pawcare` directory in VS Code.
3. Start MySQL/MariaDB (for example, via XAMPP). Start Apache if needed for phpMyAdmin.
4. Open phpMyAdmin and choose Import. Select `database/pawcare.sql` and import it once.
   The new database is created automatically. It does not delete or modify any old database.
   If `pawcare_laravel13` already exists, stop; use a different empty database or securely
   back it up before deciding whether to remove it.
5. Keep the new .env. Do not overwrite it with the old project's .env or copy an old vendor folder.
   Default local connection:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pawcare_laravel13
DB_USERNAME=root
DB_PASSWORD=
```

If necessary, adjust host, port and login to your actual MySQL setup.
After you confirm the new project works and you no longer need the old database,
you can remove the old folder/database (keep the export backup). Do not delete it prematurely.

## 2. Laravel 13 installation in Visual Studio Code

Laravel 13 requires **PHP 8.3+** with the required extensions, including pdo_mysql,
mbstring, openssl, fileinfo, DOM/XML and cURL. Composer must also be installed.
The Laravel CLI installer is not the framework dependency inside the project.
Check the PHP executable that VS Code's terminal actually uses:

```powershell
php -v
composer --version
where.exe php
```

If your old XAMPP path supplies PHP 8.2, configure PATH to the newer PHP installed by
your Laravel setup. XAMPP can still run its MySQL/MariaDB independently.
If switching PATH, reopen Visual Studio Code and check `php -v`.

From inside the extracted `pawcare` folder:

```powershell
composer install
php artisan key:generate
php artisan optimize:clear
php artisan --version
php artisan migrate:status
php artisan serve
```

The initial Composer command fetches Laravel 13.x and the PDF wrapper; an internet
connection is required. It creates vendor/ and composer.lock locally. The ZIP
intentionally excludes the old Laravel 12 vendor folder and lock file.
Laravel's official upgrade guide requests laravel/framework ^13.0, and this project's
composer.json also requires barryvdh/laravel-dompdf ^3.1.2, whose release metadata
supports Illuminate 13. References:
- https://laravel.com/php/docs/upgrade
- https://laravel.com/php/docs/13.x/deployment
- https://packagist.org/packages/barryvdh/laravel-dompdf

After successful installation, confirm `php artisan --version` displays
**Laravel Framework 13.x**. Both migrations should show Ran because the import
already includes the migration history. There is no need to import or seed twice.
Do not use `migrate:fresh` on data you want to retain.
Generate APP_KEY only for a new installation (keep it for subsequent runs).

Open http://127.0.0.1:8000 in your browser. Keep the terminal running.
Use Ctrl+C to stop. If port 8000 is unavailable, run `php artisan serve --port=8001`
and update the Google redirect URL and APP_URL to match if using Google.
Alternatively, after importing the SQL file, double-click RUN-PAWCARE.bat.
It installs missing dependencies and generates an empty key before serving the system.

This source package was checked structurally against the Laravel 13 upgrade
documentation and compatible package metadata. PHP, Composer and MySQL are not
available in the packaging environment, so the dependencies have NOT been
downloaded or the application executed here. The first successful local
Composer install and smoke test are required to verify runtime compatibility.

## 3. Accounts and customer history

Use the Staff / admin login link to access the original local demonstration accounts:

| Role | Username | Password |
| --- | --- | --- |
| Admin | admin | 0000 |
| Staff | staff | 1111 |

Change the demo staff and admin passwords before public deployment. Current
local development settings enable debug output, which must be disabled on a
production deployment. Donations are demonstration records, not real payments.

Customers register with their own name, email and self-chosen password. No admin
needs to assign them a username or password. The database generates an internal
unique username solely for compatibility. The historical sample customer record
is retained only so the original demo adoption applications keep their links;
its password is random and unknown, and is not offered as a login account.
The admin Users screen displays registered customer emails and creates only staff/admin accounts.

Customer dashboard contains:
- My Adoption History: animal ID/name, applied date, status, adopted date when approved,
  name/ID search, date/status filters, view form and PDF download.
- My Rescue History: report number, location/date/status, catalogue animal link when assigned,
  search/filter and view/download form.
- Public care/vaccination records and My Account, plus the original monthly report.
- Customer histories are scoped to the signed-in numeric user ID, not a user-supplied email.
  Forms submitted as guests are not guessed or assigned to newly registered accounts.

### Optional Google OAuth

Email/password registration and login work without Google. To enable Google:

1. Create an OAuth Web application in Google Cloud / Google Auth Platform.
2. Configure the consent screen. If in testing mode, add allowed test accounts.
3. Add the exact authorized redirect URI:
   `http://127.0.0.1:8000/auth/google/callback`
4. In the actual project `.env`, set the values from your OAuth client:

```ini
GOOGLE_CLIENT_ID=YOUR_CLIENT_ID
GOOGLE_CLIENT_SECRET=YOUR_CLIENT_SECRET
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
```

Run `php artisan config:clear` and restart the server.
Register through Google, then Continue with Google at subsequent login.
If a customer already registered manually, sign in with email/password once,
then use Connect Google Account in their dashboard using the matching email.
No real Google credentials are distributed. Do not commit your secrets.

## 4. Catalogue and records

- Existing numbered animals use permanent species codes such as c001, d001 and r001.
- Mark a report Rescued, then admin selects Assign Animal ID. Admin can select an
  existing animal or create a new animal with the suggested next unique code.
- Foster, care and adoption records all use the same catalogue animal relationship.
  Legacy reports lacking a known catalogue reference remain unlinked until assigned.
- Available animals become Pending publicly when an application is open.
  Approval marks Adopted; rejection releases the animal when no other open or
  approved application remains. Medical/foster statuses remain available.
- Forms have separate given name and optional last name, plus full name in preview/PDF.
- Search, relevant date/status/type filters, sort, direct PDF downloads and real-data
  charts retain the prior functionality. Public/customer links use forest green.
- REST API shows live JSON from the database, not the old sample JSON endpoint.
  Its SQL schema preview/download is generated from the CREATE TABLE component of
  database/pawcare.sql; no demonstration/user data is shown in the schema-only view.

## 5. Project structure

- `app/`: Laravel controllers, models and application provider.
- `routes/web.php`, `routes/api.php`: Laravel routes; auth and role middleware.
- `resources/views/`: Blade interface templates.
- `public/assets/`: existing PAWCARE images, scripts and green theme; Bootstrap/CDN.
- `config/`: connection, authentication, session and module configuration.
- `database/pawcare.sql`: single complete fresh import.
- `database/migrations/`: Laravel source schema evolution retained for coursework.
- `database/seeders/DatabaseSeeder.php`: fallback seeder using data from the same SQL file.
  Do not run it after SQL import. No duplicate seed JSON is included.

The supplied project does not require Node/npm to build its existing frontend:
CSS/JS/animal imagery are bundled and Bootstrap/font/chart CDNs require internet.

## 6. Local smoke checklist

1. phpMyAdmin shows pawcare_laravel13, 9 tables (including migrations),
   and 20 numbered animals. Use php artisan migrate:status to confirm both migrations.
2. php artisan --version shows Laravel 13.x; homepage and public Adoption page render.
3. Register two separate customer accounts via email/password. Log in as the first,
   submit a rescue report and adoption application, sign out, sign in again and
   confirm their personal histories show records. The second account cannot see them.
4. As admin, mark the report Rescued, assign a catalogue code, add a foster/care
   entry, change adoption status and check the public lists and customer history.
5. Test date and keyword filters, direct PDF list downloads and submitted-form PDFs.
6. Check REST API & Cloud SQL live preview, and that schema view contains no INSERT records.
7. Confirm all text links and pagination use the PAWCARE green theme.
8. Configure your own OAuth client if needed; test Google registration, login and
   account linking. Without configuration, the buttons should be disabled.
