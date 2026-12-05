# 8. Software Evolution & Maintenance

**Project:** Blood Bank Management System  
**Course:** Software Engineering  
**Responsible Member:** Roshan Dhungel  
**Related Chapter:** Chapter 9 — Software Evolution

## 8.1 Introduction

Software maintenance means updating and improving software after its initial development.

Our Blood Bank Management System was originally developed for a Web Programming course using PHP and MySQL.

For the Software Engineering project, we reviewed the existing system, documented its requirements and architecture, tested its functionality, and implemented incremental security and inventory history improvements.

The purpose of maintenance is to keep the application working correctly and make it easier for future developers to understand and modify.

## 8.2 Software Evolution

Software evolution refers to changes made to an existing application as requirements, technologies, and user needs change.

Our project follows an incremental development approach. Instead of rebuilding the application, we make smaller changes to the existing code.

The main modules are:

- Administrator and user authentication
- Donor and receiver management
- Blood stock management
- Blood request submission and approval
- Password recovery
- Database management

The team added selected CSRF protection in PR #8 and blood stock adjustment history in PR #9. Future improvements will continue through small, tested changes.

## 8.3 Types of Software Maintenance

There are four main types of software maintenance.

| Maintenance Type | Meaning | Example in Our Project |
|---|---|---|
| Corrective | Fixing errors in existing software | Fixing a stock validation problem |
| Adaptive | Updating software for a changed environment | Updating PHP or MySQL compatibility |
| Perfective | Improving existing functionality | Improving search, navigation, or inventory reporting |
| Preventive | Reducing the possibility of future problems | Adding automated tests, backups, and stronger security |

These maintenance types will guide our future development work.

## 8.4 Maintenance Activities Completed

### Stock Input Validation Improvement

During the Software Engineering work, the team improved `stock/update_stock.php` to reject missing stock quantities.

This change helps prevent invalid inventory values from being submitted.

The improvement is recorded in GitHub commit `7ae2eb24`.

### CSRF Protection for Administrator Actions (PR #8)

Reusable session-based token helpers were added in `includes/functions.php`. Tokens are checked when an administrator updates blood stock, approves a blood request, or cancels a blood request.

Six manual checks passed, including rejection of tampered tokens. This is **partial CSRF coverage**; other state-changing forms still need review.

### Blood Stock Adjustment History (PR #9)

The team added `database/migrations/001_create_stock_adjustments.sql`, a shared audit helper, and `stock/history.php`. Manual updates require a reason; both manual changes and approved-request deductions record quantities, administrator, type, and time.

Database transactions keep each stock change and its history record together. Six manual checks passed. The migration must be run separately in each existing development database; the original `bloodbank.sql` must not be re-imported over existing records.

### Software Documentation

The team created documentation covering:

- Project baseline
- Software process
- Project vision
- Requirements engineering
- System modeling
- Architectural design
- Software testing

These documents make the existing application easier to understand.

### Manual Software Testing

The team prepared 13 manual test cases covering authentication, registration, donor management, stock validation, and request processing.

The initial execution reported 12 passes and one test requiring investigation.

TC-12 was repeated to verify duplicate approval behavior. The second attempt displayed the expected error, and no additional stock was deducted.

Following the retest, all 13 test cases passed on their latest verification.

These were manual tests. The project does not yet have a complete automated testing system.

## 8.5 Defect Management and Retesting

When a problem is found, the team will follow these steps:

1. Record the test case and observed problem.
2. Identify the affected module.
3. Investigate the cause.
4. Create a separate GitHub branch if a code change is required.
5. Make a small correction.
6. Test the corrected functionality.
7. Review the change before merging it into `main`.
8. Update the documentation.

### Example: TC-12 Duplicate Approval Investigation

During the initial test, the expected error message was not observed after a second approval attempt.

The stock quantity remained unchanged, indicating that an additional deduction had not occurred.

The team repeated the test using two browser tabs.

On retesting, the error message was displayed correctly, and the stock quantity remained unchanged.

The investigation was closed after successful verification. No application code change was required for this observation.

This example shows why retesting is important before deciding that a code change is needed.

## 8.6 Maintenance Issues and Future Improvements

The following improvements are recommended for future development.

| Priority | Improvement | Reason | Current Status |
|---|---|---|---|
| High | Remove exposed default administrator credentials | Improve account security | Planned |
| High | Add CSRF protection to forms | Protect actions that change records | **Partially implemented (PR #8)**; other forms remain |
| High | Improve password recovery security | Reduce unauthorized recovery risk | Planned |
| High | Separate local database configuration | Avoid machine-specific tracked settings | Planned |
| Medium | Add automated regression tests | Improve repeatability | Planned |
| Medium | Record blood stock adjustment history | Track inventory changes and reasons | **Implemented (PR #9)** |
| Medium | Improve database backups and recovery | Reduce risk of data loss | Planned |
| Low | Improve interface consistency and navigation | Improve usability | Planned |

Completed improvements are supported by merged code changes and reported manual testing. Partial CSRF coverage and other planned work should not be presented as completed.

## 8.7 Source Code Maintainability

The application organizes related PHP files into separate folders.

For example:

- `donor/` contains donor management pages.
- `receiver/` contains receiver management pages.
- `stock/` contains blood inventory pages.
- `requests/` contains blood request processing.
- `user/` contains user account functions.
- `includes/` contains shared configuration, authentication, and helper files.

This structure helps team members find the code for a particular feature.

However, some PHP files contain both application logic and HTML.

In the future, we can improve maintainability by separating database operations, business logic, and presentation code more clearly.

We will avoid unnecessary large changes to working code.

### Refactoring Strategy: Completed Work vs. Proposed Work

The professor's template asks for examples of **refactoring**: internal code restructuring that preserves observable behavior. It is important not to describe every improvement as refactoring.

**Completed work supported by merged commits:**

- The stock adjustment history implementation (PR #9) introduced the shared helper `includes/stock_audit.php` so manual stock changes and approved-request deductions can reuse the same audit insertion operation. This is an **extraction/reuse and feature implementation** change, not pure behavior-preserving refactoring, because it adds audit records and a history page.
- PR #8 introduced shared CSRF helper functions in `includes/functions.php` and applied them to selected administrator workflows. Reusing these helpers reduces duplicated token-handling logic, but CSRF checks **also change observable behavior** by rejecting invalid requests.
- The quantity-validation correction (commit `7ae2eb24`) changes how invalid input is handled; it is a **bug fix**, not refactoring.

**Refactoring proposed but not yet completed:**

1. Extract database access from mixed PHP/HTML pages into consistent service/helper functions without changing outputs.
2. Remove repeated input-validation code by adopting common reusable validators while preserving existing validation rules.
3. Separate environment-specific database settings from the tracked source files.
4. Make each behavior-preserving change in its own branch, compare behavior before and after, run the recorded regression cases, and review the diff before merging.

We have not claimed a full Model-View-Controller redesign, formal test-driven development, or automated regression pipeline. Those remain future work.

## 8.8 Configuration and Database Maintenance

The current system runs locally through XAMPP using PHP and MySQL/MariaDB.

Database connection settings are stored in `includes/config.php`.

Different computers may use different database names and credentials.

A future improvement is to separate local settings from shared source code.

### Proposed Database Maintenance Procedure

1. Export a database backup before major changes.
2. Use fictional records for testing.
3. Check existing database constraints before changing tables.
4. Test schema changes using a separate database.
5. Verify important features after updating the database.
6. Keep a record of schema changes.

The project does not currently include an automated backup and restoration system.

## 8.9 Proposed Three-Year Maintenance Plan

This is a future maintenance plan, not a record of work already completed.

| Period | Planned Activities | Main Objective |
|---|---|---|
| Year 1 | Correct identified problems, improve security, add repeatable tests, and improve setup documentation | Improve reliability and maintainability |
| Year 2 | Extend inventory history reporting, improve user experience, and review compatibility with supported software versions | Improve functionality |
| Year 3 | Review architecture, simplify complicated code, improve test coverage, and update technical documentation | Support long-term maintenance and handover |

Any future changes should be reviewed against the application's requirements and tested before release.

## 8.10 Team Responsibilities and Handover

The Software Engineering project includes four team members with responsibilities across requirements, implementation, architecture, and testing.

The documentation assignments are:

- Abishek Karki — Project vision and requirements analysis
- Diwash Shrestha — Software process and development coordination
- Santosh Khadka — System modeling and architecture
- Roshan Dhungel — Software testing and maintenance planning

During future maintenance, team members should review one another's changes instead of relying on a single developer.

### Handover Information

A future developer should receive:

1. The GitHub repository and README.
2. The database schema in `bloodbank.sql`.
3. Instructions for running PHP and MySQL with XAMPP, including the `database/migrations/001_create_stock_adjustments.sql` migration.
4. Requirements and architecture documentation.
5. Test cases and their recorded results.
6. Known limitations and planned improvements.
7. Instructions for safely creating local configuration settings.

Database passwords and other sensitive information must not be included in public handover documents.

## 8.11 Limitations

The application is currently an educational prototype.

Although the planned manual tests passed on their latest execution, additional work is required before real-world use.

The system has not been validated for clinical blood bank operations. It does not provide complete medical eligibility checking, blood compatibility verification, or a certified blood supply chain.

Broader security review, automated tests, deployment safeguards, and more complete inventory auditing remain necessary before considering operational use.

## 8.12 Conclusion

The team documented and tested the original Blood Bank Management System, improved stock input validation, then implemented two additional changes: selected administrator-action CSRF protection (PR #8) and blood stock adjustment history (PR #9).

Manual verification covered the original 13 tests, six CSRF checks, and six history checks. The new history migration and the limitations of partial CSRF coverage are recorded for future developers.

The project remains an educational prototype. Further security work, automated testing, and database maintenance procedures are future priorities.

