<<<<<<< HEAD
# CRUD_Dashboard
CRUD Dashboard with CodeIgniter 4, HTML, Bootstrap 5, Custom CSS, MySQL Database

---

# CodeIgniter 4 Application Starter

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds a composer-installable app starter. It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Installation & updates

`composer create-project codeigniter4/appstarter` then `composer update` whenever
there is a new release of the framework.

When updating, check the release notes to see if there are any changes you might need to apply
to your `app` folder. The affected files can be copied or merged from
`vendor/codeigniter4/framework/app`.

## Setup

Copy `env` to `.env` and tailor for your app, specifically the baseURL
and any database settings.

## Important Change with index.php

`index.php` is no longer in the root of the project! It has been moved inside the *public* folder,
for better security and separation of components.

This means that you should configure your web server to "point" to your project's *public* folder, and
not to the project root. A better practice would be to configure a virtual host to point there. A poor practice would be to point your web server to the project root and expect to enter *public/...*, as the rest of your logic and the
framework are exposed.

**Please** read the user guide for a better explanation of how CI4 works!

## Repository Management

We use GitHub issues, in our main repository, to track **BUGS** and to track approved **DEVELOPMENT** work packages.
We use our [forum](http://forum.codeigniter.com) to provide SUPPORT and to discuss
FEATURE REQUESTS.

This repository is a "distribution" one, built by our release preparation script.
Problems with it can be raised on our forum, or as issues in the main repository.

## Server Requirements

PHP version 8.1 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> - The end of life date for PHP 7.4 was November 28, 2022.
> - The end of life date for PHP 8.0 was November 26, 2023.
> - If you are still using PHP 7.4 or 8.0, you should upgrade immediately.
> - The end of life date for PHP 8.1 will be December 31, 2025.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\\CURLRequest library

## Project-specific database / migration notes

This project includes a migration that increases the `transaksi.total_harga` column to
use `DECIMAL(18,2)` (to support very large IDR totals). To keep the codebase and database
in sync across machines, follow these steps when setting up or exporting the project:

1. Backup your database before applying migrations.

2. Ensure the PHP CLI has the `mysqli` extension enabled (the CLI `php.ini` may be different
 	 from the one used by your web server). Check with:

```powershell
php --ini
php -r "echo extension_loaded('mysqli') ? 'mysqli ok' : 'mysqli missing';"
```

If the check reports `mysqli missing`, edit the `Loaded Configuration File` shown by `php --ini`
and enable the extension (remove the leading `;` on the `extension=mysqli` or `extension=php_mysqli.dll`
line). Also confirm `extension_dir` points to the correct extensions folder (e.g. `C:\\PHP\\ext`).

3. Run migrations (from project root). This will apply the migration that sets `DECIMAL(18,2)`:

```powershell
# optional: dump/backup DB first
php spark migrate
```

4. If you cannot run migrations for any reason you can apply the change manually via SQL:

```sql
ALTER TABLE transaksi MODIFY total_harga DECIMAL(18,2) NOT NULL DEFAULT 0;
```

If you apply the change manually, keep the migration file committed in the repository so other
developers can reproduce the change using `php spark migrate`.

5. Notes about precision and client-side math

- `DECIMAL(18,2)` provides 16 integer digits (max integer value ≈ 10^16 - 1). This covers
 	large IDR values (hundreds of trillions).
- JavaScript's Number type is an IEEE-754 double and loses integer precision above 2^53 (~9e15).
If you expect totals near the upper bound of `DECIMAL(18,2)`, prefer doing final calculations
server-side or use string/BigInt-based math on the client.

6. Keep migrations in source control

Always commit migration files to the repository when you change the schema. That way a fresh
clone + `php spark migrate` reproduces the same schema consistently.

## Importing the provided database dump (crud_dashboard.sql)

This project includes a SQL dump named `crud_dashboard.sql` in the project root. It contains a
ready-to-use schema and sample data. If you prefer to use the provided dump instead of running
migrations (or to load example data), import it into your MySQL server before running the app.

Notes and recommended steps:

- Check the dump for a `CREATE DATABASE` or `USE` statement at the top. If it creates a
 	database with a different name than you plan to use, either edit the file or create a
 	database with that name first.

- phpMyAdmin (web):
 	1. Open phpMyAdmin and create an empty database (if needed).
 	2. Select the database, go to the "Import" tab, choose `crud_dashboard.sql`, and press "Go".

- MySQL CLI (PowerShell):

```powershell
# from the project root (adjust path if needed)
mysql -u YOUR_DB_USER -p YOUR_DATABASE_NAME < .\crud_dashboard.sql

# Example: using root and a database named `crud_dashboard`
mysql -u root -p crud_dashboard < .\crud_dashboard.sql
```

- MySQL Workbench: use Server → Data Import and import the `crud_dashboard.sql` file into the
 	target schema.

- After importing the dump you may skip the schema migration that only changes columns already
 	present in the dump. However, keep the migration files in source control so teammates can
 	reproduce the same schema via `php spark migrate` if they prefer.

If you run into errors while importing (for example, duplicate table or foreign key problems),
inspect the top of `crud_dashboard.sql` for `SET FOREIGN_KEY_CHECKS` or `DROP TABLE` statements
and adjust accordingly. Always keep a backup of your existing database before importing.

