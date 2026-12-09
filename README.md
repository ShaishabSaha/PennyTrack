# PennyTrack — CSE 3120 Web Programming

PennyTrack is a small, database-driven personal expense manager built with semantic HTML, responsive CSS, vanilla JavaScript, Core PHP and MySQL/MariaDB. It supports registration, login/logout, dashboard summaries, expense CRUD, category/date filtering, and a monthly category-wise chart.

**Live Website: https://pennytrack.freedev.app/**

## Requirements
- XAMPP (Apache + MySQL) or another compatible PHP 8.0+ and MySQL/MariaDB host
- A web browser

PHP/MySQL applications require compatible server-side hosting. **Netlify alone cannot run this project**, because Netlify serves static files and does not execute PHP or provide a MySQL server.

## XAMPP setup
1. Copy the `public`, `config`, and `includes` folders into a project directory under `htdocs`, preserving the relative paths. The included project root can also be served by configuring Apache's document root to `public`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin, import `sql/pennytrack.sql`, and create the database/user if your local credentials differ.
4. Update `config/config.php` with the MySQL host, database, username and password. The default values are suitable for the included MariaDB smoke test; common XAMPP values are `DB_USER='root'` and `DB_PASS=''`.
5. Browse to `http://localhost/PennyTrack_CSE3120_Project/public/` (or the configured virtual host).

## Demo account
The SQL file includes `demo@pennytrack.test` with password `password`. For a clean evaluation, register a new account and enter your own expenses.

## Security and quality notes
All user-owned expense reads, updates and deletes include `user_id` in the SQL predicate. Passwords use `password_hash()`/`password_verify()`, database writes use prepared statements, session IDs are regenerated at login, and forms use a session CSRF token plus server-side validation.

## Project map
- `public/` — browser-facing pages and assets
- `config/` — database connection configuration
- `includes/` — reusable auth, header and footer helpers
- `sql/pennytrack.sql` — schema and optional demo data
- `assets/er_diagram.mmd` and `assets/er_diagram.png` — database diagram
- `report/` — editable and PDF lab report
- `tests/` — syntax and smoke-test helpers
