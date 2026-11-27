
# Home Maintenance Tracker

A full-stack web application designed to help homeowners organize, schedule, and track their home maintenance tasks.

## Project Overview

The Home Maintenance Tracker was developed as part of my Web and Software Development Capstone project at Lakeshore College.

The purpose of this application is to provide homeowners with a centralized location to manage maintenance tasks, track upcoming and overdue maintenance, schedule recurring tasks, and maintain a history of completed work and associated expenses.

The application is designed to be accessible from desktop computers, tablets, and mobile devices.

## Live Application

https://maintenance.egonition.com

Users can create an account to access the application and manage their own maintenance records.

## Features

### User Account Management

- User registration and login
- Secure password hashing
- Session-based authentication
- Protected application routes
- Account-specific maintenance records

### Maintenance Task Management

- Create and edit maintenance tasks
- Organize tasks by category
- Assign maintenance due dates
- View upcoming and overdue tasks
- Complete maintenance tasks
- Archive and restore tasks

### Recurring Maintenance

- Daily, weekly, monthly, and yearly recurrence options
- Custom recurrence intervals
- Automatic calculation of the next maintenance due date
- Preservation of recurring maintenance history

### Maintenance History

- View completed maintenance records
- Track maintenance expenses
- Record completion dates and notes
- Search maintenance history by task name
- Preserve history when tasks are archived

### Responsive Design

- Desktop, tablet, and mobile layouts
- Responsive navigation
- Mobile-friendly forms
- Scrollable maintenance tables

## Technologies Used

| Technology | Purpose |
| --- | --- |
| Vue.js 3 | Frontend framework |
| Vue Router | Application navigation |
| JavaScript | Frontend application logic |
| HTML5 | Application structure |
| CSS3 | Styling and responsive design |
| Vite | Frontend development and build tool |
| PHP | Backend application logic and REST-style API |
| MySQL / MariaDB | Relational database |
| PDO | Database connectivity and prepared statements |
| XAMPP | Local development environment |
| Apache | Production web server |
| Git | Version control |
| GitHub | Source code management |
| cPanel | Production hosting management |

## Application Architecture

The application uses a client-server architecture consisting of three primary layers:

1. Frontend: A Vue.js single-page application that provides the user interface.
2. Backend: A PHP API that handles authentication, validation, maintenance operations, and application logic.
3. Database: A relational database that stores user accounts, maintenance tasks, categories, and maintenance history.

The frontend communicates with the backend through HTTP requests using JSON. The backend processes requests, verifies user permissions, and communicates with the database using PDO.

## Database Structure

The application uses five primary database tables:

| Table | Description |
| --- | --- |
| users | Stores user account information |
| categories | Stores available maintenance categories |
| maintenance_tasks | Stores user maintenance tasks and recurrence settings |
| maintenance_history | Stores completed maintenance events, costs, and notes |
| login_limits | Stores information used to enforce login rate limits |

## Security

The application implements several security measures to protect user accounts and maintenance records:

- Secure password hashing
- Prepared SQL statements
- Server-side input validation
- Session-based authentication
- Secure and HttpOnly session cookies in production
- Cross-Site Request Forgery (CSRF) protection
- Login rate limiting
- Account-level data isolation
- HTTPS enforcement in production
- Private database configuration outside the public web directory
- HTTP security headers

## Project Structure

    home-maintenance-tracker/
    ├── backend/
    │   ├── api/
    │   ├── config/
    │   └── helpers/
    ├── database/
    │   ├── migrations/
    │   └── schema.sql
    ├── docs/
    │   └── screenshots/
    ├── frontend/
    │   ├── public/
    │   └── src/
    │       ├── assets/
    │       ├── components/
    │       ├── composables/
    │       ├── router/
    │       ├── services/
    │       └── views/
    ├── scripts/
    ├── .gitignore
    └── README.md

## Local Development

### Prerequisites

- Node.js and npm
- PHP 8.3 or newer
- MySQL or MariaDB
- Git

XAMPP can be used to provide PHP and MariaDB for local development.

### Getting Started

1. Clone the repository.
2. Import `database/schema.sql` into your local database.
3. Copy `backend/config/app.example.php` to `backend/config/app.local.php`.
4. Configure the local database connection.
5. Install the frontend dependencies using `npm install` from the frontend directory.
6. Start the PHP development server.
7. Start the Vue development server.

Start the PHP backend from the `backend` directory:

    php -S 127.0.0.1:8000

Start the Vue frontend from the `frontend` directory:

    npm run dev

Access the local application at:

http://localhost:5173

## Production Deployment

The application is deployed using shared web hosting with Apache, PHP, and MySQL.

The Vue frontend is compiled into static production assets, while the PHP API handles server-side requests.

Private configuration files and backend helpers are stored outside the public web directory.

A PowerShell deployment script is included to automate the production build and packaging process.

## Screenshots

### Dashboard

![Dashboard](docs/screenshots/03-dashboard.png)

### Add Maintenance Task

![Add Maintenance Task](docs/screenshots/04-add-task.png)

### Maintenance History

![Maintenance History](docs/screenshots/07-history.png)

### Mobile Dashboard

![Mobile Dashboard](docs/screenshots/09-mobile-dashboard.png)

## Testing

The project includes manual testing procedures covering:

- User registration and authentication
- Maintenance task creation and editing
- Recurring maintenance calculations
- Maintenance completion and history
- Archiving and restoring tasks
- Database persistence
- Account isolation
- Server-side validation
- CSRF protection
- Login rate limiting
- Responsive design
- Browser compatibility
- Production deployment

## Documentation

Additional project documentation is available in the docs directory.

| Document | Description |
| --- | --- |
| [Technical Documentation](docs/technical-documentation.md) | Application architecture, database design, API endpoints, and security implementation |
| [Installation and Deployment Guide](docs/installation-deployment.md) | Local development setup, production deployment, maintenance, and troubleshooting |
| [User Guide](docs/user-guide.md) | Step-by-step instructions for using the application's features |

## Future Improvements

Potential future improvements include:

- Email notifications for upcoming maintenance
- Image and receipt attachments
- Maintenance expense reports
- Additional search and filtering options
- Custom maintenance categories
- Password recovery
- Automated testing
- Historical snapshots of task names and categories

## Author

Brandon Rehme

Web and Software Development

Lakeshore College

Capstone: Design, Development and Portfolio

Fall 2026
