# Home Maintenance Tracker – Testing Summary and Known Limitations

## 1. Testing Overview

Testing was an ongoing process throughout the development of my application. As new features were implemented, I tested them to make sure they worked as intended before moving on to the next stage of development.

Any issues that were discovered were addressed and tested again. This helped ensure that the application was functioning properly and ready for deployment.

## 2. Testing Environments

The application was tested locally during development and again after being deployed to the live website.

| Component | Local Environment | Production Environment |
| --- | --- | --- |
| Frontend | Vue.js and Vite | Apache |
| Backend | PHP development server | PHP |
| Database | MariaDB through XAMPP | MySQL |
| Database Management | phpMyAdmin | phpMyAdmin |
| Application URL | http://localhost:5173 | https://maintenance.egonition.com |

The production application is hosted through TotalChoice Hosting.

## 3. Testing Areas

Testing focused on the following areas:

| Testing Area | Purpose |
| --- | --- |
| Account Management | Verify that registration, login, and logout work correctly. |
| Maintenance Tasks | Verify that tasks can be created, edited, completed, archived, and restored. |
| Recurring Maintenance | Verify that the next due date is calculated correctly. |
| Maintenance History | Verify that completed tasks, costs, and notes are saved correctly. |
| Dashboard | Verify that maintenance statistics and due dates are displayed correctly. |
| Form Validation | Verify that missing or incorrect information is handled properly. |
| Security | Verify that users can only access their own maintenance records. |
| Database | Verify that information is saved and remains available. |
| Error Handling | Verify that appropriate messages are displayed when problems occur. |
| Responsive Design | Verify that the application works on different screen sizes. |
| Deployment | Verify that the application works in the live hosting environment. |

Individual test conditions, expected results, actual results, and resolutions are documented in the separate testing workbook.

## 4. Issues Encountered

Several issues were discovered and resolved throughout development and deployment.

| Issue | Resolution |
| --- | --- |
| The frontend development server would not start. | Reviewed the development environment and corrected the required dependencies. |
| The backend could not connect to the database. | Corrected the database setup and connection settings. |
| The frontend could not locate the authentication module. | Corrected the authentication module and import references. |
| The production database returned an index length error during installation. | Updated the database schema to use InnoDB. |
| The application could not locate the private backend directory during deployment. | Corrected the directory name to match the application configuration. |

These issues helped me better understand the importance of testing individual features, reviewing error messages, and verifying application settings.

## 5. Testing Results

The application was successfully developed and deployed to the live website.

The main features, including account management, maintenance tasks, recurring schedules, and maintenance history, are working as intended based on the testing completed.

All 13 deployment diagnostic checks passed, and all tests recorded in the submitted testing workbook are currently passing.

## 6. Known Limitations

The current version of the application has the following limitations:

- Maintenance reminders are displayed on the dashboard rather than sent through notifications.
- Users cannot create custom maintenance categories.
- Photographs and receipt attachments are not supported.
- Automated password recovery is not available.
- Changes made on another device may require refreshing the page.
- Editing a task name or category also changes how it appears in previous maintenance history.
- Monthly recurring due dates may shift when a month has fewer days.
- An internet connection is required to use the application.

## 7. Testing Limitations

Most testing was performed manually throughout development.

The application does not currently have a complete automated testing system. Large-scale performance testing and an independent security review have also not been performed.

These are areas that could be improved if the application continues to grow.

## 8. Future Improvements

Potential improvements include:

- Automated maintenance reminders
- Custom maintenance categories
- Photograph and receipt attachments
- Password recovery
- Maintenance expense reports
- Additional search and filtering options
- Exporting maintenance records
- Improved maintenance history tracking
- Improved recurring maintenance date calculations
- Automatic updates between devices
- Automated application testing