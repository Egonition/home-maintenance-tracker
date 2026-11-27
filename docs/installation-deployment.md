# Home Maintenance Tracker – Installation and Deployment Guide

This guide explains how to set up the application on a local computer, deploy it to a web server, and troubleshoot common problems.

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

### Create a Database User

Create a separate database user for the application instead of using the root account.

Run the following SQL commands using an administrative database account:

    CREATE USER 'hmt_app'@'localhost'
    IDENTIFIED BY 'REPLACE_WITH_A_STRONG_PASSWORD';

    GRANT SELECT, INSERT, UPDATE
    ON home_maintenance_tracker.*
    TO 'hmt_app'@'localhost';

Replace the example password with your own password.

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

Create a test account, log in, and create a maintenance task. Verify that the task can be edited, completed, archived, and restored.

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
4. Grant SELECT, INSERT, and UPDATE permissions.
5. Open phpMyAdmin and select the new database.
6. Import the database schema.

Before importing, make a copy of `database/schema.sql` and remove the `CREATE DATABASE` and `USE` statements.

Keep the remaining table definitions and InnoDB settings unchanged.

Verify that all five tables were created and that the categories table contains eight records.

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

Private database credentials are not included in these files.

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
- Recurring maintenance dates are calculated correctly.
- Maintenance history is saved.
- Users can only access their own maintenance records.
- Login restrictions and request security work correctly.
- The application works on desktop, tablet, and mobile devices.

Remove any temporary diagnostic files after testing.

Additional testing information is available in the [Testing Summary](testing-summary.md).

## 14. Updating the Application

When changes are ready to be deployed:

1. Test the changes locally.
2. Commit and push the changes to GitHub.
3. Back up the production database and application files.
4. Run the deployment script.
5. Apply any required database updates.
6. Upload and extract the updated public and private files.
7. Preserve the production database configuration and hosting settings.
8. Remove outdated files when safe and delete uploaded ZIP files.
9. Test the live application.

Do not replace the production database or database credentials with your local development information.

## 15. Backups and Recovery

Regularly back up the following:

- Production database
- Private application configuration
- `.htaccess` configuration
- Production application files

Keep backups in a secure location outside the public website directory.

GitHub stores previous versions of the source code but does not back up user information stored in the database.

If an update fails, restore the previous working application files. Only restore a database backup when necessary, since newer user information could be lost.

## 16. Troubleshooting

| Problem | Possible Solution |
| --- | --- |
| Website does not load | Verify that the public files were uploaded to the correct directory. |
| Application cannot connect to the backend | Verify that the PHP server is running locally or that the production backend files are in the correct directories. |
| Database connection fails | Check the database name, username, password, permissions, and PDO MySQL extension. |
| Database import fails | Verify that the correct database is selected and that the schema uses InnoDB. |
| Refreshing a page displays a 404 error | Verify that the .htaccess file exists and that Apache rewrite rules are enabled. |
| Internal server error | Check the PHP error logs, file permissions, and application configuration. |
| HTTPS certificate warning | Verify that the SSL certificate is valid and matches the website domain. |

For hosting-related problems, contact the hosting provider for assistance.

For help using the application, see the [User Guide](user-guide.md).