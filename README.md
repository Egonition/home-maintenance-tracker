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
- XAMPP with Apache and MySQL
- Git

### 1. Clone the Repository

```bash
git clone YOUR_REPOSITORY_URL
```

### 2. Install Dependencies

Navigate to the frontend project directory and run:

```bash
npm install
```

### 3. Set Up the Database

1. Start Apache and MySQL through XAMPP.
2. Open phpMyAdmin.
3. Create a database named `home_maintenance_tracker`.
4. Import the project's SQL schema if provided.
5. Configure the PHP database connection for your local environment.

### 4. Start the Application

Start the Vue development server:

```bash
npm run dev
```

Make sure Apache and MySQL are running so the application can communicate with the PHP backend.

## Future Improvements

- Automated maintenance reminders
- Uploading images and receipts
- Additional dashboard statistics
- Improved search and filtering options

## Project Information

This application was developed as part of my Web and Software Development capstone project.