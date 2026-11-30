# COS10026 Group Assignment
> [!WARNING] 
> placeholder only, need a complete rewrite. 

## Set up the About page in XAMPP

1. Place the project in XAMPP's `htdocs/group-assignment` folder and start Apache and MySQL.
2. In phpMyAdmin, import `sql/schema.sql` to create the shared `susnium_management` database and its tables, then import `sql/about.sql` to add the About page content.
3. Open `http://localhost/group-assignment/about.php`.

The shared `settings.php` connects to `susnium_management` on `127.0.0.1` with the local XAMPP `root` account and an empty password.

Update confirmed contributions in the `about.contributions` column using phpMyAdmin. Reimporting `sql/about.sql` preserves existing rows. To share updated contributions with fresh installations, update the insert data in `sql/about.sql` too.
