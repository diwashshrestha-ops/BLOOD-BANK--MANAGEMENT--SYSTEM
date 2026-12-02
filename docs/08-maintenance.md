# 8. Software Evolution & Maintenance

**Project:** Blood Bank Management System  
**Course:** Software Engineering  
**Responsible Member:** Roshan Dhungel  
**Related Chapter:** Chapter 9 — Software Evolution

## 8.1 Introduction

Software maintenance means updating and improving software after its initial development.

Our Blood Bank Management System was originally developed for a Web Programming course using PHP and MySQL.

For the Software Engineering project, we reviewed the existing system, documented its requirements and architecture, tested its functionality, and identified possible improvements.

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

Future improvements will be added gradually and tested before being merged into the main GitHub branch.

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
| High | Add CSRF protection to forms | Protect actions that change records | Planned |
| High | Improve password recovery security | Reduce the risk of unauthorized account recovery | Planned |
| High | Separate local database configuration | Avoid sharing machine-specific settings | Planned |
| Medium | Add automated regression tests | Reduce repeated manual testing | Planned |
| Medium | Add blood stock movement history | Record why inventory quantities change | Planned |
| Medium | Improve database backup and recovery procedures | Reduce risk of data loss | Planned |
| Low | Improve interface consistency and navigation | Make the application easier to use | Planned |

These improvements have not been marked as completed because they have not yet been implemented and verified.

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
| Year 2 | Improve reports, stock history, user experience, and compatibility with supported software versions | Improve functionality |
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
3. Instructions for running PHP and MySQL with XAMPP.
4. Requirements and architecture documentation.
5. Test cases and their recorded results.
6. Known limitations and planned improvements.
7. Instructions for safely creating local configuration settings.

Database passwords and other sensitive information must not be included in public handover documents.

## 8.11 Limitations

The application is currently an educational prototype.

Although the planned manual tests passed on their latest execution, additional work is required before real-world use.

The system has not been validated for clinical blood bank operations. It does not provide complete medical eligibility checking, blood compatibility verification, or a certified blood supply chain.

Security reviews, automated tests, deployment safeguards, and stronger inventory auditing are necessary before considering operational use.

## 8.12 Conclusion

Software evolution and maintenance are important because an application must continue to work as requirements change.

For our Blood Bank Management System, we documented the existing code, improved stock input validation, performed manual tests, and recorded potential improvements.

Our future maintenance plan focuses on security, reliability, code quality, database management, and easier handover to future developers.

By using GitHub, clear documentation, small changes, and repeated testing, we can maintain and improve the project in an organized way.