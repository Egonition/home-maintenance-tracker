
# Home Maintenance Tracker - Testing Summary and Known Limitations

## 1. Introduction

Testing is an important part of the Home Maintenance Tracker development process. The purpose of testing is to verify that the application meets its functional requirements, handles invalid input appropriately, protects user information, and provides a consistent experience across different devices.

Testing was incorporated throughout the development process rather than being limited to the final stages of the project.

## 2. Testing Objectives

The primary testing objectives include:

- Verify that application features meet the project requirements.
- Verify communication between the frontend, backend, and database.
- Ensure maintenance records are stored and retrieved correctly.
- Verify recurring maintenance calculations.
- Evaluate authentication and account isolation.
- Verify that invalid input is handled appropriately.
- Evaluate responsive layouts across different screen sizes.
- Verify functionality in the production hosting environment.
- Identify existing limitations and opportunities for improvement.

## 3. Testing Environments

### Local Development Environment

| Component | Environment |
| --- | --- |
| Operating System | Windows |
| Code Editor | Visual Studio Code |
| Frontend | Vue.js and Vite |
| Backend | PHP development server |
| Database | MariaDB through XAMPP |
| Database Management | phpMyAdmin |
| Version Control | Git and GitHub |

### Production Environment

| Component | Environment |
| --- | --- |
| Hosting Provider | TotalChoice Hosting |
| Web Server | Apache |
| Backend | PHP |
| Database | MySQL |
| Hosting Management | cPanel |
| Application URL | https://maintenance.egonition.com |
| Connection | HTTPS |

Testing in both environments helps identify differences between local development and production hosting.

## 4. Testing Methodology

The project primarily uses manual testing.

Testing methods include:

- Functional testing
- Integration testing
- Input validation testing
- Database verification
- Security testing
- Responsive design testing
- Regression testing
- Production deployment testing

Individual features were tested during development before additional functionality was introduced.

Git commits were used throughout the development process to maintain version history and provide recovery points.

The following test cases document the intended application behavior. Expected results should be compared against observed results when performing final verification.

## 5. Authentication Testing

Authentication testing evaluates account registration, login, logout, and session management.

| Test ID | Test Scenario | Expected Result |
| --- | --- | --- |
| AUTH-01 | Register with valid information | Account is created successfully |
| AUTH-02 | Register with an existing email | Duplicate registration is rejected |
| AUTH-03 | Register with missing required fields | Validation error is displayed |
| AUTH-04 | Register with an invalid email | Registration is rejected |
| AUTH-05 | Register with a short password | Password validation error is displayed |
| AUTH-06 | Log in with valid credentials | User is directed to the dashboard |
| AUTH-07 | Log in with an incorrect password | Authentication is rejected |
| AUTH-08 | Refresh while authenticated | User remains authenticated |
| AUTH-09 | Log out | Session ends and login page is displayed |
| AUTH-10 | Access a protected page while logged out | User is redirected to login |
| AUTH-11 | Access the application after session expiration | User is prompted to log in again |

## 6. Maintenance Task Testing

Maintenance task testing evaluates the primary functionality of the application.

| Test ID | Test Scenario | Expected Result |
| --- | --- | --- |
| TASK-01 | Create a valid maintenance task | Task appears on the dashboard |
| TASK-02 | Create a task without a name | Validation error is displayed |
| TASK-03 | Create a task without a category | Validation error is displayed |
| TASK-04 | Create a task without a due date | Validation error is displayed |
| TASK-05 | Edit an existing task | Updated information is saved |
| TASK-06 | Complete a non-recurring task | Task status changes to completed |
| TASK-07 | Complete a recurring task | History is recorded and next due date is calculated |
| TASK-08 | Archive an active task | Task is moved to the Archived page |
| TASK-09 | Restore an archived task | Task becomes available again |
| TASK-10 | Edit an archived task | Operation is rejected until task is restored |
| TASK-11 | Complete an archived task | Operation is rejected |
| TASK-12 | Complete an already completed non-recurring task | Duplicate completion is rejected |
| TASK-13 | Refresh after saving a task | Saved task information remains available |
| TASK-14 | Log out and log back in | Previously saved maintenance records remain available |

## 7. Recurring Maintenance Testing

Recurring maintenance testing verifies that future due dates are calculated correctly.

| Test ID | Original Due Date | Completion Date | Recurrence | Expected Next Due Date |
| --- | --- | --- | --- | --- |
| REC-01 | 2026-11-26 | 2026-11-26 | Every day | 2026-11-27 |
| REC-02 | 2026-11-22 | 2026-11-22 | Every week | 2026-11-29 |
| REC-03 | 2026-11-01 | 2026-11-01 | Every month | 2026-12-01 |
| REC-04 | 2026-11-01 | 2026-11-01 | Every 3 months | 2027-02-01 |
| REC-05 | 2026-11-26 | 2026-11-26 | Every year | 2027-11-26 |
| REC-06 | 2026-10-31 | 2026-10-31 | Every month | 2026-11-30 |
| REC-07 | 2026-09-01 | 2026-11-15 | Every month | 2026-12-01 |
| REC-08 | 2026-12-01 | 2026-11-26 | Every 3 months | 2027-03-01 |

The recurrence system calculates future maintenance dates using the existing maintenance schedule.

When multiple scheduled maintenance dates have passed, the recurrence system advances the schedule until the next due date occurs after the completion date.

Additional validation prevents invalid recurrence intervals and unsupported recurrence units.

## 8. Maintenance History Testing

| Test ID | Test Scenario | Expected Result |
| --- | --- | --- |
| HIST-01 | Complete a maintenance task | Completion appears in History |
| HIST-02 | Record a maintenance cost | Cost is saved and displayed correctly |
| HIST-03 | Record completion notes | Notes are saved and displayed correctly |
| HIST-04 | Search for a task name | Matching maintenance records are displayed |
| HIST-05 | Search using different capitalization | Matching records are still displayed |
| HIST-06 | Search for a nonexistent task | No matching records are displayed |
| HIST-07 | Clear the search field | All maintenance records are displayed |
| HIST-08 | Complete a recurring task multiple times | Separate history records are maintained |
| HIST-09 | Archive a completed task | Existing maintenance history is preserved |
| HIST-10 | Restore an archived task | Existing maintenance history is preserved |

## 9. Dashboard Testing

| Test ID | Test Scenario | Expected Result |
| --- | --- | --- |
| DASH-01 | Create a task with a future due date | Upcoming maintenance count increases |
| DASH-02 | Create a task due today | Task is included in upcoming maintenance |
| DASH-03 | Create a task with a past due date | Overdue maintenance count increases |
| DASH-04 | Complete a maintenance task | Completed maintenance count increases |
| DASH-05 | Complete an overdue recurring task | Due date advances and dashboard counts update |
| DASH-06 | Archive a pending task | Task is excluded from active maintenance counts |
| DASH-07 | Restore a pending task | Task is included in the appropriate maintenance count |
| DASH-08 | Create tasks with different due dates | Tasks are organized by due date |

## 10. Input Validation Testing

Input validation is performed on both the frontend and backend.

Backend validation is particularly important because requests can be submitted without using the application interface.

| Test ID | Test Scenario | Expected Result |
| --- | --- | --- |
| VAL-01 | Submit an empty task name | Request is rejected |
| VAL-02 | Submit an invalid category identifier | Request is rejected |
| VAL-03 | Submit an invalid calendar date | Request is rejected |
| VAL-04 | Submit a recurrence interval of zero | Request is rejected |
| VAL-05 | Submit a negative recurrence interval | Request is rejected |
| VAL-06 | Submit an unsupported recurrence unit | Request is rejected |
| VAL-07 | Submit a negative maintenance cost | Request is rejected |
| VAL-08 | Submit a future completion date | Request is rejected |
| VAL-09 | Submit malformed JSON | Request is rejected |
| VAL-10 | Submit an unsupported request content type | Request is rejected |
| VAL-11 | Submit an invalid task identifier | Request is rejected |

## 11. Security Testing

Security testing focuses on the application's implemented security controls.

### Authentication and Account Isolation

| Test ID | Test Scenario | Expected Result |
| --- | --- | --- |
| SEC-01 | Request maintenance data without authentication | Request is rejected |
| SEC-02 | Attempt to access another user's task | Request is rejected |
| SEC-03 | Attempt to edit another user's task | Request is rejected |
| SEC-04 | Attempt to complete another user's task | Request is rejected |
| SEC-05 | Attempt to archive another user's task | Request is rejected |
| SEC-06 | Attempt to restore another user's task | Request is rejected |
| SEC-07 | Log in using a second account | Only records belonging to that account are displayed |

### Password and Session Security

| Test ID | Test Scenario | Expected Result |
| --- | --- | --- |
| SEC-08 | Inspect a stored account password | Password is stored as a hash |
| SEC-09 | Compare session identifiers before and after login | Session identifier is regenerated |
| SEC-10 | Remove the session cookie | Protected requests require authentication |
| SEC-11 | Exceed the inactivity timeout | Session expires |
| SEC-12 | Exceed the maximum session lifetime | Session expires |
| SEC-13 | Inspect production session cookies | Secure, HttpOnly, and SameSite attributes are present |

### Request Security

| Test ID | Test Scenario | Expected Result |
| --- | --- | --- |
| SEC-14 | Submit a protected request without a CSRF token | Request is rejected |
| SEC-15 | Submit an invalid CSRF token | Request is rejected |
| SEC-16 | Submit a valid CSRF token | Authorized request is processed |
| SEC-17 | Submit a request using an unsupported HTTP method | Request is rejected |
| SEC-18 | Submit a cross-site state-changing request | Request is rejected |
| SEC-19 | Exceed the configured account login attempt limit | Additional login attempts are temporarily restricted |
| SEC-20 | Exceed the configured IP login attempt limit | Additional login attempts are temporarily restricted |

### Production Security

| Test ID | Test Scenario | Expected Result |
| --- | --- | --- |
| SEC-21 | Access the application using HTTP | Browser is redirected to HTTPS |
| SEC-22 | Submit an API request over HTTP | Request is rejected |
| SEC-23 | Attempt to access private configuration files | Files are not publicly accessible |
| SEC-24 | Attempt to browse application directories | Directory listing is disabled |
| SEC-25 | Inspect production response headers | Configured security headers are present |
| SEC-26 | Trigger an unexpected backend error | Private error details are not exposed publicly |

These tests evaluate specific implemented security controls. They do not represent a comprehensive penetration test or independent security audit.

## 12. Database and Integration Testing

Database testing verifies that information is stored correctly and that relationships between records are maintained.

| Test ID | Test Scenario | Expected Result |
| --- | --- | --- |
| DB-01 | Register a user | User record is created in the database |
| DB-02 | Retrieve maintenance categories | Eight predefined categories are available |
| DB-03 | Create a maintenance task | Task is associated with the authenticated user |
| DB-04 | Assign a maintenance category | Task references a valid category |
| DB-05 | Complete a maintenance task | History record references the correct task |
| DB-06 | Complete a recurring task | History and next due date are saved together |
| DB-07 | Encounter an error during task completion | Incomplete database changes are rolled back |
| DB-08 | Archive a maintenance task | Existing database records are preserved |
| DB-09 | Restore a maintenance task | Archive status is updated |
| DB-10 | Access the same account from another device | Previously saved records are available |
| DB-11 | Inspect database storage engines | Application tables use InnoDB |

Database records can be inspected through phpMyAdmin to verify that application operations produce the expected database changes.

## 13. Error Handling Testing

| Test ID | Test Scenario | Expected Result |
| --- | --- | --- |
| ERR-01 | Stop the local PHP backend | User-friendly server error is displayed |
| ERR-02 | Restart the backend and retry | Application reconnects successfully |
| ERR-03 | Refresh while the backend is unavailable | Application displays a connection error |
| ERR-04 | Expire the current session | User is redirected to login |
| ERR-05 | Submit invalid form information | Appropriate validation feedback is displayed |
| ERR-06 | Encounter an unexpected database error | Generic error is returned and details are logged |

The application distinguishes between authentication failures and temporary server connectivity issues.

A temporary connection failure should not automatically be treated as an expired user session.

## 14. Responsive Design Testing

Responsive design testing evaluates application usability across different screen sizes.

The following viewport sizes are used as reference testing dimensions:

| Device Type | Viewport |
| --- | --- |
| Small Mobile | 320 x 568 |
| Standard Mobile | 390 x 844 |
| Large Mobile | 430 x 932 |
| Tablet Portrait | 768 x 1024 |
| Tablet Landscape | 1024 x 768 |
| Laptop | 1366 x 768 |
| Desktop | 1920 x 1080 |

### Responsive Test Cases

| Test ID | Test Scenario | Expected Result |
| --- | --- | --- |
| UI-01 | View dashboard on desktop | Dashboard layout displays correctly |
| UI-02 | View dashboard on tablet | Layout adjusts to available screen space |
| UI-03 | View dashboard on mobile | Dashboard remains usable |
| UI-04 | Open mobile navigation | Navigation menu expands correctly |
| UI-05 | Select a mobile navigation link | Correct page is displayed |
| UI-06 | Create a task on mobile | Form remains accessible and usable |
| UI-07 | Edit a task on mobile | Form remains accessible and usable |
| UI-08 | Open the completion dialog on mobile | Dialog fits within the available screen |
| UI-09 | View maintenance history on mobile | Table can be accessed and scrolled |
| UI-10 | View archived tasks on mobile | Task actions remain accessible |
| UI-11 | Navigate using a keyboard | Interactive controls can be reached |
| UI-12 | Increase browser zoom | Application remains usable |

Browser developer tools can be used to simulate different viewport sizes.

Testing on physical mobile devices is also recommended to evaluate touch interactions and actual browser behavior.

## 15. Production Deployment Testing

Production deployment testing verifies that the application operates correctly outside the local development environment.

| Test ID | Test Scenario | Expected Result |
| --- | --- | --- |
| PROD-01 | Generate production deployment packages | Public and private archives are created |
| PROD-02 | Inspect deployment archives | Private credentials are excluded |
| PROD-03 | Verify PHP version and extensions | Hosting environment meets requirements |
| PROD-04 | Verify private directory access | PHP can access required backend files |
| PROD-05 | Verify database connectivity | Application connects to production database |
| PROD-06 | Verify application URL | Live application loads successfully |
| PROD-07 | Refresh a protected frontend route | Apache routing handles the request correctly |
| PROD-08 | Register a production test account | Account is created successfully |
| PROD-09 | Perform maintenance task operations | Production database stores changes |
| PROD-10 | Verify HTTPS certificate | Browser reports a trusted secure connection |
| PROD-11 | Access the application from another device | Application is available and records persist |
| PROD-12 | Verify temporary deployment files are removed | Diagnostic scripts and uploaded archives are unavailable |

## 16. Issues Encountered During Development

Several technical issues were encountered throughout the development and deployment process.

### Frontend Development Environment

An issue occurred when starting the Vite development server.

The development environment and project dependencies were reviewed to restore frontend functionality.

### Database Connection

The backend initially encountered a database connection issue because the expected database was unavailable.

The database setup and configuration were corrected, allowing PHP to communicate with the database.

### Authentication Module Import

An import resolution issue occurred while implementing the frontend authentication system.

The authentication module and import references were corrected.

### Production Database Storage Engine

The production database server used MyISAM as its default storage engine.

This caused an index length error when importing the database schema.

The schema was updated to explicitly use InnoDB with a compatible row format and character set.

The corrected schema was successfully imported into the production database.

### Production Private Directory

The initial production environment verification identified issues locating the private backend directory.

The directory name was corrected, allowing the deployment diagnostic checks to complete successfully.

### Lessons Learned

These issues demonstrated the importance of:

- Verifying environment configuration.
- Reviewing error messages and server logs.
- Testing individual application components.
- Explicitly defining database storage engines.
- Checking deployment directory structures.
- Maintaining version history throughout development.

## 17. Confirmed Development and Deployment Results

The following milestones were confirmed during the development process:

| Milestone | Observed Result |
| --- | --- |
| Local database creation | Database created successfully |
| Local PHP database connection | Connection established successfully |
| Maintenance categories API | Eight categories returned |
| User registration | Account information saved to the database |
| Authentication | Login, logout, and session persistence worked |
| Protected frontend routes | Navigation guards worked during development |
| Production database import | Corrected schema imported successfully |
| Production environment diagnostics | All 13 diagnostic checks passed |
| Live application deployment | Application loaded successfully on the production website |

These results represent confirmed development milestones rather than a complete record of every individual test case.

The remaining test cases should be verified against the final application version before submission.

## 18. Known Limitations

### Maintenance Notifications

The application displays upcoming and overdue maintenance through the dashboard.

Automated email and push notifications are not currently implemented.

### Predefined Categories

Users can select from eight predefined maintenance categories.

Custom maintenance categories are not currently supported.

### File Attachments

The application does not currently support uploading maintenance photographs, receipts, or other documents.

### Password Recovery

Automated password recovery is not implemented.

### Maintenance History Details

Maintenance history records reference the current maintenance task information.

Editing a task name or category can change how earlier history records are displayed.

### Recurring Maintenance Dates

Monthly recurrence calculations adjust dates when a month contains fewer days than the original scheduled date.

This can cause subsequent maintenance dates to shift.

### Cross-Device Updates

Maintenance information is stored in a centralized database.

However, changes made on another device may require refreshing the current page or performing another data-loading operation.

Real-time synchronization is not currently implemented.

### Offline Functionality

The application requires a connection to the backend server.

Offline maintenance tracking is not supported.

### Automated Testing

Testing is primarily performed manually.

A comprehensive automated unit, integration, and end-to-end testing suite has not been implemented.

### Security Evaluation

The application includes multiple security controls.

However, it has not undergone an independent security audit or comprehensive penetration test.

### Performance and Scalability

The application is deployed using shared web hosting.

Large-scale load testing and performance benchmarking have not been performed.

## 19. Future Testing Improvements

Future development could improve the testing process through:

- Automated frontend unit tests
- Automated PHP backend tests
- Database integration tests
- End-to-end browser testing
- Automated regression testing
- Continuous integration through GitHub Actions
- Expanded browser compatibility testing
- Accessibility auditing
- Performance and load testing
- Independent security evaluation

Automated testing would reduce the amount of manual verification required when introducing new application features.

## 20. Future Application Improvements

Potential improvements include:

- Email and push maintenance reminders
- Custom maintenance categories
- Maintenance photographs and receipt attachments
- Password recovery
- Maintenance expense reports
- Advanced task filtering
- Exportable maintenance records
- Historical snapshots of task names and categories
- Improved recurring maintenance date handling
- Real-time synchronization between devices

These improvements would expand the functionality of the application beyond its current minimum viable product.

## 21. Conclusion

Testing was incorporated throughout the development of the Home Maintenance Tracker to evaluate individual features, database communication, authentication, security, and production deployment.

The application has progressed from a local development project to a deployed database-driven web application.

The documented test cases provide a repeatable process for verifying application functionality and identifying potential issues during future development.

Known limitations and future improvements have been identified to provide a foundation for continued development and maintenance.