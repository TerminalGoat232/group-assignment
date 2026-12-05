# Susnium Clean Energy - COS10026 Group Assignment

Group G03's COS10026 Web Technology Project: a PHP/MySQL job listing and 
expression-of-interest (EOI) management website. 

## Requirements 

- XAMPP (Apache, MySQL/MariaDB, PHP 8+)
- A web browser

## Setup

1. Open XAMPP Manager and start all of its services.
2. Open phpMyAdmin via `http://localhost/phpmyadmin/index.php` and import `sql/db.sql`.
   It creates the `susnium_management` database, all tables and the initial data (jobs,
   skills, About page data and the admin user).
3. Check `settings.php`. By default it connects to `susnium_management` on
   `127.0.0.1` using the local XAMPP `root` account with an empty password.
4. Open a terminal in the project folder and start the PHP development server:

   ```sh
   php -S localhost:8000
   ```

6. Open <http://localhost:8000/> in your browser.

## Pages

- `index.php` - company home page and service search
- `jobs.php` - job listings loaded from the `jobs` table, with search
- `apply.php` / `process_eoi.php` - EOI form, validation and database insert
- `about.php` - group profile and member contributions loaded from the database
- `login.php` / `manage.php` - manager login and EOI management (view, search,
  sort, update status, delete by job reference)

> [!NOTE]
> ## Updating About content
> Update the `about.contributions` column directly in phpMyAdmin. For fresh
installations, also edit the `INSERT INTO about` section in `sql/db.sql` so the
shared file stays up to date. Note that importing `sql/db.sql` resets the
database, so only reimport it when you intend to start over.

> [!WARNING]
> The first assignment is archived, and you can find it on Assignment-1 branch.
> It is currently being hosted as our github page instead of the assignment 2 (Github does not support backend deployment).

## Links
- GitHub: <https://github.com/terminalgoat232/group-assignment>
- Jira: <https://student-team-axpqzj74.atlassian.net/jira/software/projects/AWPP1G/boards/3>
