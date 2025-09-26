# My Series Companion (PHP + PDO, MySQL)

Appli PHP pour suivre vos séries, avec **connexion utilisateur**. Stack 100% **PHP/HTML/CSS**.

## Installation (MySQL + phpMyAdmin)
1. Importez `myseriescompanion_mysql_schema.sql` dans phpMyAdmin (crée la base `myseriescompanion`).
2. Ouvrez `config.php` et mettez vos identifiants MySQL (`db_user`, `db_pass`, etc.).
3. Déployez le dossier `public/` sur votre serveur, puis allez sur `index.php`.
4. Créez un compte via `register.php` puis connectez-vous.

## Structure
- `public/index.php` (liste des séries)
- `public/add_series.php` (ajout série)
- `public/series.php` (détail série + ajout saison)
- `public/season.php` (détail saison + ajout épisode)
- `public/login.php`, `public/register.php`, `public/logout.php`, `public/profile.php`
- `assets/style.css` (thème futuriste sans JS)
- `config.php`, `db.php`, `auth.php`
- `myseriescompanion_mysql_schema.sql`

