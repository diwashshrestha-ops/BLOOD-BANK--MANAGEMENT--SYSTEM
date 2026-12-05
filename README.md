# Blood Bank Management System

**Software Engineering Course Project | PHP and MySQL**

The Blood Bank Management System is a web application for managing donor and receiver records, blood inventory, and blood requests. Administrators can review requests and manage records, while registered users can submit requests and view their status.

This application began as a Web Programming project. For the Software Engineering course, our team reviewed its requirements, created UML and architectural documentation, improved input validation, added selected administrator-action CSRF protection, implemented stock adjustment history, tested the main workflows, and prepared a maintenance plan.

> **Educational prototype:** This project is for coursework and demonstration only. It has not been evaluated for real clinical or blood bank operations.

## Features

- Administrator login and dashboard
- User registration, login, and profile viewing
- Donor and receiver record management
- Blood stock viewing and updates with required adjustment reasons
- Administrator-only stock adjustment history (quantity changes, reason, administrator, and date)
- CSRF tokens for administrator stock updates and request approval/cancellation
- Blood request submission and history
- Request approval and cancellation
- Inventory deduction when a valid request is approved
- Basic validation and feedback messages
- Password recovery using security questions (see limitations)

## Technology

- PHP, HTML, CSS, JavaScript
- MySQL/MariaDB (MySQLi database access)
- Apache via XAMPP for local development
- Git and GitHub for team collaboration

## Getting Started (Windows and XAMPP)

### Requirements

- XAMPP with Apache, PHP, and MySQL/MariaDB
- A web browser
- Git or GitHub Desktop (optional if downloading the repository as a ZIP)

### 1. Get the source code

Clone the repository into your XAMPP `htdocs` folder:

```bash
git clone https://github.com/diwashshrestha-ops/BLOOD-BANK--MANAGEMENT--SYSTEM.git
```

The project should be inside a folder such as:

```text
C:\xampp\htdocs\BLOOD-BANK--MANAGEMENT--SYSTEM\
```

If you use GitHub Desktop, clone the repository and select `C:\xampp\htdocs` as the local parent folder.

### 2. Start XAMPP

Open the XAMPP Control Panel and start **Apache** and **MySQL**.

Open `http://localhost/phpmyadmin` to confirm the database server is accessible.

### 3. Import the database

In phpMyAdmin, choose **Import**, select `bloodbank.sql` from the project folder, and run the import.

The SQL file creates and uses a database named `bloodbank` and initializes the original six tables:

- `admin`
- `users`
- `donors`
- `receivers`
- `blood_stock`
- `blood_requests`

**Important:** The SQL script contains `DROP TABLE IF EXISTS` statements. Import it **only into a fresh or backed-up test environment**. Reimporting it can delete existing data in the selected `bloodbank` database.

### 4. Apply the stock history migration

The new feature requires a seventh table named `stock_adjustments`.

1. Back up the current development database using phpMyAdmin.
2. Select the intended database in phpMyAdmin (e.g. `bloodbank`, or your local database name).
3. Open the **SQL** tab and run `database/migrations/001_create_stock_adjustments.sql`.
4. Confirm that the new `stock_adjustments` table exists.

For a fresh test installation, import `bloodbank.sql` first and then apply the migration. For an existing installation, **do not reimport `bloodbank.sql`**: apply the migration only. Reimporting the root SQL script can delete existing records. Each teammate must apply the migration to their own local development database.

### 5. Check the database configuration

Open `includes/config.php`. Its database settings must match your local XAMPP setup.

The repository expects the database name `bloodbank` by default. If your local setup uses a different name, update the local configuration accordingly.

Do not commit local passwords, machine-specific changes, or other private information to the shared repository.

### 6. Open the application

For the folder name shown above, use:

- Home: `http://localhost/BLOOD-BANK--MANAGEMENT--SYSTEM/`
- Administrator login: `http://localhost/BLOOD-BANK--MANAGEMENT--SYSTEM/login.php`
- User login: `http://localhost/BLOOD-BANK--MANAGEMENT--SYSTEM/user/user_login.php`
- User registration: `http://localhost/BLOOD-BANK--MANAGEMENT--SYSTEM/user/register.php`

The SQL seed contains a demo administrator account. The current login page also reveals demo credentials; change them for any environment shared with other people. Do not use the demonstration account for real data.

## How the Main Workflow Works

1. A registered user submits a blood request. New requests are saved as `Pending`.
2. An administrator views the pending request.
3. If sufficient blood stock exists, the administrator approves it.
4. The application uses a database transaction to approve the request, deduct stock, and write an adjustment history record together.
5. When an administrator manually changes stock, a reason is required and the quantity change is recorded in the same transaction.
6. Administrators can view the 100 most recent stock adjustments and filter by blood group.
7. If stock is insufficient, approval is rejected; a pending request can also be cancelled.
8. An already-approved request cannot be approved again, preventing duplicate deductions and history records.

## Project Documentation

The `docs/` folder contains the Software Engineering deliverables:

| File | Content |
|---|---|
| `00-project-baseline.md` | Original system baseline |
| `01-vision.md` | Executive summary and project vision |
| `02-process.md` | Incremental development and team workflow |
| `03-requirements.md` | User stories, functional and non-functional requirements |
| `04-modeling.md` | Original UML/database models plus the new stock history extension |
| `05-architecture.md` | Architectural views and design decisions |
| `06-implementation-reuse.md` | PHP implementation and software reuse |
| `07-testing.md` | Manual test cases, results, and retesting |
| `08-maintenance.md` | Software evolution and maintenance plan |

## Testing Summary

The team used manual testing on a local Windows/XAMPP installation:

- **Original feature tests:** TC-01 through TC-13 — 13 passed on the latest verification. TC-12 initially needed investigation and passed after retesting.
- **CSRF checks (PR #8):** 6 passed, covering normal submissions and invalid-token rejection for administrator stock updates, approvals, and cancellations.
- **Stock adjustment history (PR #9):** 6 passed, covering the two successful workflows and four negative tests.
- **Recorded verification results:** 25 passing results across the three rounds. Some scenarios overlap.

These are manually reported results, not 25 independent automated tests. There is no complete automated test suite or production security assessment. Full results are in `docs/07-testing.md`.

## Team and Contributions

| Team Member | Software Engineering Responsibilities |
|---|---|
| Abishek Karki | Project vision, requirements analysis, user stories |
| Diwash Shrestha | Software process, development coordination, implementation and reuse documentation |
| Santosh Khadka | System modeling, architecture, database design |
| Roshan Dhungel | Software testing, quality assurance, maintenance planning |

The team used branches, commits, and Pull Requests to integrate the project work. Through PR #10, eight Pull Requests covered documentation (#1–#7 and #10), while PR #8 added CSRF protection and PR #9 implemented stock adjustment history. Subsequent documentation refinements are tracked separately in GitHub.

## Known Limitations and Planned Improvements

- Demo administrator credentials are still displayed in the application and SQL seed; do not use them outside a development environment.
- CSRF protection has been added for administrator stock updates, approval, and cancellation, **not every state-changing form**.
- Security-question-based password recovery needs a stronger design.
- Local database settings are stored in tracked `includes/config.php`; keep machine-specific edits out of commits.
- Stock history is implemented but the UI shows only the 100 most recent adjustments.
- Automated regression tests, automated database backups, and a comprehensive security review are not yet implemented.
- Some PHP pages mix business logic with HTML.
- Demo/seed data needs review before broader sharing.

This is still an **educational prototype** and must not be used for real clinical blood inventory or patient records.

## Licensing

This repository does not currently contain a project-level `LICENSE` file. The team should select and document a license before offering the source code for reuse beyond its current context.
