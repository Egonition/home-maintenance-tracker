# Home Maintenance Tracker

The Home Maintenance Tracker is a web application that helps homeowners organize and keep track of their home maintenance tasks.

## Project Overview

I developed this application as part of my Web and Software Development Capstone project at Lakeshore College.

The goal of this project is to make it easier for homeowners to keep track of upcoming maintenance, completed work, and maintenance expenses in one place.

The application can be accessed from a computer, tablet, or mobile device.

## Live Application

https://maintenance.egonition.com

Create an account to start managing your home maintenance tasks.

## Features

- Create an account and manage your own maintenance records.
- Create, edit, and complete maintenance tasks.
- Organize tasks by category and due date.
- View upcoming, overdue, and completed maintenance.
- Schedule tasks to repeat daily, weekly, monthly, or yearly.
- Automatically calculate the next due date for recurring tasks.
- Keep track of maintenance costs and notes.
- View and search completed maintenance records.
- Archive and restore maintenance tasks.
- Access maintenance records from multiple devices.

## Technologies Used

| Technology | Purpose |
| --- | --- |
| Vue.js and JavaScript | Application interface and functionality |
| HTML and CSS | Page structure and appearance |
| Vite | Development and building the application |
| PHP | Processing requests and managing application data |
| MySQL / MariaDB | Storing application data |
| XAMPP | Local development |
| Apache and cPanel | Website hosting and management |
| Git and GitHub | Tracking code changes and storing project files |

## How the Application Works

The application consists of three main parts:

- **Frontend:** The pages and features that users interact with.
- **Backend:** Handles account management, processes requests, and manages maintenance tasks.
- **Database:** Stores user accounts, maintenance tasks, categories, and maintenance history.

Each user's maintenance records are kept separate from other accounts.

## Security

The application includes several measures to protect user accounts and information:

- Passwords are not stored as plain text.
- Users must log in to access their maintenance records.
- Submitted information is checked before being saved.
- Repeated unsuccessful login attempts are temporarily limited.
- The live application uses HTTPS.
- Private database information is stored separately from publicly accessible website files.

## Project Structure

| Directory | Purpose |
| --- | --- |
| `frontend/` | Application pages, design, and user interface |
| `backend/` | Application logic and database communication |
| `database/` | Database setup files |
| `docs/` | Project documentation and screenshots |
| `scripts/` | Application build and deployment scripts |

## Installation and Deployment

The application can be run locally using Node.js, PHP, and MySQL or MariaDB.

The live application is hosted through TotalChoice Hosting. A PowerShell script is included to help prepare the application files for deployment.

For setup and deployment instructions, see the [Installation and Deployment Guide](docs/installation-deployment.md).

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

Testing was performed throughout the development of the application. Features were tested as they were implemented, and any issues discovered were addressed before moving forward.

Additional information is available in the [Testing Summary](docs/testing-summary.md).

## Documentation

| Document | Description |
| --- | --- |
| [Installation and Deployment Guide](docs/installation-deployment.md) | How to set up and deploy the application |
| [User Guide](docs/user-guide.md) | How to use the application |
| [Technical Documentation](docs/technical-documentation.md) | How the application works, including database and API information |
| [Testing Summary](docs/testing-summary.md) | Testing, known issues, and limitations |

## Future Improvements

- Automated maintenance reminders
- Image and receipt attachments
- Maintenance expense reports
- Additional search and filtering options
- Custom maintenance categories
- Password recovery
- Automated testing
- Improved maintenance history tracking

## Author

Brandon Rehme

Web and Software Development

Lakeshore College

Capstone: Design, Development and Portfolio

Fall 2026