# 6. Design, Implementation & Reuse

**Project:** Blood Bank Management System  
**Course:** Software Engineering  
**Responsible Member:** Diwash Shrestha  
**Related Chapter:** Chapter 7 — Design and Implementation

## 6.1 Introduction

Software design explains how a system should be organized, while implementation means converting the design into working code.

Our Blood Bank Management System was originally developed using PHP, MySQL, HTML, CSS, and JavaScript.

For the Software Engineering project, we reviewed the existing implementation, documented its structure, and connected the source code to our requirements and UML models.

We also studied how code reuse and version control can make the application easier to maintain.

## 6.2 Design Approach

Our application follows a client-server approach.

The user interacts with the system through a web browser. Apache and PHP handle requests, and MySQL stores application data.

The source code is organized into folders according to functionality.

The main folders are:

| Folder | Responsibility |
|---|---|
| `donor/` | Add, view, edit, and delete donor records |
| `receiver/` | Manage receiver records |
| `stock/` | Display and update blood inventory |
| `requests/` | Submit, approve, cancel, and view blood requests |
| `user/` | Registration, login, and user account functions |
| `password/` | Password recovery |
| `includes/` | Shared configuration, database connection, and helper functions |
| `css/` | User interface styling |
| `docs/` | Software Engineering documentation |

This structure makes related files easier to locate.

However, some PHP files contain both application logic and HTML. Therefore, our current application is not a complete Model-View-Controller (MVC) implementation.

## 6.3 Mapping System Models to Implementation

We created UML models to describe the main parts of the system.

These models represent the existing application's concepts and behavior.

The following table connects our conceptual system models to the actual source code and database.

| Conceptual Model | Implementation | Main Responsibility |
|---|---|---|
| Administrator | `admin` table, `login.php`, `includes/auth.php` | Administrator authentication and access control |
| Registered User | `users` table, `user/` folder | Registration, login, and user management |
| Donor | `donors` table, `donor/` folder | Donor record management |
| Receiver | `receivers` table, `receiver/` folder | Receiver record management |
| Blood Stock | `blood_stock` table, `stock/` folder | Inventory storage and updates |
| Blood Request | `blood_requests` table, `requests/` folder | Request submission, approval, and cancellation |

Our UML class diagram is a conceptual representation of these entities.

The existing PHP application mainly uses procedural programming. It does not implement every conceptual UML entity as a PHP class.

The sequence diagram describes how an administrator approves a blood request and how the application updates inventory.

The system modeling documentation is available in `docs/04-modeling.md`.

## 6.4 Implementation of Main Features

### 6.4.1 Authentication and User Registration

Administrator authentication is implemented in `login.php`.

User registration and login are implemented in:

- `user/register.php`
- `user/user_login.php`

The system uses PHP sessions to remember authenticated users.

The application also uses `password_hash()` and `password_verify()` for password handling.

Administrative pages use `includes/auth.php` to check whether an administrator is logged in.

Registered-user pages use `includes/user_auth.php`.

### 6.4.2 Donor and Receiver Management

The donor and receiver modules support basic Create, Read, Update, and Delete (CRUD) operations.

For example, `donor/add_donor.php` receives donor information, validates it, checks for an existing matching record, and saves it using a prepared SQL statement.

The receiver module uses a similar approach.

These features demonstrate database-driven record management.

### 6.4.3 Blood Stock Management

The `stock/` folder contains the blood inventory functions.

Administrators can view the available quantities for each blood group and update the recorded values.

The file `stock/update_stock.php` validates submitted quantities before saving them.

During our Software Engineering work, we improved this file to reject missing stock quantities.

This change was recorded in GitHub commit `7ae2eb24`.

Our manual testing later confirmed that the application rejected a negative value through browser validation and an empty value through PHP validation.

### 6.4.4 Blood Request Submission

Registered users submit requests through `requests/user_request.php`.

The form collects:

- Patient name
- Blood group
- Required units
- Reason for the request

The application validates the input and saves the request in the `blood_requests` table.

New requests receive the status `Pending`.

Users can view their requests through `requests/my_requests.php`.

### 6.4.5 Blood Request Approval

Administrators approve requests through `requests/approve_request.php`.

This implementation uses a MySQL database transaction.

The main steps are:

1. Check administrator authentication.
2. Validate the submitted request ID.
3. Begin a database transaction.
4. Lock and retrieve the pending request.
5. Lock and retrieve the matching blood stock.
6. Check whether sufficient stock is available.
7. Deduct the requested units.
8. Update the request status to `Approved`.
9. Commit the transaction.

If the operation cannot be completed, the transaction is rolled back.

This helps prevent partial updates where inventory changes but the request status does not.

The implementation also checks that the request is still Pending before approval.

During TC-12, we verified that a second approval attempt was rejected without an additional stock deduction.

### 6.4.6 Blood Request Cancellation

Request cancellation is implemented in `requests/cancel_request.php`.

The application allows the administrator to cancel a Pending request.

The SQL update checks the current request status before changing it to `Cancelled`.

This helps prevent cancellation of a request that has already been processed.

## 6.5 Database Implementation

The application uses MySQL/MariaDB.

The database schema is defined in `bloodbank.sql`.

It contains six main tables:

| Table | Purpose |
|---|---|
| `admin` | Administrator accounts |
| `users` | Registered user accounts |
| `donors` | Donor records |
| `receivers` | Receiver records |
| `blood_stock` | Blood group quantities |
| `blood_requests` | Submitted requests and their statuses |

The database uses primary keys, unique constraints, and validation constraints.

The `blood_requests.user_id` column has a foreign key relationship with `users.id`.

The application uses MySQLi functions and prepared statements in important database operations.

The database connection is managed through `includes/db.php`.

## 6.6 Software Reuse

Software reuse means using existing code or software components instead of developing everything again.

Our project uses internal code reuse and existing software technologies.

### 6.6.1 Internal Code Reuse

The `includes/` folder contains shared files used by different parts of the application.

| Shared File | Reusable Function |
|---|---|
| `config.php` | Database settings, session initialization, and base URL configuration |
| `db.php` | MySQL connection |
| `functions.php` | Validation, escaping, redirects, and flash messages |
| `auth.php` | Administrator authentication checks |
| `user_auth.php` | Registered-user authentication checks |
| `header.php` | Shared administrator page layout |
| `user_header.php` | Shared user page layout |
| `footer.php` | Shared footer layout |

For example, the `valid_blood_group()` function checks whether a blood group is supported by the application.

The `e()` function escapes output using `htmlspecialchars()`.

The `flash_set()` and `flash_show()` functions provide reusable status messages.

By using shared functions, we avoid repeating the same logic in every PHP file.

### 6.6.2 Reuse of Existing Technologies

Our development environment uses established software components:

| Technology | Use in Our Project |
|---|---|
| PHP | Server-side application logic |
| MySQL/MariaDB | Database management |
| Apache | Local web server |
| XAMPP | Local development environment |
| HTML and CSS | User interface |
| JavaScript | Browser-side behavior where needed |
| Git | Version control |
| GitHub | Repository hosting and collaboration |

These technologies allow us to develop a web application without building a web server or database engine ourselves.

### 6.6.3 Open-Source and Licensing Considerations

Our application is built using technologies that have their own licensing terms.

Before distributing or deploying the software, the team should review the licenses and redistribution requirements of the technologies and components used.

The current project repository does not contain a separate project-level `LICENSE` file.

Therefore, we should not claim that our application's source code has been released under a specific open-source license.

Selecting and documenting an appropriate license is a future project decision.

## 6.7 Version Control and Team Collaboration

Our team uses Git and GitHub to manage software changes.

We use branches to separate work on different parts of the project.

The development workflow includes:

1. Create a branch from the latest `main`.
2. Make a small change.
3. Save and commit the work.
4. Push the branch to GitHub.
5. Create a Pull Request.
6. Review the changed files.
7. Merge the Pull Request into `main`.
8. Pull the updated main branch before starting new work.

This process helps track contributions and maintain a history of changes.

### Examples From Our Project

The Software Engineering documentation was developed through separate branches and Pull Requests.

- PR #1 — Project baseline
- PR #2 — Software process
- PR #3 — Vision and requirements engineering
- PR #4 — System modeling and architectural design
- PR #5 — Software testing and maintenance

These Pull Requests were merged into our team's repository.

GitHub commit history provides evidence of individual changes and incremental development.

We have not established an automated continuous integration pipeline or formal automated code-review checks.

## 6.8 Implementation Verification

Implementation should be verified against the requirements.

We prepared 13 manual test cases in `docs/07-testing.md`.

The tests covered administrator authentication, user registration, donor management, blood stock validation, and blood request processing.

TC-12 initially reported an unexpected feedback result.

The test was repeated, and the expected error message appeared while stock remained unchanged.

All 13 planned manual test cases passed in their latest execution.

These results provide evidence for the tested application functions, but they do not prove the system is free from defects.

## 6.9 Current Implementation Limitations

Although the application works as an educational prototype, several improvements remain necessary.

**Security:** Default administrator credentials are exposed in the current project. Password recovery and forms that modify data need further security improvements.

**Configuration:** Database settings are stored in a shared PHP configuration file. A separate local configuration approach would be safer.

**Testing:** The project has manual test records but does not yet have a complete automated regression test suite.

**Maintainability:** Some PHP pages combine HTML presentation, database queries, and application logic.

**Inventory Auditing:** The system does not yet provide a complete history of stock movements with reasons and responsible users.

These are known limitations and planned improvements, not completed features.

## 6.10 Future Improvements

The team recommends the following implementation improvements:

1. Remove publicly exposed default administrator credentials.
2. Add CSRF protection to state-changing forms.
3. Improve password recovery security.
4. Separate local database settings from shared code.
5. Add automated tests for important workflows.
6. Add blood inventory adjustment history.
7. Improve separation of PHP business logic and presentation.
8. Review software licensing and repository documentation.

Each improvement should be implemented in a separate, reviewable change and verified through testing.

## 6.11 Conclusion

The Blood Bank Management System demonstrates the implementation of a database-driven web application using PHP and MySQL.

Its main functions include authentication, donor and receiver management, blood stock management, and blood request processing.

The project also demonstrates internal code reuse through shared PHP functions and collaboration through GitHub.

By connecting the system models to the actual implementation and documenting its limitations, we have established a clearer foundation for future maintenance and development.

The project remains an educational prototype, with further security and reliability work required before real-world deployment.