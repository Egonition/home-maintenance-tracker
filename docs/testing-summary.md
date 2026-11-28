# Home Maintenance Tracker – Testing Summary and Known Limitations

## 1. Testing Overview

Testing was an ongoing process throughout the development of my application. As new features were implemented, I tested them to make sure they worked as intended before moving on to the next stage of development.

Any issues that were discovered were addressed and tested again. This helped ensure that the application was functioning properly and ready for deployment.

Feedback from another user also helped identify improvements that could make the application easier to use.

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

New features and improvements are tested locally before being deployed to the live website.

## 3. Testing Areas

Testing focused on the following areas:

| Testing Area | Purpose |
| --- | --- |
| Account Management | Verify that registration, login, and logout work correctly. |
| Maintenance Tasks | Verify that tasks can be created, edited, completed, archived, restored, and permanently deleted. |
| Recurring Maintenance | Verify that the next due date is calculated correctly and that invalid completion dates are rejected. |
| Maintenance History | Verify that completed tasks, costs, and notes are saved correctly. |
| History Deletion | Verify that individual maintenance history records can be deleted and that all history can be cleared. |
| Task Cleanup | Verify that completed non-recurring tasks without history are removed when appropriate. |
| Task Preservation | Verify that active, recurring, and archived tasks are preserved when maintenance history is deleted. |
| Completion Date Tracking | Verify that recurring tasks retain their most recent completion date after history deletion. |
| Dashboard | Verify that maintenance statistics, task sorting, due dates, and overdue highlighting work correctly. |
| Form Validation | Verify that missing or incorrect information is handled properly. |
| Security | Verify that users can only access, modify, and delete their own maintenance records. |
| Database | Verify that information is saved correctly and that related records remain consistent. |
| Error Handling | Verify that appropriate messages are displayed when problems occur. |
| Responsive Design | Verify that the application works on different screen sizes. |
| Deployment | Verify that the required application files are included and that the application works in the live hosting environment. |

Individual test conditions, expected results, actual results, and resolutions are documented in the separate testing workbook.

## 4. Issues Encountered

Several issues were discovered and addressed throughout development and deployment.

| Issue | Resolution |
| --- | --- |
| The frontend development server would not start. | Reviewed the development environment and corrected the required dependencies. |
| The backend could not connect to the database. | Corrected the database setup and connection settings. |
| The frontend could not locate the authentication module. | Corrected the authentication module and import references. |
| The production database returned an index length error during installation. | Updated the database schema to use InnoDB. |
| The application could not locate the private backend directory during deployment. | Corrected the directory name to match the application configuration. |
| Maintenance tasks were not displayed in order of their due dates. | Updated the dashboard to sort tasks by earliest due date. |
| The maintenance history Delete button did not work. | Added the missing function that handles the deletion request. |
| The database user did not have permission to delete maintenance records. | Added the required DELETE permissions. |
| Completed non-recurring tasks remained in the database after their history was deleted. | Added automatic cleanup for completed tasks that are not archived and no longer have maintenance history. |
| Deleting maintenance history removed information needed to validate recurring task completions. | Added a separate database column to track the most recent completion date. |
| Restoring a completed archived task without maintenance history could make the task inaccessible. | Added validation to prevent restoration when the completed task no longer has maintenance history. |

These issues helped me better understand the importance of testing individual features, reviewing error messages, and verifying how different parts of the application work together.

### User Feedback

I asked another user to try the application and provide feedback.

One improvement identified through this feedback was the order in which maintenance tasks were displayed on the dashboard. Tasks are now sorted by their earliest due date, making it easier for users to identify which maintenance tasks need attention first.

Overdue highlighting was also added to make overdue maintenance tasks easier to identify.

## 5. Testing Results

The initial version of the application was successfully developed and deployed to the live website.

The main features, including account management, maintenance tasks, recurring schedules, and maintenance history, are working as intended based on the testing completed.

All 13 deployment diagnostic checks passed during the initial deployment.

Additional testing was performed locally after implementing permanent task deletion, maintenance history deletion, and completion date tracking.

Testing confirmed that recurring task completion dates continue to be validated after maintenance history is deleted.

The remaining tests for the updated features and production deployment will be completed before the updated version is considered fully verified.

Detailed testing results are recorded in the separate testing workbook.

## 6. Known Limitations

The current version of the application has the following limitations:

- Maintenance reminders are displayed on the dashboard rather than sent through notifications.
- Users cannot create custom maintenance categories.
- Photographs and receipt attachments are not supported.
- Automated password recovery is not available.
- Changes made on another device may require refreshing the page.
- Editing a task name or category also changes how it appears in previous maintenance history.
- Monthly recurring due dates may shift when a month has fewer days.
- Individual maintenance history records cannot be edited.
- Permanently deleted tasks and maintenance history cannot be recovered through the application.
- The completed maintenance count reflects the number of remaining maintenance history records.
- Recurring tasks retain their most recent completion date even after maintenance history is deleted.
- An internet connection is required to access the live application.

## 7. Testing Limitations

Most testing was performed manually throughout development.

The application does not currently have a complete automated testing system. Large-scale performance testing and an independent security review have also not been performed.

User feedback has been collected, but testing with a larger group of users could help identify additional usability improvements.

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
- Ability to edit maintenance history records
- Improved recurring maintenance date calculations
- Automatic updates between devices
- Automated application testing