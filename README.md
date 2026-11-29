# revisit
Visitor uploads, consent, returning visitor cookie, public live memory wall and owner removal controls.

Core PHP 8+, MySQL/MariaDB, PDO, custom CSS and vanilla JavaScript. No build step.

## Setup
1. Copy this folder into `C:/xampp/htdocs/revisit` or your Ubuntu domain document root.
2. Start Apache and MySQL (on Ubuntu use the existing services). Import `schema.sql` in phpMyAdmin. If database creation is restricted, select your assigned database and import without the CREATE DATABASE and USE lines.
3. Copy `config.example.php` to `config.local.php`; set database credentials and a strong admin password. Do not commit this file.
4. Open `http://localhost/revisit/` (or your assigned domain).
5. Use HTTPS outside localhost. PHP requires pdo_mysql and fileinfo.

No deployed URL yet. See tests.md for verification status.

For Revisit, open display.php in a second tab. Configure PHP upload limits as described in ASSUMPTIONS.md.

## Studio edition
The visitor homepage includes its own stylesheet to avoid stale shared CSS. The admin and memory wall use the shared violet theme. If replacing an existing installation, keep your local configuration and existing database; do not reimport the schema unnecessarily. Refresh with Ctrl+F5.
