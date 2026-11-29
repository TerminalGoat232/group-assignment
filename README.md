# COS10026 Group Assignment

## Set up the About page in XAMPP

1. Place the project in XAMPP's `htdocs/group-assignment` folder and start Apache and MySQL.
2. In phpMyAdmin, create a database named `susnium`, select it, and import `about.sql` using the Import tab.
3. Open `http://localhost/group-assignment/about.php`.

`settings.php` defaults to the local XAMPP database on `127.0.0.1:3306` with the user `root` and an empty password. To use a different setup, set `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` and `DB_PASSWORD` in the PHP environment as needed.

Update confirmed contributions in the `about` table using phpMyAdmin. A `NULL` value in `project_two` displays as “Pending confirmation.” Reimporting `about.sql` preserves existing rows. To share updated contributions with fresh installations, update the seed data in `about.sql` too.
