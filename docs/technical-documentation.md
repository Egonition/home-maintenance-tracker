
# Home Maintenance Tracker - Technical Documentation

## 1. Introduction

The Home Maintenance Tracker is a full-stack web application developed to help homeowners manage maintenance tasks, recurring maintenance schedules, and completed maintenance records.

This document explains the application's architecture, database structure, backend API, frontend organization, security implementation, and core application logic.

## 2. Application Architecture

The application follows a three-tier architecture that separates the user interface, application logic, and data storage.

### Presentation Layer

The presentation layer is developed using Vue.js 3, JavaScript, HTML, and CSS.

Responsibilities include:

- Displaying the user interface
- Handling user input
- Providing client-side form validation
- Managing application navigation
- Displaying maintenance records
- Communicating with the backend API
- Providing responsive layouts

### Application Layer

The application layer is developed using PHP.

Responsibilities include:

- Processing API requests
- Authenticating users
- Managing user sessions
- Validating submitted information
- Enforcing account-level permissions
- Processing maintenance operations
- Calculating recurring maintenance dates
- Communicating with the database

### Data Layer

The data layer uses MySQL in production and MariaDB in the local development environment.

Responsibilities include:

- Storing user accounts
- Storing maintenance categories
- Storing maintenance tasks
- Maintaining completion history
- Storing login rate-limit information
- Enforcing database relationships

## 3. Application Data Flow

The frontend communicates with the backend using HTTP requests and JSON.

A typical request follows this process:

1. The user performs an action through the Vue interface.
2. The frontend validates the submitted information.
3. The frontend sends an API request to the PHP backend.
4. The backend verifies the user's session and permissions.
5. The backend validates the request information.
6. The backend executes a prepared SQL statement.
7. The database returns the requested information or saves the changes.
8. The backend returns a JSON response.
9. The frontend updates the user interface.

## 4. Frontend Organization

The frontend is organized into separate components, views, composables, services, and routing files.

### Views

| File | Responsibility |
| --- | --- |
| LoginView.vue | User registration and login |
| DashboardView.vue | Maintenance overview and task management |
| TaskView.vue | Creating and editing maintenance tasks |
| HistoryView.vue | Viewing and searching maintenance history |
| ArchivedView.vue | Viewing and restoring archived tasks |

### Components

| File | Responsibility |
| --- | --- |
| AppNavigation.vue | Desktop and mobile navigation |
| App.vue | Main application layout and authentication state |

### Composables

| File | Responsibility |
| --- | --- |
| useAuth.js | Authentication and session state management |
| useMaintenanceApi.js | Maintenance task and history state management |

### Services

The api.js service provides a centralized method for communicating with the PHP backend.

Its responsibilities include:

- Sending HTTP requests
- Processing JSON responses
- Retrieving CSRF tokens
- Handling authentication failures
- Handling server and network errors

### Routing

Vue Router manages navigation between application views.

Protected routes require an authenticated user. Unauthenticated users attempting to access protected pages are redirected to the login page.

## 5. Backend Organization

The PHP backend is separated into API endpoints, configuration files, and reusable helper functions.

### API Directory

Contains the endpoints responsible for processing frontend requests.

### Configuration Directory

| File | Responsibility |
| --- | --- |
| app.php | Loads application configuration |
| app.example.php | Provides an example configuration |
| app.local.php | Stores environment-specific configuration |
| database.php | Establishes the database connection |
| session.php | Configures and manages PHP sessions |

The app.local.php file contains private configuration information and is excluded from version control.

### Helper Directory

| File | Responsibility |
| --- | --- |
| auth.php | Authentication and authorization |
| csrf.php | CSRF token generation and validation |
| rate_limit.php | Login rate limiting |
| recurrence.php | Recurring maintenance calculations |
| request.php | HTTP request validation and error responses |
| task_helpers.php | Shared maintenance task operations |
| task_validation.php | Maintenance task input validation |

Reusable helper functions reduce duplicate code and improve maintainability.

## 6. Database Design

The application uses a relational database consisting of five tables.

### users

Stores registered user accounts.

| Column | Purpose |
| --- | --- |
| user_id | Unique user identifier |
| first_name | User's first name |
| last_name | User's last name |
| email | Unique email address |
| password_hash | Hashed account password |
| created_at | Account creation timestamp |

### categories

Stores the available maintenance categories.

| Column | Purpose |
| --- | --- |
| category_id | Unique category identifier |
| category_name | Maintenance category name |

### maintenance_tasks

Stores maintenance tasks belonging to individual users.

| Column | Purpose |
| --- | --- |
| task_id | Unique task identifier |
| user_id | Owner of the maintenance task |
| category_id | Assigned maintenance category |
| task_name | Name of the maintenance task |
| description | Additional task information |
| due_date | Scheduled maintenance date |
| status | Current completion status |
| is_recurring | Indicates whether the task repeats |
| recurrence_interval | Number of recurrence units |
| recurrence_unit | Days, weeks, months, or years |
| is_archived | Indicates whether the task is archived |
| created_at | Task creation timestamp |

### maintenance_history

Stores individual maintenance completion events.

| Column | Purpose |
| --- | --- |
| history_id | Unique history identifier |
| task_id | Associated maintenance task |
| completed_date | Date maintenance was completed |
| cost | Recorded maintenance expense |
| notes | Additional completion information |

### login_limits

Stores information used to enforce login rate limits.

| Column | Purpose |
| --- | --- |
| limit_key | Hashed rate-limit identifier |
| failures | Number of failed login attempts |
| window_start | Beginning of the rate-limit window |

## 7. Database Relationships

The database uses the following relationships:

- One user can have multiple maintenance tasks.
- One category can be assigned to multiple maintenance tasks.
- One maintenance task can have multiple maintenance history records.

Foreign keys maintain relationships between the primary application tables.

The InnoDB storage engine provides transaction support and foreign key enforcement.

The login_limits table operates independently of the maintenance tables.

## 8. API Endpoints

All application API endpoints are located under the /api directory.

### Authentication Endpoints

| Method | Endpoint | Purpose |
| --- | --- | --- |
| POST | /api/auth/register.php | Register a new account |
| POST | /api/auth/login.php | Authenticate a user |
| POST | /api/auth/logout.php | End the current session |
| GET | /api/auth/session.php | Retrieve current session information |
| GET | /api/auth/csrf.php | Retrieve a CSRF token |

### Maintenance Endpoints

| Method | Endpoint | Purpose |
| --- | --- | --- |
| GET | /api/tasks/list.php | Retrieve user maintenance tasks |
| POST | /api/tasks/create.php | Create a maintenance task |
| POST | /api/tasks/update.php | Update an existing task |
| POST | /api/tasks/complete.php | Complete a maintenance task |
| POST | /api/tasks/archive.php | Archive a maintenance task |
| POST | /api/tasks/restore.php | Restore an archived task |

### Additional Endpoints

| Method | Endpoint | Purpose |
| --- | --- | --- |
| GET | /api/categories.php | Retrieve maintenance categories |
| GET | /api/history/list.php | Retrieve maintenance history |

Maintenance and history endpoints require an authenticated user.

### HTTP Status Codes

| Status Code | Description |
| --- | --- |
| 200 | Successful request |
| 201 | Resource created successfully |
| 400 | Invalid request information |
| 401 | Authentication required or invalid credentials |
| 403 | Request forbidden |
| 404 | Resource not found |
| 405 | HTTP method not allowed |
| 409 | Resource or application state conflict |
| 415 | Unsupported request content type |
| 429 | Too many login attempts |
| 500 | Internal server error |

## 9. Authentication and Security

### Password Security

Passwords are hashed using PHP's password_hash function before being stored in the database.

During login, password_verify is used to compare the submitted password against the stored password hash.

Plaintext passwords are not stored in the database.

### Session Management

PHP sessions are used to maintain authentication.

The application regenerates the session identifier after successful login to reduce session fixation risks.

Production session cookies use the following settings:

- HttpOnly
- Secure
- SameSite=Lax

Sessions have a 30-minute inactivity timeout and a 24-hour maximum lifetime.

### Account Isolation

Maintenance records are associated with a specific user identifier.

The backend verifies task ownership before allowing users to access or modify maintenance records.

The authenticated user identifier is obtained from the server-side session rather than trusting a user identifier submitted by the frontend.

### SQL Injection Protection

Database queries use PDO prepared statements and parameter binding.

This separates SQL instructions from user-submitted values.

### CSRF Protection

The application uses session-based CSRF tokens to protect state-changing requests.

The frontend retrieves a token and includes it in the X-CSRF-Token request header.

The backend rejects protected requests containing missing or invalid tokens.

### Login Rate Limiting

The application limits failed login attempts using database-backed rate limiting.

The configured limits are:

- Five failed attempts per account within 15 minutes.
- Thirty failed attempts per IP address within 15 minutes.

The rate limiter stores hashed identifiers instead of directly storing submitted email addresses or IP addresses.

### Input Validation

The backend validates submitted information independently of the frontend.

Validation includes:

- Required fields
- Maximum field lengths
- Email formatting
- Password requirements
- Valid category identifiers
- Valid maintenance dates
- Valid recurrence intervals
- Non-negative maintenance costs
- Valid task ownership

### Production Security

The production environment uses additional security measures:

- HTTPS enforcement
- HTTP security headers
- Disabled directory browsing
- Private configuration files outside the public web directory
- Restricted database user permissions
- Disabled public PHP error display
- Private server error logging

## 10. Maintenance Task Logic

### Task Creation

New maintenance tasks are associated with the authenticated user and assigned a pending status.

Tasks can include a category, description, due date, and optional recurrence settings.

### Task Editing

Users can modify existing maintenance task information.

The backend verifies task ownership and prevents archived tasks from being edited until they are restored.

### Non-Recurring Task Completion

When a non-recurring task is completed:

1. The backend validates the completion information.
2. A maintenance history record is created.
3. The task status is changed to completed.
4. The database transaction is committed.

### Recurring Task Completion

When a recurring task is completed:

1. The backend validates the completion information.
2. A maintenance history record is created.
3. The next maintenance due date is calculated.
4. The task remains pending.
5. The database transaction is committed.

The next due date is calculated using the existing maintenance schedule rather than simply adding the recurrence interval to the completion date.

If maintenance is overdue by multiple recurrence intervals, the schedule advances until the next due date occurs after the completion date.

Monthly and yearly recurrence calculations account for months with different numbers of days.

### Database Transactions

Maintenance completion uses a database transaction to ensure that the history record and task update are processed together.

If an operation fails, the transaction is rolled back to prevent incomplete maintenance records.

Row-level locking is used during task completion to reduce conflicting updates.

### Archiving and Restoring

Archiving changes the task's is_archived value instead of permanently deleting the record.

Archived tasks are excluded from active maintenance lists but remain available on the Archived page.

Restoring a task makes it available again while preserving its existing status and maintenance history.

## 11. Dashboard Calculations

The dashboard provides three primary maintenance statistics.

### Upcoming Maintenance

Pending, non-archived tasks with a due date on or after the current date.

### Overdue Maintenance

Pending, non-archived tasks with a due date before the current date.

### Completed Maintenance

The number of recorded maintenance completion events.

Recurring tasks can contribute multiple completed maintenance events over time.

## 12. Error Handling

The application includes frontend and backend error handling.

Backend errors are returned using JSON responses and appropriate HTTP status codes.

The frontend displays user-friendly error messages when requests fail.

Unexpected database and server errors are logged without intentionally exposing private configuration information to users.

The frontend also handles expired sessions and temporary server connectivity issues.

## 13. Responsive Design

The application uses CSS media queries to support different screen sizes.

The primary layout breakpoints are:

- Mobile: Below 768 pixels
- Tablet: 768 to 1023 pixels
- Desktop: 1024 pixels and above

Responsive design features include:

- Flexible dashboard cards
- Collapsible mobile navigation
- Responsive form layouts
- Horizontally scrollable maintenance tables
- Mobile-friendly action buttons

## 14. Production Architecture

The application is hosted using shared web hosting with Apache, PHP, and MySQL.

The Vue frontend is compiled into static production assets.

Apache serves the frontend and routes application navigation requests to the Vue entry point.

PHP API requests are processed separately from frontend routing.

Private configuration files, backend helpers, and application logs are stored outside the public web directory.

A PowerShell script automates the frontend build and creates separate public and private deployment packages.

## 15. Technical Limitations

The current application has several limitations:

- Maintenance reminders are displayed through the dashboard rather than email notifications.
- Maintenance categories are predefined.
- Image and receipt attachments are not supported.
- Password recovery is not implemented.
- Changes made on another device require a refresh or another data-loading operation.
- Historical task names and categories reflect the current task information.
- Testing is primarily performed manually.
- Monthly recurrence dates can shift after being adjusted for shorter months.

These limitations provide opportunities for future development without preventing the application from meeting its core maintenance management objectives.

## 16. Conclusion

The Home Maintenance Tracker demonstrates the implementation of a complete database-driven web application using Vue.js, PHP, and MySQL.

Separating the frontend, backend, and database improves maintainability and allows each part of the application to perform its own responsibilities.

The project incorporates authentication, database relationships, API communication, recurring maintenance calculations, responsive design, and application security to provide a functional maintenance management system.