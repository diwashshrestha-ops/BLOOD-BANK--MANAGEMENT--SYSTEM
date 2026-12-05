# 6. Design, Implementation & Reuse

**Project:** Blood Bank Management System  
**Course:** Software Engineering  
**Responsible Member:** Diwash Shrestha  
**Related Chapter:** Chapter 7 — Design and Implementation

## 6.1 Introduction

Software design explains how a system should be organized, while implementation means converting the design into working code.

Our Blood Bank Management System was originally developed using PHP, MySQL, HTML, CSS, and JavaScript.

For the Software Engineering project, we reviewed the existing implementation, documented its structure, connected it to requirements and UML models, and added selected CSRF protection and stock adjustment history.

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
| Stock Adjustment (new this semester) | `stock_adjustments` table, `stock/history.php`, `includes/stock_audit.php` | Track inventory changes and administrators |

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

In PR #9, the team added **Blood Stock Adjustment History**. Administrators now provide a reason when manually changing stock quantities. Within a database transaction, `stock/update_stock.php` updates inventory and records the previous quantity, new quantity, difference, reason, administrator, and timestamp using `includes/stock_audit.php`. The `stock/history.php` page displays the 100 most recent adjustments and supports filtering by blood group.

In PR #8, administrator stock-update forms also received CSRF token validation. CSRF validation is implemented for selected actions, not for all application forms.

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
2. Validate the CSRF token and submitted request ID.
3. Begin a database transaction.
4. Lock and retrieve the pending request.
5. Lock and retrieve the matching blood stock.
6. Check whether sufficient stock is available.
7. Deduct the requested units.
8. Update the request status to `Approved`.
9. Record the stock deduction in `stock_adjustments` through the shared audit helper.
10. Commit the transaction, or roll back if any step fails.

If the operation cannot be completed, the transaction is rolled back.

This helps prevent partial updates where inventory changes but the request status does not.

The implementation also checks that the request is still Pending before approval.

During TC-12, we verified that a second approval attempt was rejected without an additional stock deduction.

### 6.4.6 Blood Request Cancellation

Request cancellation is implemented in `requests/cancel_request.php`.

The application allows the administrator to cancel a Pending request.

CSRF token validation runs before cancellation. The SQL update checks the current request status before changing it to `Cancelled`.

This helps prevent cancellation of a request that has already been processed.

## 6.5 Database Implementation

The application uses MySQL/MariaDB.

The **original six-table schema** is defined in `bloodbank.sql`:

| Table | Purpose |
|---|---|
| `admin` | Administrator accounts |
| `users` | Registered user accounts |
| `donors` | Donor records |
| `receivers` | Receiver records |
| `blood_stock` | Blood group quantities |
| `blood_requests` | Submitted requests and their statuses |

A seventh table, **`stock_adjustments`**, was added in PR #9 through the non-destructive migration `database/migrations/001_create_stock_adjustments.sql`. It records inventory changes and refers to `admin.id` through a nullable `admin_id` foreign key (`ON DELETE SET NULL`). The `blood_group` value matches stock records in application logic; it is **not** a foreign key to `blood_stock`.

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
| `functions.php` | Validation, escaping, redirects, flash messages, and CSRF helper functions |
| `stock_audit.php` | Reusable function for recording inventory changes within database transactions |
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

### 6.6.4 Component License Audit (December 2026)

The team uses these tools in the local development stack. This audit records published upstream licensing information; **the exact versions and license files installed in XAMPP must still be checked before redistributing binaries**.

| Component | Role in project | Upstream license / status | Source and team action |
|---|---|---|---|
| PHP runtime | Runs server-side PHP code | PHP License; historically version 3.01, with version-specific terms | https://www.php.net/license/ — retain applicable notices and check the installed version |
| Apache HTTP Server | Runs the local web server | Apache License 2.0 (current Apache HTTP Server distribution) | https://www.apache.org/licenses/LICENSE-2.0 — retain license/notice if distributing its binaries |
| MariaDB Server | Local SQL database bundled with XAMPP | GNU GPL version 2 | https://mariadb.org/about/ — check distribution obligations if bundling or redistributing the server |
| XAMPP | Local development distribution | Bundle of separately licensed software; individual component notices apply | https://www.apachefriends.org/about.html — review included component licenses before redistribution |
| MySQL Community Edition | Alternative compatible database engine, if used | GNU GPL (Community Edition) | https://www.mysql.com/downloads/ — verify which database engine is installed; do not label MariaDB as Oracle MySQL |
| HTML, CSS and JavaScript | Web formats and application code | Language/format standards, not third-party libraries by themselves | Review any separately imported frontend packages if they are introduced later |

The current repository uses PHP/MySQLi and local XAMPP rather than documenting bundled third-party PHP frameworks or external APIs. We did **not** identify a separate vendored dependency manifest from the project documentation; this is not a full software-bill-of-materials audit.

**Compliance decision for this course:** We do not redistribute PHP, Apache, MariaDB, or the XAMPP installer inside our GitHub project. We provide original application code and setup instructions instead. The repository itself has **no project-level `LICENSE` file**, so its source must not be presented as open-source licensed merely because its development tools are open-source. Before public redistribution under a license, the team should choose a license for its own code and preserve notices for any third-party components it actually distributes.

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

The team used branches and PRs for baseline documentation, requirements, modeling, testing, and maintenance. Examples of implemented improvements include:

- PR #8 — CSRF protection for selected administrator actions (`feature/csrf-protection`).
- PR #9 — Stock adjustment history, audit helper, and database migration (`feature/stock-adjustment-history`).
- PR #10 — Updated documentation and test evidence after these changes (`docs/final-feature-update`).

PRs #1 through #10 were merged into the team's `main` branch by December 4, 2026. GitHub history records the actual changes. This later documentation correction is a separate follow-up. The team has not established an automated CI/CD test suite or formal automated review checks.

## 6.8 Implementation Verification

Implementation should be verified against the requirements.

We prepared 13 manual test cases in `docs/07-testing.md`.

The tests covered administrator authentication, user registration, donor management, blood stock validation, and blood request processing.

TC-12 initially reported an unexpected feedback result.

The test was repeated, and the expected error message appeared while stock remained unchanged.

All 13 original manual tests passed on their latest execution. Six more CSRF checks and six stock-history checks were reported as passing after PR #8 and PR #9, for **25 recorded passing checks across testing rounds** (with overlapping scenarios).

These results provide evidence for the tested application functions, but they do not prove the system is free from defects or replace automated security testing.

## 6.9 Current Implementation Limitations

Although the application works as an educational prototype, several improvements remain necessary.

**Security:** Default administrator credentials are exposed in the current project. CSRF tokens protect selected administrator actions (PR #8), but other state-changing forms and password recovery need stronger protection.

**Configuration:** Database settings are stored in a shared PHP configuration file. A separate local configuration approach would be safer.

**Testing:** The project has manual test records but does not yet have a complete automated regression test suite.

**Maintainability:** Some PHP pages combine HTML presentation, database queries, and application logic.

**Inventory Auditing:** PR #9 added audit entries for manual stock updates and approved-request deductions. The history page shows the 100 most recent entries; complete inventory auditing across all possible workflows, reporting, and export are not yet implemented.

These are the remaining limitations after the documented semester improvements; CSRF coverage and stock history are implemented within the scope described above.

## 6.10 Future Improvements

The team recommends the following implementation improvements:

1. Remove publicly exposed default administrator credentials.
2. Extend CSRF protection to the remaining state-changing forms.
3. Improve password recovery security.
4. Separate local database settings from shared code.
5. Add automated tests for important workflows.
6. Extend stock history with search, full reporting, and export.
7. Improve separation of PHP business logic and presentation.
8. Review software licensing and repository documentation.

Each improvement should be implemented in a separate, reviewable change and verified through testing.

## 6.11 Conclusion

The Blood Bank Management System demonstrates the implementation of a database-driven web application using PHP and MySQL.

Its main functions include authentication, donor and receiver management, blood stock management, and blood request processing.

The project also demonstrates internal code reuse through shared PHP functions and collaboration through GitHub.

By connecting system models with the existing code and adding CSRF checks and stock history, the team improved the application through incremental maintenance and created a clearer foundation for future development.

The project remains an educational prototype, with further security and reliability work required before real-world deployment.