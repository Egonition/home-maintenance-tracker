
# Home Maintenance Tracker - User Guide

## 1. Introduction

The Home Maintenance Tracker is a web application designed to help homeowners organize and manage their home maintenance responsibilities.

The application allows users to schedule maintenance tasks, track upcoming and overdue maintenance, create recurring schedules, and maintain records of completed work and associated expenses.

The application can be accessed from a desktop computer, tablet, or mobile device.

## 2. Getting Started

### Accessing the Application

Open a web browser and visit:

https://maintenance.egonition.com

An internet connection is required to access the application.

No additional software needs to be installed.

### Creating an Account

1. Open the application.
2. Select the registration option.
3. Enter your first name.
4. Enter your last name.
5. Enter your email address.
6. Create a password containing at least eight characters.
7. Submit the registration form.
8. Log into your account.

Each account maintains its own maintenance tasks and history.

![Registration Page](screenshots/02-registration.png)

### Logging In

1. Open the application.
2. Enter your registered email address.
3. Enter your password.
4. Select the login button.

After successfully logging in, you will be directed to the dashboard.

![Login Page](screenshots/01-login.png)

## 3. Understanding the Dashboard

The dashboard provides an overview of your home maintenance responsibilities.

![Dashboard](screenshots/03-dashboard.png)

### Upcoming Maintenance

Displays the number of active maintenance tasks that are due today or in the future.

### Overdue Maintenance

Displays the number of active maintenance tasks that have passed their scheduled due date.

### Completed Maintenance

Displays the total number of recorded maintenance completion events.

A recurring maintenance task can contribute multiple completion events over time.

### Maintenance Task List

The dashboard displays your maintenance tasks and their associated information, including:

- Task name
- Maintenance category
- Due date
- Maintenance status
- Available task actions

Tasks are organized by their scheduled due dates to help you prioritize upcoming maintenance.

## 4. Creating a Maintenance Task

To create a new maintenance task:

1. Navigate to the Add Task page.
2. Enter a name for the maintenance task.
3. Select a maintenance category.
4. Enter an optional description.
5. Select a due date.
6. Enable recurring maintenance if the task needs to repeat.
7. Configure the recurrence settings if applicable.
8. Save the maintenance task.

The new task will appear on your dashboard.

![Add Maintenance Task](screenshots/04-add-task.png)

### Maintenance Categories

The application provides eight predefined maintenance categories.

| Category | Example Tasks |
| --- | --- |
| HVAC | Replace furnace filters or inspect air conditioning |
| Plumbing | Inspect pipes or flush a water heater |
| Electrical | Inspect outlets or replace light fixtures |
| Appliances | Clean a dryer vent or inspect a refrigerator |
| Exterior | Clean gutters or inspect siding |
| Interior | Repair walls or inspect flooring |
| Safety | Test smoke detectors or inspect fire extinguishers |
| Other | Maintenance that does not fit another category |

Choose the category that best describes your maintenance task.

## 5. Scheduling Recurring Maintenance

Recurring maintenance is useful for tasks that need to be completed regularly.

When creating or editing a maintenance task, enable the recurring maintenance option and select a recurrence interval and unit.

The application supports the following recurrence units:

- Days
- Weeks
- Months
- Years

### Example Recurring Maintenance Schedules

| Maintenance Task | Suggested Schedule |
| --- | --- |
| Replace Furnace Filter | Every 3 months |
| Test Smoke Detectors | Every month |
| Clean Gutters | Every 6 months |
| Inspect Water Heater | Every year |
| Clean Dryer Vent | Every 6 months |
| Inspect Window Weatherstripping | Every year |

These schedules are examples. Actual maintenance intervals may vary depending on equipment, manufacturer recommendations, and household conditions.

### How Recurring Maintenance Works

When a recurring maintenance task is completed, the application records the completion and automatically calculates the next scheduled due date.

For example:

- Task: Replace Furnace Filter
- Original due date: December 1, 2026
- Recurrence: Every 3 months
- Completion date: December 1, 2026
- Next due date: March 1, 2027

The task remains active so that it can be completed again during the next maintenance cycle.

The next due date is based on the existing maintenance schedule rather than simply adding the recurrence interval to the completion date.

If multiple scheduled maintenance dates have passed, the application advances the schedule until the next due date occurs after the recorded completion date.

## 6. Editing a Maintenance Task

To update an existing maintenance task:

1. Locate the task on the dashboard.
2. Select the Edit button.
3. Modify the desired information.
4. Save the changes.

You can update the task name, category, description, due date, and recurrence settings.

![Edit Maintenance Task](screenshots/05-edit-task.png)

Editing a maintenance task does not create a duplicate record.

Archived tasks must be restored before they can be edited.

## 7. Completing a Maintenance Task

When maintenance has been performed:

1. Locate the maintenance task on the dashboard.
2. Select the Complete button.
3. Enter the date the maintenance was completed.
4. Enter the maintenance cost, if applicable.
5. Enter any additional notes.
6. Confirm the completion.

![Complete Maintenance Task](screenshots/06-complete-task.png)

### Completion Date

Enter the actual date the maintenance was performed.

Completion dates cannot be set in the future.

### Maintenance Cost

Enter the amount spent completing the maintenance.

If no money was spent, enter zero.

### Completion Notes

Notes can be used to record additional information, such as:

- Materials purchased
- Replacement parts used
- Problems discovered
- Work performed
- Additional maintenance recommendations

### Non-Recurring Tasks

When a non-recurring task is completed, its status changes to completed.

A record of the maintenance is added to the History page.

### Recurring Tasks

When a recurring task is completed, a maintenance history record is created and the next due date is automatically calculated.

The task remains active for future maintenance.

## 8. Viewing Maintenance History

The History page provides a record of previously completed maintenance.

To access maintenance history, select History from the navigation menu.

![Maintenance History](screenshots/07-history.png)

Each maintenance history record contains:

- Task name
- Maintenance category
- Completion date
- Maintenance cost
- Completion notes

Maintenance history can help homeowners track previous repairs, routine maintenance, and associated expenses.

### Searching Maintenance History

Use the search field to locate maintenance records by task name.

For example, searching for "Furnace" will display maintenance records containing that term.

Clear the search field to display all available maintenance records again.

### Recurring Maintenance History

Each completion of a recurring maintenance task creates a separate history record.

This allows homeowners to review previous maintenance dates and expenses without losing earlier records.

## 9. Archiving Maintenance Tasks

Archiving allows users to remove maintenance tasks from their regular dashboard without permanently deleting them.

To archive a task:

1. Locate the maintenance task.
2. Select the Archive button.
3. Confirm the action if prompted.

The task will be moved to the Archived page.

Archiving a task does not remove its existing maintenance history.

This feature is useful for tasks that are no longer needed but may still contain useful maintenance information.

## 10. Restoring Archived Tasks

Archived maintenance tasks can be restored at any time.

1. Select Archived from the navigation menu.
2. Locate the maintenance task you want to restore.
3. Select the Restore button.

The task will become available again while preserving its previous information and completion status.

![Archived Maintenance Tasks](screenshots/08-archived.png)

Restoring a completed task does not automatically change it back to pending.

## 11. Using the Application on Mobile Devices

The Home Maintenance Tracker supports desktop computers, tablets, and mobile devices.

Open the application using your mobile web browser.

![Mobile Dashboard](screenshots/09-mobile-dashboard.png)

On smaller screens, the application uses a collapsible navigation menu.

Select the menu button to access the available application pages.

![Mobile Navigation](screenshots/10-mobile-navigation.png)

Some maintenance tables can be scrolled horizontally to display additional information.

Users can create, edit, complete, archive, and restore maintenance tasks directly from their mobile devices.

## 12. Accessing Maintenance Records from Multiple Devices

Maintenance records are stored in the application's database rather than on an individual device.

Users can access their maintenance information from another computer, tablet, or mobile device by logging into the same account.

Changes made on another device may require refreshing the current page before they become visible.

## 13. Logging Out

To log out of the application:

1. Open the navigation menu if necessary.
2. Select Logout.

You will be returned to the login page.

Logging out does not remove your maintenance tasks or history.

It is recommended to log out when using a shared or public computer.

For security purposes, the application may also require you to log in again after an extended period of inactivity.

## 14. Troubleshooting

### Unable to Log In

Verify that your email address and password are correct.

If multiple unsuccessful login attempts have occurred, you may need to wait before attempting to log in again.

### Unable to Create an Account

Verify that all required fields have been completed, the email address is valid, and the password meets the minimum length requirement.

An email address that is already registered cannot be used to create another account.

### Unable to Save a Maintenance Task

Verify that the task name, category, and due date have been entered.

If recurring maintenance is enabled, verify that a valid recurrence interval and unit have been selected.

### Unable to Complete a Maintenance Task

Verify that the completion date is valid and does not occur in the future.

Maintenance costs must be zero or greater.

Archived or previously completed non-recurring tasks cannot be completed again.

### Maintenance Task Is Missing

Check the Archived page to determine whether the task has been archived.

Also verify that you are logged into the correct account.

### Maintenance History Is Missing

Clear the history search field and verify that you are logged into the correct account.

### Session Has Expired

If the application displays a session expiration message, log into your account again.

Your previously saved maintenance records will remain available.

### Application Is Temporarily Unavailable

Verify your internet connection and try refreshing the page.

If the problem continues, the application server may be temporarily unavailable.

## 15. Frequently Asked Questions

### Can I access my maintenance tasks from another device?

Yes. Log into the same account using another supported web browser.

### Can other users see my maintenance tasks?

Maintenance records are associated with individual user accounts and are not shared with other users.

### What happens when I complete a recurring task?

The application records the completion and automatically schedules the next maintenance due date.

### Does archiving a task delete its maintenance history?

No. Archived tasks retain their maintenance history.

### Can I restore an archived task?

Yes. Archived tasks can be restored from the Archived page.

### Can I create my own maintenance categories?

The current version uses predefined maintenance categories.

### Does the application send maintenance reminders?

The dashboard displays upcoming and overdue maintenance. Email and push notifications are not currently supported.

### Can I upload receipts or photographs?

Image and receipt attachments are not currently supported.

### Can I reset a forgotten password?

Automated password recovery is not currently available.

### Can I use the application without an internet connection?

The current version requires an internet connection to communicate with the application server.

## 16. Conclusion

The Home Maintenance Tracker provides homeowners with a centralized location to organize maintenance responsibilities and maintain records of completed work.

By regularly updating maintenance tasks and recording completion information, users can develop consistent maintenance routines, track expenses, and maintain a useful history of work performed on their home.
