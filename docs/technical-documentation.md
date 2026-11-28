# Home Maintenance Tracker – Technical Documentation

This document explains how the Home Maintenance Tracker was developed, how its different parts work together, and how application information is managed.

## 1. Application Architecture

The application consists of three main parts:

| Component | Technology | Purpose |
| --- | --- | --- |
| Frontend | Vue.js, JavaScript, HTML, CSS | Displays the application and allows users to interact with it |
| Backend | PHP | Processes requests, manages accounts, and handles maintenance operations |
| Database | MySQL / MariaDB | Stores user accounts, maintenance tasks, and maintenance history |

Separating these parts makes the application easier to maintain and update.

## 2. How the Application Works

The frontend communicates with the backend through an API using HTTP requests and JSON.

For example, when a user creates a maintenance task:

1. The user enters the task information.
2. The frontend sends the information to the backend.
3. The backend checks that the user is logged in and that the information is valid.
4. The task is saved to the database.
5. The backend returns a response.
6. The frontend updates the dashboard.

This process is also used when editing, completing, archiving, restoring, and deleting maintenance tasks.

After a successful change, the frontend retrieves updated maintenance tasks and history from the backend.

## 3. Frontend Organization

The frontend was developed using Vue.js. The application is divided into separate pages and reusable files.

### Application Pages

| File | Purpose |
| --- | --- |
| LoginView.vue | Account registration and login |
| DashboardView.vue | Displays maintenance tasks, statistics, and task management options |
| TaskView.vue | Creates and edits maintenance tasks |
| HistoryView.vue | Displays, searches, and deletes completed maintenance records |
| ArchivedView.vue | Displays, restores, and permanently deletes archived tasks |

### Supporting Files

| File | Purpose |
| --- | --- |
| App.vue | Main application layout |
| AppNavigation.vue | Desktop and mobile navigation |
| useAuth.js | Manages login information and user sessions |
| useMaintenanceApi.js | Manages maintenance tasks and history |
| api.js | Handles communication with the backend |
| router/index.js | Controls navigation between pages |

Vue Router also prevents users from accessing protected pages without logging in.

## 4. Backend Organization

The PHP backend is divided into three main directories.

| Directory | Purpose |
| --- | --- |
| api/ | Processes requests from the frontend |
| config/ | Manages application settings, database connections, and sessions |
| helpers/ | Contains reusable functions used throughout the backend |

The helper files handle common operations such as checking user permissions, validating information, limiting login attempts, and calculating recurring maintenance dates.

Private database information is stored in `app.local.php`, which is excluded from GitHub.

## 5. Database Design

The application uses five database tables.

| Table | Information Stored |
| --- | --- |
| users | Names, email addresses, passwords stored as hashes, and account creation dates |
| categories | Available maintenance categories |
| maintenance_tasks | Task names, descriptions, due dates, categories, status, recurring schedules, archive status, and most recent completion dates |
| maintenance_history | Completion dates, maintenance costs, and notes |
| login_limits | Information used to limit unsuccessful login attempts |

### Database Relationships

- A user can have multiple maintenance tasks.
- A category can be assigned to multiple maintenance tasks.
- A maintenance task can have multiple completion records.

The database uses foreign keys to maintain these relationships.

All tables use InnoDB, which helps maintain consistent database records and allows related changes to be saved together.

### Completion Date Tracking

The maintenance_tasks table contains a `last_completed_date` column that stores the most recent date a task was completed.

This value is stored separately from maintenance history so that recurring tasks can continue to validate completion dates even after their history has been deleted.

Tasks that have never been completed have an empty last completion date.

### Database Migrations

Database migrations allow existing installations to receive database updates without recreating the database.

| Migration | Purpose |
| --- | --- |
| 001_login_limits.sql | Adds the table used to limit unsuccessful login attempts |
| 002_last_completed_date.sql | Adds completion date tracking and fills it using existing maintenance history |

The complete database structure is available in `database/schema.sql`. Migration files are located in `database/migrations/`.

## 6. API Documentation

The API allows the frontend to communicate with the backend. Each endpoint is responsible for a specific application operation.

The application uses 16 API endpoints.

GET requests are used to retrieve information, while POST requests are used to submit information or make changes.

### Account Management

| Method | Endpoint | Purpose |
| --- | --- | --- |
| POST | /api/auth/register.php | Create an account |
| POST | /api/auth/login.php | Log into an account |
| POST | /api/auth/logout.php | Log out of an account |
| GET | /api/auth/session.php | Check whether a user is logged in |
| GET | /api/auth/csrf.php | Retrieve a security token |

### Maintenance Tasks

| Method | Endpoint | Purpose |
| --- | --- | --- |
| GET | /api/tasks/list.php | Retrieve maintenance tasks |
| POST | /api/tasks/create.php | Create a maintenance task |
| POST | /api/tasks/update.php | Edit a maintenance task |
| POST | /api/tasks/complete.php | Complete a maintenance task |
| POST | /api/tasks/archive.php | Archive a maintenance task |
| POST | /api/tasks/restore.php | Restore an archived task |
| POST | /api/tasks/delete.php | Permanently delete a task and its associated history |

### Categories and History

| Method | Endpoint | Purpose |
| --- | --- | --- |
| GET | /api/categories.php | Retrieve maintenance categories |
| GET | /api/history/list.php | Retrieve maintenance history |
| POST | /api/history/delete.php | Delete an individual maintenance history record |
| POST | /api/history/clear.php | Clear all maintenance history belonging to the user |

Users must be logged in to access maintenance tasks and history.

### Deletion Requests

The deletion endpoints require the following information:

| Endpoint | Required Information |
| --- | --- |
| /api/tasks/delete.php | task_id |
| /api/history/delete.php | history_id |
| /api/history/clear.php | confirm set to true |

The backend verifies that the requested records belong to the logged-in user before deleting them.

The Clear History endpoint requires an explicit confirmation value before processing the request.

### Response Codes

The backend returns response codes to indicate whether a request was successful or if a problem occurred.

| Code | Meaning |
| --- | --- |
| 200 | Request successful |
| 201 | Information created successfully |
| 400 | Invalid information submitted |
| 401 | Login required or incorrect login information |
| 403 | Access denied |
| 404 | Requested information not found |
| 405 | Request method not allowed |
| 409 | Request conflicts with existing information or status |
| 415 | Unsupported request format |
| 429 | Too many login attempts |
| 500 | Server error |

## 7. Application Security

Several security measures were implemented to protect user accounts and maintenance information.

| Security Feature | Purpose |
| --- | --- |
| Password hashing | Prevents passwords from being stored as plain text |
| User sessions | Keeps users logged in and identifies their accounts |
| Account permissions | Prevents users from accessing, modifying, or deleting another user's maintenance records |
| Prepared SQL statements | Helps prevent SQL injection |
| Input validation | Checks information before it is processed or saved |
| CSRF protection | Helps prevent unauthorized requests from other websites |
| Login rate limiting | Temporarily restricts repeated unsuccessful login attempts |
| HTTPS | Encrypts information sent between the browser and server |
| Private configuration files | Prevents visitors from accessing database credentials |
| Deletion confirmation | Helps prevent accidental deletion of maintenance records |

### Session Management

Users are required to log in again after 30 minutes of inactivity. Sessions also have a maximum lifetime of 24 hours.

Production session cookies use the Secure, HttpOnly, and SameSite=Lax settings for additional protection.

### Login Restrictions

The application limits unsuccessful login attempts to:

- Five failed attempts per account within 15 minutes.
- Thirty failed attempts per IP address within 15 minutes.

These restrictions help prevent repeated attempts to guess account passwords.

### Information Validation

Both the frontend and backend check submitted information. This includes required fields, email addresses, passwords, maintenance dates, recurring schedules, maintenance costs, and record identifiers.

The backend also checks that users have permission to access, modify, or delete the requested maintenance records.

Requests that change application information require a valid CSRF security token.

### Database Permissions

The application uses a separate database account instead of an administrative account.

The database account requires SELECT, INSERT, and UPDATE permissions. DELETE permissions are also required for the maintenance_tasks and maintenance_history tables.

The application does not require permission to create, alter, or drop database tables during normal use.

## 8. Maintenance Task Logic

### Creating and Editing Tasks

New tasks are assigned to the account that created them and are marked as pending.

Users can update task information, including the name, category, description, due date, and recurring schedule.

Archived tasks must be restored before they can be edited.

### Completing Tasks

When a maintenance task is completed, the application saves the completion date, cost, and notes to the maintenance history.

The most recent completion date is also saved in the maintenance_tasks table.

A non-recurring task is marked as completed.

A recurring task remains active, and its next due date is calculated automatically.

The history record and task changes are saved together using a database transaction. If either operation fails, the changes are reversed to prevent incomplete records.

### Recurring Maintenance

Recurring tasks can repeat after a specified number of days, weeks, months, or years.

The next due date is calculated using the existing maintenance schedule rather than the date the task was completed.

For example, a task due on December 1 that repeats every three months will normally have its next due date set to March 1.

If several scheduled dates have already passed, the application advances the schedule until the next due date is after the completion date.

The following rules apply when completing recurring tasks:

- The completion date cannot be in the future.
- The completion date must be after the previous completion date.
- Deleting maintenance history does not reset the most recent completion date.
- Deleting maintenance history does not change the next scheduled due date.

These rules prevent duplicate and backdated recurring task completions.

### Archiving and Restoring

Archiving removes a task from the active maintenance list without permanently deleting it.

Restoring a task removes its archived status while preserving its previous status and any remaining maintenance history.

A completed archived task cannot be restored if all of its maintenance history has been deleted. This prevents the task from becoming inaccessible through the application.

The user can permanently delete the archived task instead.

### Permanently Deleting Tasks

Users can permanently delete tasks from the Dashboard or Archived Tasks page.

Before deleting a task, the application asks the user to confirm the action.

The backend performs the following operations:

1. Verifies that the user is logged in.
2. Verifies that the task belongs to the user's account.
3. Deletes all maintenance history associated with the task.
4. Deletes the maintenance task.
5. Returns a response to the frontend.

The deletion operations are performed together using a database transaction. If an operation fails, the changes are reversed.

Permanently deleted tasks and their associated history cannot be recovered through the application.

### Deleting Maintenance History

Users can delete individual maintenance history records or clear all maintenance history belonging to their account.

Deleting maintenance history affects the saved completion records but does not automatically delete every associated task.

| Task Type | Behavior After All Associated History Is Deleted |
| --- | --- |
| Pending task | Preserved |
| Recurring task | Preserved |
| Archived task | Preserved |
| Completed non-recurring task that is not archived | Permanently removed |

Completed non-recurring tasks that are not archived are removed when they no longer have any maintenance history because they would otherwise remain inaccessible through the application.

Recurring tasks retain their next due date and most recent completion date.

History deletion and any necessary task cleanup are performed together using a database transaction to maintain consistent records.

## 9. Dashboard Calculations

The dashboard displays three maintenance statistics.

| Statistic | How It Is Calculated |
| --- | --- |
| Upcoming Maintenance | Pending tasks that are due today or in the future |
| Overdue Maintenance | Pending tasks that have passed their due date |
| Completed Maintenance | Total number of remaining maintenance history records |

Archived tasks are excluded from upcoming and overdue maintenance counts.

Recurring tasks can contribute multiple completed maintenance records over time.

When maintenance history is deleted, the completed maintenance count decreases to reflect the remaining history records.

Clearing all maintenance history resets the completed maintenance count to zero.

### Task Sorting and Overdue Highlighting

Active maintenance tasks are displayed in order of earliest due date.

Overdue tasks are visually highlighted to make them easier to identify.

These features help users prioritize maintenance tasks that require attention.

## 10. Error Handling

The application displays messages when a request cannot be completed.

Common situations include:

- Incorrect login information
- Missing or invalid form information
- Expired login sessions
- Database connection problems
- Temporary server connection problems
- Invalid or duplicate completion dates
- Requests to access or delete unavailable records
- Attempts to restore completed archived tasks without maintenance history

Unexpected server errors are recorded in private log files instead of displaying sensitive technical information to users.

A temporary connection problem does not automatically log the user out.

Database transactions help prevent incomplete changes when an error occurs during task completion or deletion.

## 11. Responsive Design

The application was designed to work on computers, tablets, and mobile devices.

| Device | Screen Width |
| --- | --- |
| Mobile | Below 768 pixels |
| Tablet | 768–1023 pixels |
| Desktop | 1024 pixels and above |

The layout adjusts based on the available screen space. Smaller devices use a collapsible navigation menu, adjustable forms, and horizontally scrollable maintenance tables.

## 12. Production Environment

The application is hosted through TotalChoice Hosting using Apache, PHP, and MySQL.

The Vue frontend is built into files that can be displayed by the web server. The PHP backend processes requests and communicates with the database.

Private configuration files, helper files, and server logs are stored outside the public website directory.

A PowerShell script is included to prepare the public and private files for deployment.

The script checks that required application files and API endpoints are included in the deployment packages.

Database migrations are applied separately before deploying application updates that require database changes.

Additional setup information is available in the [Installation and Deployment Guide](installation-deployment.md).

## 13. Current Limitations

The current version has several limitations that could be addressed in future development:

- Maintenance reminders are displayed on the dashboard rather than sent through notifications.
- Users cannot create custom maintenance categories.
- Image and receipt attachments are not supported.
- Automated password recovery is not available.
- Changes made on another device may require refreshing the page.
- Maintenance history displays the current task name and category rather than the original information.
- Monthly recurring dates may shift when adjusted for shorter months.
- Individual maintenance history records cannot be edited.
- Permanently deleted tasks and history cannot be recovered through the application.
- The completed maintenance count reflects remaining history records rather than all previous completions.
- The most recent completion date remains stored for preserved tasks even after their maintenance history is deleted.
- Testing is primarily performed manually.

These limitations provide opportunities to improve the application in future versions.