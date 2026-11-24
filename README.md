# Home Maintenance Tracker

## Project Overview

The Home Maintenance Tracker is a web application developed for my Web and Software Development capstone project. The purpose of the application is to help homeowners organize and manage maintenance tasks around their homes.

Users can create maintenance tasks, assign categories and due dates, track expenses, and keep a history of completed maintenance. The application provides a centralized location for managing home maintenance instead of relying on notes, calendars, or spreadsheets.

## Features

- User registration and login
- Secure password hashing and session-based authentication
- Dashboard for viewing maintenance tasks
- Add, edit, and complete maintenance tasks
- Organize tasks by category
- Archive and restore tasks
- View completed maintenance history
- Track maintenance costs and due dates

## Technologies Used

**Frontend**
- Vue.js
- JavaScript
- HTML and CSS
- Vue Router

**Backend**
- PHP
- MySQL
- XAMPP (Apache and MySQL)

**Development Tools**
- Visual Studio Code
- Node.js and npm
- Git and GitHub


## Installation and Setup

### Prerequisites

- Node.js and npm
- XAMPP (MySQL and PHP)
- Git

### 1. Clone the Repository

```bash
git clone YOUR_REPOSITORY_URL
cd home-maintenance-tracker
```

### 2. Set Up the Database

1. Open XAMPP and start MySQL.
2. Open phpMyAdmin at http://localhost/phpmyadmin.
3. Select the Import tab and import `database/schema.sql`.
4. The SQL file automatically creates the `home_maintenance_tracker` database and its required tables.
5. The application uses the following default local database settings:
   - Host: `127.0.0.1`
   - Database: `home_maintenance_tracker`
   - Username: `root`
   - Password: (empty)
6. If your MySQL credentials are different, update the database configuration in `backend/config`.

### 3. Start the PHP Backend

Open a terminal in the project root and run:

```powershell
cd backend
& "C:\xampp\php\php.exe" -S 127.0.0.1:8000
```

The PHP backend will run at http://127.0.0.1:8000.

### 4. Start the Vue Frontend

Open a second terminal in the project root and run:

```powershell
cd frontend
npm install
npm run dev
```

The Vue frontend will run at http://localhost:5173.

### 5. Access the Application

Open http://localhost:5173 in your browser.

Make sure MySQL, the PHP backend, and the Vue development server are running.

The frontend communicates with the PHP backend through the Vite proxy configuration.

## Future Improvements

- Automated maintenance reminders
- Uploading images and receipts
- Additional dashboard statistics
- Improved search and filtering options

## Project Information

This application was developed as part of my Web and Software Development capstone project.