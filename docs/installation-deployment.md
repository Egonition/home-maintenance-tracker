# Home Maintenance Tracker – Installation and Deployment Guide

This guide explains how to set up the application on a local computer, deploy it to a web server, update an existing installation, and troubleshoot common problems.

## 1. System Requirements

### Local Development

- Windows, macOS, or Linux
- Node.js and npm compatible with the project's Vite version
- PHP 8.3 or newer
- MySQL or MariaDB
- Git
- A modern web browser
- A code editor such as Visual Studio Code

XAMPP is recommended for Windows because it includes PHP, MariaDB, and phpMyAdmin.

### Web Hosting

- Apache web server
- PHP 8.3 or newer
- MySQL or MariaDB
- HTTPS support
- Support for `.htaccess` files
- A private directory outside the public website directory

Required PHP extensions include PDO, PDO MySQL, mbstring, and session support.

## 2. Download the Project

Clone the GitHub repository:

    git clone https://github.com/Egonition/home-maintenance-tracker.git

Open the project directory:

    cd home-maintenance-tracker

The repository is private, so access must be granted before downloading the project.

## 3. Set Up the Local Database

1. Open the XAMPP Control Panel.
2. Start Apache and MySQL.
3. Open http://localhost/phpmyadmin/.
4. Select the Import tab.
5. Import `database/schema.sql`.

This will create the `home_maintenance_tracker` database with the following tables:

- users
- categories
- maintenance_tasks
- maintenance_history
- login_limits

The categories table should contain eight maintenance categories.

The maintenance_tasks table includes a `last_completed_date` column used to track the most recent completion of a task, even when its maintenance history is deleted.

If updating an existing database, follow the migration instructions in Section 14 instead of importing the initial schema.

### Create a Database User

Create a separate database user for the application instead of using the root account.

Run the following SQL commands using an administrative database account:

    CREATE USER 'hmt_app'@'localhost'
    IDENTIFIED BY 'REPLACE_WITH_A_STRONG_PASSWORD';

    GRANT SELECT, INSERT, UPDATE
    ON home_maintenance_tracker.*
    TO 'hmt_app'@'localhost';

    GRANT DELETE
    ON home_maintenance_tracker.maintenance_tasks
    TO 'hmt_app'@'localhost';

    GRANT DELETE
    ON home_maintenance_tracker.maintenance_history
    TO 'hmt_app'@'localhost';

Replace the example password with your own password.

DELETE permissions are required to permanently delete maintenance tasks and maintenance history. These permissions are limited to the tables that require them.

## 4. Configure the Backend

Open the `backend/config/` directory and copy `app.example.php` to a new file named `app.local.php`.

Update the file with your database information.

Example:

    <?php

    return [
        'environment' => 'development',

        'database' => [
            'host' => '127.0.0.1',
            'port' => 3306,
            'name' => 'home_maintenance_tracker',
            'username' => 'hmt_app',
            'password' => 'REPLACE_WITH_YOUR_PASSWORD',
        ],
    ];

The `app.local.php` file contains private database information and should never be uploaded to GitHub.

## 5. Install and Run the Application

### Install Frontend Dependencies

From the project directory, run:

    cd frontend
    npm ci

If the package-lock.json file is unavailable, use `npm install` instead.

### Start the Backend

Open a terminal from the project directory:

    cd backend
    php -S 127.0.0.1:8000

If you are using XAMPP on Windows and the PHP command is unavailable, use:

    & "C:\xampp\php\php.exe" -S 127.0.0.1:8000

### Start the Frontend

Open a separate terminal from the project directory:

    cd frontend
    npm run dev

Open the application in your browser:

http://localhost:5173

Keep MySQL and both terminals running while using the application locally.

### Verify the Installation

Create a test account, log in, and create several maintenance tasks.

Verify that tasks can be edited, completed, archived, restored, and permanently deleted.

Create a recurring task and verify that its next due date is calculated correctly. Delete its maintenance history and verify that the task and its schedule are preserved.

Test individual history deletion and the Clear History feature using disposable test records.

Log out and log back in to make sure your information was saved.

## 6. Production Hosting Environment

The live application is hosted through TotalChoice Hosting.

**Live application:** https://maintenance.egonition.com

The hosting environment uses Apache, PHP, MySQL, cPanel, and HTTPS.

Node.js is used to build the application locally but is not required on the web server.

## 7. Set Up the Production Database

Using cPanel:

1. Create a database for the application.
2. Create a database user.
3. Assign the user to the database.
4. Grant SELECT, INSERT, UPDATE, and DELETE permissions.
5. Open phpMyAdmin and select the new database.
6. Import the database schema.

If table-specific permissions are available, limit DELETE permissions to the maintenance_tasks and maintenance_history tables.

Before importing, make a copy of `database/schema.sql` and remove the `CREATE DATABASE` and `USE` statements.

Keep the remaining table definitions and InnoDB settings unchanged.

Verify that all five tables were created, the categories table contains eight records, and the maintenance_tasks table includes the `last_completed_date` column.

Do not import the initial database schema over an existing database containing user information.

## 8. Prepare the Hosting Directories

The application separates public website files from private backend files.

The hosting directory should look like this:

    hosting-account/
    ├── hmt_private/
    │   ├── config/
    │   ├── helpers/
    │   └── logs/
    │
    └── public_html/
        └── maintenance/
            ├── api/
            ├── assets/
            ├── .htaccess
            ├── favicon.svg
            └── index.html

The maintenance subdomain points to `public_html/maintenance/`.

The `hmt_private` directory must remain outside `public_html` to prevent visitors from accessing private files.

Different hosting directory structures may require changes to the backend configuration.

## 9. Configure the Production Backend

Create `app.local.php` inside `hmt_private/config/`.

Example:

    <?php

    return [
        'environment' => 'production',

        'database' => [
            'host' => 'localhost',
            'port' => 3306,
            'name' => 'HOSTING_PREFIX_DATABASE_NAME',
            'username' => 'HOSTING_PREFIX_DATABASE_USER',
            'password' => 'REPLACE_WITH_YOUR_PASSWORD',
        ],
    ];

Replace the example values with your production database information.

Some hosting providers automatically add a prefix to database names and usernames. Make sure the full names are entered.

## 10. Build the Application

The project includes a PowerShell script that prepares the files needed for deployment.

From the project directory, run:

    .\scripts\build-deployment.ps1

If PowerShell prevents the script from running, review the script and use:

    powershell.exe -NoProfile -ExecutionPolicy Bypass -File ".\scripts\build-deployment.ps1"

The script creates two ZIP files:

| File | Purpose |
| --- | --- |
| hmt-public.zip | Website files and public API files |
| hmt-private.zip | Private backend files |

Both files are saved in the `deployment/` directory.

The script checks that required application files and API endpoints are included before creating the ZIP files.

Private database credentials and database SQL files are not included in these files.

Database migrations must be applied separately before deploying an update that requires database changes.

The script is designed for Windows PowerShell. Other operating systems may require manual packaging.

## 11. Upload the Application

### Private Files

Using cPanel File Manager:

1. Upload `hmt-private.zip` to the `hmt_private` directory.
2. Extract the ZIP file.
3. Verify that the config and helpers directories exist.
4. Create the logs directory if needed.
5. Create or preserve the production `app.local.php` file.
6. Delete the uploaded ZIP file.

### Public Files

1. Open `public_html/maintenance/`.
2. Back up any existing application files and `.htaccess` configuration.
3. Upload `hmt-public.zip`.
4. Extract the ZIP file.
5. Verify that `index.html`, `favicon.svg`, `.htaccess`, and the assets and api directories are present.
6. Preserve any required hosting-generated `.htaccess` settings.
7. Delete the uploaded ZIP file.

Make sure the public files are extracted directly into the maintenance directory rather than an additional folder.

### File Permissions

The following permissions are used for the current hosting environment:

| File or Directory | Permissions |
| --- | --- |
| Public directories | 755 |
| Public files | 644 |
| Private directories | 700 |
| Private configuration files | 600 |
| Private helper files | 600 |
| Private logs directory | 700 |

These settings may vary depending on the hosting provider. PHP must be able to read the private files and write to the logs directory.

Avoid using 777 permissions.

## 12. Website Configuration and Security

The included `.htaccess` file handles website navigation, HTTPS redirects, and additional security settings.

It is currently configured for `maintenance.egonition.com`. If deploying to another domain, update the domain settings in this file.

Preserve any additional settings created by the hosting provider.

Before making the application available:

- Enable a valid SSL certificate for the domain.
- Verify that HTTP redirects to HTTPS.
- Verify that the browser reports a secure connection.
- Verify that private backend files cannot be accessed publicly.
- Verify that production session cookies use the Secure setting.

Do not enter account credentials if the browser displays a certificate warning.

## 13. Verify the Deployment

After uploading the application, verify the following:

- The website loads without errors.
- The database connection works.
- Account registration and login work.
- Maintenance categories are available.
- Tasks can be created, edited, completed, archived, and restored.
- Dashboard tasks are displayed in order of earliest due date.
- Overdue tasks are clearly identified.
- Recurring maintenance dates are calculated correctly.
- Maintenance history is saved.
- Tasks and their associated history can be permanently deleted.
- Individual maintenance history records can be deleted.
- All maintenance history can be cleared.
- Active, recurring, and archived tasks are preserved when history is cleared.
- Completed non-recurring tasks without history are removed unless archived.
- Recurring tasks retain their most recent completion date after history deletion.
- Duplicate and backdated recurring completions are prevented.
- Completed archived tasks without history cannot be restored.
- Users can only access, modify, and delete their own maintenance records.
- Login restrictions and request security work correctly.
- The application works on desktop, tablet, and mobile devices.

Use a separate test account when testing deletion features to avoid removing actual maintenance records.

Remove any temporary diagnostic files after testing.

Additional testing information is available in the [Testing Summary](testing-summary.md).

## 14. Updating the Application

When changes are ready to be deployed:

1. Test the changes locally.
2. Commit and push the changes to GitHub.
3. Run the deployment script.
4. Temporarily restrict access to the live application during the update.
5. Back up the production database and application files.
6. Apply any required database migrations.
7. Update database user permissions if needed.
8. Upload and extract the updated public and private files.
9. Preserve the production database configuration and hosting settings.
10. Remove outdated files when safe and delete uploaded ZIP files.
11. Test the live application before restoring normal access.

Do not replace the production database or database credentials with your local development information.

### Database Migrations

Database migrations are located in the `database/migrations/` directory.

| Migration | Purpose |
| --- | --- |
| `001_login_limits.sql` | Adds the table used to limit unsuccessful login attempts. |
| `002_last_completed_date.sql` | Adds completion date tracking to maintenance tasks. |

Migrations allow existing databases to be updated without recreating the database or removing existing user information.

New installations using the latest database schema do not need migrations that are already included in the schema.

Only apply migrations that have not already been applied to the database.

### Completion Date Migration

The `002_last_completed_date.sql` migration adds the `last_completed_date` column to the maintenance_tasks table and fills it using the most recent completion date available in each task's existing maintenance history.

To apply this migration:

1. Back up the database.
2. Open phpMyAdmin.
3. Select the existing application database.
4. Verify that the `last_completed_date` column does not already exist in the maintenance_tasks table.
5. Open the Import tab.
6. Select `database/migrations/002_last_completed_date.sql`.
7. Run the import.
8. Verify that the new column exists.
9. Verify that tasks with existing maintenance history have their most recent completion date recorded.

Tasks without existing maintenance history may have an empty last completion date. Completion dates from previously deleted history cannot be recovered by this migration.

Apply this migration before uploading the updated application files. The updated backend requires this column to process maintenance task completions.

If the migration fails, resolve the issue before continuing with the deployment.

### Updating Database Permissions

Existing installations may require additional database permissions to support permanent task deletion and maintenance history deletion.

For local installations, run the following commands using an administrative database account:

    GRANT DELETE
    ON home_maintenance_tracker.maintenance_tasks
    TO 'hmt_app'@'localhost';

    GRANT DELETE
    ON home_maintenance_tracker.maintenance_history
    TO 'hmt_app'@'localhost';

Replace the example database username and host with the existing application's database account.

For production installations:

1. Open cPanel.
2. Open the database management section.
3. Locate the application's database and assigned user.
4. Add DELETE permission while keeping the existing permissions.
5. Save the changes.

The application does not require permission to create, alter, or drop database tables during normal use.

## 15. Backups and Recovery

Regularly back up the following:

- Production database
- Private application configuration
- `.htaccess` configuration
- Production application files

Keep backups in a secure location outside the public website directory.

GitHub stores previous versions of the source code but does not back up user information stored in the database.

Permanently deleted tasks and maintenance history cannot be recovered through the application.

If an update fails, restore the previous working application files and verify that they remain compatible with the database. Only restore a database backup when necessary, since newer user information could be lost.

## 16. Troubleshooting

| Problem | Possible Solution |
| --- | --- |
| Website does not load | Verify that the public files were uploaded to the correct directory. |
| Application cannot connect to the backend | Verify that the PHP server is running locally or that the production backend files are in the correct directories. |
| Database connection fails | Check the database name, username, password, permissions, and PDO MySQL extension. |
| Database import fails | Verify that the correct database is selected and that the schema uses InnoDB. |
| Tasks or maintenance history cannot be deleted | Verify that the application database user has DELETE permissions on the required tables. |
| Task completion fails after an update | Verify that the completion date migration was applied and that the last_completed_date column exists. |
| Database migration reports a duplicate column | Check whether the migration has already been applied before attempting to run it again. |
| Recurring task completion date is rejected | Verify that the completion date is after the previous completion and is not in the future. |
| Completed archived task cannot be restored | Verify that the task still has maintenance history. If its history was deleted, the task can be permanently deleted instead. |
| New features do not work after deployment | Verify that the updated frontend and all required API files were uploaded. |
| Refreshing a page displays a 404 error | Verify that the .htaccess file exists and that Apache rewrite rules are enabled. |
| Internal server error | Check the PHP error logs, file permissions, and application configuration. |
| HTTPS certificate warning | Verify that the SSL certificate is valid and matches the website domain. |

For hosting-related problems, contact the hosting provider for assistance.

For help using the application, see the [User Guide](user-guide.md).