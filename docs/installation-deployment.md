
# Home Maintenance Tracker - Installation and Deployment Guide

## 1. Introduction

This document provides instructions for installing, configuring, running, and deploying the Home Maintenance Tracker.

The application supports both a local development environment and a production hosting environment.

## 2. System Requirements

### Local Development

- Windows, macOS, or Linux
- Node.js and npm compatible with the project's Vite version
- PHP 8.3 or newer
- MySQL or MariaDB
- Git
- A modern web browser
- A code editor such as Visual Studio Code

XAMPP is recommended for Windows development because it provides PHP, MariaDB, and phpMyAdmin.

### Production Hosting

- Apache web server
- PHP 8.3 or newer
- MySQL or MariaDB
- HTTPS support with a valid SSL certificate
- Support for Apache rewrite rules and .htaccess files
- Access to a private directory outside the public web directory
- Access to database management tools

The following PHP extensions and capabilities are required:

- PDO
- PDO MySQL
- Multibyte String (mbstring)
- PHP session support

## 3. Obtain the Source Code

Clone the GitHub repository:

    git clone https://github.com/Egonition/home-maintenance-tracker.git

Navigate to the project directory:

    cd home-maintenance-tracker

Access to the private GitHub repository must be granted before cloning.

## 4. Local Database Setup

### Start the Database Server

If using XAMPP:

1. Open the XAMPP Control Panel.
2. Start Apache.
3. Start MySQL.
4. Open phpMyAdmin at http://localhost/phpmyadmin/.

Apache is needed for accessing phpMyAdmin through XAMPP. The application backend uses a separate PHP development server.

### Import the Database Schema

1. Open phpMyAdmin.
2. Select the Import tab.
3. Select database/schema.sql from the project directory.
4. Execute the import.

The schema creates the home_maintenance_tracker database and its required tables.

The following tables should exist after importing the schema:

- users
- categories
- maintenance_tasks
- maintenance_history
- login_limits

The categories table should contain eight predefined maintenance categories.

The schema uses the InnoDB storage engine to support foreign keys and database transactions.

### Create a Database User

Create a dedicated database user instead of using the root database account.

The application database user requires the following permissions:

- SELECT
- INSERT
- UPDATE

Example SQL commands for a local development environment:

    CREATE USER 'hmt_app'@'localhost'
    IDENTIFIED BY 'REPLACE_WITH_A_STRONG_PASSWORD';

    GRANT SELECT, INSERT, UPDATE
    ON home_maintenance_tracker.*
    TO 'hmt_app'@'localhost';

Use an administrative database account when importing the schema or applying database migrations.

## 5. Backend Configuration

Navigate to the backend/config directory.

Copy app.example.php to a new file named app.local.php.

The local configuration file contains environment-specific settings and database credentials.

Example development configuration:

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

Replace the example database credentials with the credentials created during database setup.

The app.local.php file is excluded from Git version control because it contains sensitive information.

Never commit actual database credentials to the repository.

## 6. Frontend Installation

Open a terminal from the project root.

Navigate to the frontend directory:

    cd frontend

Install the required dependencies:

    npm ci

The npm ci command installs dependencies using the project's package-lock.json file.

If the lock file is unavailable, use npm install instead.

## 7. Running the Application Locally

The local development environment requires the database server, PHP backend, and Vue frontend to be running.

### Start the PHP Backend

Open a terminal from the project root:

    cd backend

Start the PHP development server:

    php -S 127.0.0.1:8000

If PHP is installed through XAMPP and is not available in the system PATH, use the following PowerShell command:

    & "C:\xampp\php\php.exe" -S 127.0.0.1:8000

The PHP backend should now be available at:

http://127.0.0.1:8000

### Start the Vue Frontend

Open a separate terminal from the project root:

    cd frontend

Start the Vite development server:

    npm run dev

The frontend should now be available at:

http://localhost:5173

The Vite development configuration forwards API requests to the local PHP backend.

Use the frontend address to access the application.

## 8. Verify the Local Installation

After starting the application:

1. Open the frontend in a web browser.
2. Register a test account.
3. Log into the application.
4. Create a maintenance task.
5. Edit the maintenance task.
6. Complete the maintenance task.
7. Verify that the completion appears in History.
8. Archive and restore a task.
9. Log out and log back in.
10. Verify that maintenance records remain available.

Successful completion of these steps verifies the basic connection between the frontend, backend, and database.

## 9. Production Hosting Environment

The Home Maintenance Tracker is deployed using TotalChoice Hosting.

Live application:

https://maintenance.egonition.com

The production environment uses:

- Apache
- PHP
- MySQL
- cPanel
- HTTPS

The frontend is compiled into static production assets.

The PHP API processes application requests and communicates with the production database.

Node.js and Vite are not required to run the compiled application on the production server.

## 10. Production Database Setup

Create a production database using the hosting provider's database management tools.

In cPanel:

1. Open the database management section.
2. Create a database for the application.
3. Create a dedicated database user.
4. Assign the user to the application database.
5. Grant SELECT, INSERT, and UPDATE permissions.
6. Open phpMyAdmin.
7. Select the newly created database.
8. Import the application database schema.

Shared hosting providers may automatically add an account prefix to database names and usernames.

When importing the schema into an existing production database, create a production copy of schema.sql and remove its CREATE DATABASE and USE statements.

Do not remove the table definitions, foreign keys, storage engine settings, or predefined category records.

The database tables should use InnoDB.

After importing the schema, verify that all five tables exist and that the categories table contains eight records.

Do not reimport the initial schema over an existing production database containing user data.

Future database changes should be handled through reviewed migration scripts.

## 11. Production Directory Structure

The production environment separates publicly accessible files from private backend files.

Example hosting directory structure:

    hosting-account/
    ├── hmt_private/
    │   ├── config/
    │   │   ├── app.php
    │   │   ├── app.local.php
    │   │   ├── database.php
    │   │   └── session.php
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

The maintenance subdomain points to the public_html/maintenance directory.

The hmt_private directory is located outside public_html.

This prevents private configuration files, backend helpers, and application logs from being directly accessed through the web server.

The backend bootstrap file supports the local and production directory structures used by this project.

Different hosting directory layouts may require adjustments to the bootstrap configuration.

## 12. Production Configuration

Create app.local.php inside the private configuration directory.

Example production configuration:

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

Replace the example values with the production database credentials.

The production configuration must remain outside the public web directory.

The production environment enables additional security requirements, including secure session cookies and HTTPS enforcement.

## 13. Build the Production Application

The project includes a PowerShell script that automates the production build and deployment packaging process.

From the project root, run:

    .\scripts\build-deployment.ps1

If PowerShell execution restrictions prevent the script from running, review the script and use:

    powershell.exe -NoProfile -ExecutionPolicy Bypass -File ".\scripts\build-deployment.ps1"

The script performs the following operations:

1. Builds the Vue frontend.
2. Creates the deployment directory.
3. Copies the compiled frontend files.
4. Copies the public PHP API files.
5. Copies the required private backend files.
6. Checks for required deployment files.
7. Checks for sensitive or unnecessary files.
8. Creates separate public and private ZIP archives.

The generated deployment files are:

    deployment/
    ├── hmt-public.zip
    └── hmt-private.zip

The deployment directory is excluded from Git version control.

The build script does not include the private app.local.php configuration file.

The script is intended for the Windows PowerShell development environment. Other operating systems may require manual packaging or an equivalent script.

## 14. Deploy the Private Backend

Using cPanel File Manager:

1. Create the hmt_private directory outside public_html.
2. Upload hmt-private.zip into the private directory.
3. Extract the ZIP archive.
4. Verify that the config and helpers directories exist.
5. Create the logs directory if necessary.
6. Create or preserve the production app.local.php file.
7. Remove the uploaded ZIP archive.

Verify that the private files are readable by the PHP application and that the logs directory is writable by the application.

Do not place private backend files inside public_html.

## 15. Deploy the Public Application

Using cPanel File Manager:

1. Open the document root for the maintenance subdomain.
2. Back up any existing application files and Apache configuration.
3. Upload hmt-public.zip.
4. Extract the ZIP archive.
5. Verify that index.html exists in the document root.
6. Verify that the assets and api directories exist.
7. Verify that favicon.svg and .htaccess exist.
8. Preserve any required hosting-generated Apache directives.
9. Remove the uploaded ZIP archive.

The compiled frontend files must be located directly inside the subdomain's document root.

Avoid creating an additional nested deployment directory.

## 16. Apache Configuration

The application uses an .htaccess file to configure Apache behavior.

The configuration provides:

- Vue Router support
- HTTPS enforcement
- Canonical domain enforcement
- Separate handling of API requests
- Disabled directory browsing
- HTTP security headers
- Protection against access to sensitive file types

Frontend routes that do not correspond to existing files or directories are directed to index.html.

API requests are excluded from the frontend routing rules.

The production configuration is designed for maintenance.egonition.com.

If deploying to another domain, update the domain-specific rewrite rules before deployment.

If the hosting provider generates additional .htaccess directives, preserve those directives when updating the application configuration.

Enable the display of hidden files in cPanel File Manager to locate .htaccess.

## 17. File and Directory Permissions

The following permissions are used as a starting point for the production environment:

| File or Directory | Permissions |
| --- | --- |
| Public directories | 755 |
| Public files | 644 |
| Private directories | 700 |
| Private configuration files | 600 |
| Private helper files | 600 |
| Private logs directory | 700 |

These permissions assume PHP runs with the hosting account's user permissions.

Different hosting configurations may require adjustments.

Verify that PHP can read the private backend files and write application logs.

Avoid using 777 permissions.

## 18. HTTPS Configuration

The production application requires HTTPS.

Before allowing users to access the application:

1. Configure the maintenance subdomain.
2. Install or enable a valid SSL certificate.
3. Verify that the certificate matches the subdomain.
4. Confirm that HTTP requests redirect to HTTPS.
5. Confirm that the browser reports a secure connection.
6. Verify that production session cookies use the Secure attribute.

Do not submit account credentials through an invalid or untrusted HTTPS connection.

## 19. Production Verification

After deploying the application, verify the following:

### Server Configuration

- PHP version meets the application requirements.
- Required PHP extensions are available.
- The private backend directory is accessible to PHP.
- Application configuration files are readable.
- The logs directory is writable.
- The database connection is successful.
- All required database tables exist.

### Application Functionality

- Registration and login work.
- Protected routes require authentication.
- Maintenance categories load correctly.
- Maintenance tasks can be created and edited.
- Recurring maintenance dates calculate correctly.
- Maintenance history is recorded.
- Tasks can be archived and restored.
- Records remain available after logging out and logging back in.

### Security

- HTTPS is enforced.
- Unauthenticated API requests are rejected.
- CSRF protection is functioning.
- Users cannot access another user's maintenance records.
- Private configuration files are not publicly accessible.
- Login rate limiting is functioning.
- Detailed PHP errors are not displayed publicly.

### Responsive Design

- Desktop layouts are usable.
- Tablet layouts are usable.
- Mobile layouts are usable.
- Navigation and forms function correctly.

Remove temporary diagnostic scripts after completing deployment verification.

## 20. Updating the Production Application

When application changes are ready for deployment:

1. Test the changes locally.
2. Commit the changes using Git.
3. Push the changes to GitHub.
4. Back up the production database and application files.
5. Generate new deployment packages.
6. Apply any required database migrations.
7. Update the private backend files.
8. Update the public application files.
9. Preserve the production app.local.php configuration.
10. Preserve required production Apache directives.
11. Remove obsolete application assets when safe.
12. Remove uploaded deployment archives.
13. Test the updated production application.

Do not overwrite the production database with the local development database.

Do not overwrite production credentials with development credentials.

Database migrations and application updates should be coordinated to prevent incompatible application versions.

## 21. Backup and Recovery

Regular backups are recommended for the production environment.

Important backup items include:

- Production database
- Private application configuration
- Production Apache configuration
- Current production application files

The GitHub repository provides version history for application source code but does not replace database backups.

Store backups securely outside the public web directory.

If a deployment fails, restore the previous compatible application files and configuration.

Restore a database backup only when necessary and after considering whether newer user data would be lost.

## 22. Troubleshooting

### Frontend Does Not Load

Possible causes:

- Missing index.html
- Incorrect document root
- Missing compiled assets
- Incorrect Apache configuration

Verify that the production files were extracted into the correct directory.

### Frontend Loads but API Requests Fail

Possible causes:

- PHP backend is not running locally.
- Incorrect Vite proxy configuration.
- Missing production API files.
- Incorrect private backend directory.
- PHP configuration errors.

Review browser network requests and server error logs.

### Database Connection Fails

Possible causes:

- Incorrect database credentials
- Incorrect database name
- Database server unavailable
- Missing PDO MySQL extension
- Insufficient database permissions

Verify the database configuration and confirm that the database server is available.

### Database Import Fails

Possible causes:

- Insufficient database permissions
- Existing database tables
- Unsupported database configuration
- Incorrect storage engine settings

Verify that the schema uses InnoDB and that the correct database is selected.

### Refreshing a Page Returns a 404 Error

Possible causes:

- Missing .htaccess file
- Apache rewrite rules are unavailable.
- Incorrect Vue Router fallback configuration.

Verify that the frontend routing rules are configured correctly.

### Internal Server Error

Possible causes:

- Invalid Apache directives
- Incorrect PHP file permissions
- Missing backend files
- Invalid application configuration

Review the hosting provider's error logs and the private application logs.

### HTTPS Certificate Warning

Possible causes:

- SSL certificate has not been issued.
- SSL certificate does not match the subdomain.
- Incorrect hosting or DNS configuration.

Resolve the certificate issue before entering account credentials.

## 23. Conclusion

The Home Maintenance Tracker supports both local development and production deployment.

The separation of public application files and private backend configuration improves security and maintainability.

The automated deployment script simplifies the production build process, while the documented installation and deployment procedures allow the application to be maintained and updated in the future.