# 3. Requirements Engineering

**Project:** Blood Bank Management System  
**Course:** Software Engineering  
**Assigned Role:** Product Owner / Analyst  
**Responsible Member:** Abishek Karki  
**Related Chapter:** Chapter 4 — Requirements Engineering

## 3.1 Introduction

Requirements Engineering is the process of identifying, analyzing, specifying, and validating the services and constraints of a software system.

For our Blood Bank Management System, we reviewed the existing PHP application to identify its functional and non-functional requirements.

The system has two main user roles: Administrator and Registered User.

Our goal is to document the application's current behavior and identify improvements needed for better security, reliability, and maintainability.

## 3.2 System Stakeholders

| Stakeholder | Role |
|---|---|
| Administrator | Manages donor records, receivers, blood inventory, and blood requests |
| Registered User | Creates an account, logs in, submits blood requests, and views request information |
| Blood Bank Organization | Potential organization that could use a customized version of the application |
| Development Team | Develops, tests, documents, and maintains the software |

The project is currently an educational prototype and has not been validated for use in real clinical operations.

## 3.3 User Requirements (User Stories)

We express the main user requirements as user stories.

**US-01 — User Registration**

As a new user, I want to register an account so that I can access the blood request system.

**US-02 — User Authentication**

As a registered user, I want to log in securely so that I can access my account.

**US-03 — Blood Request Submission**

As a registered user, I want to submit a blood request by providing patient information, blood group, required units, and reason.

**US-04 — Request History**

As a registered user, I want to view my blood request history so that I can check request statuses.

**US-05 — Donor Management**

As an administrator, I want to manage donor information so that donor records remain organized.

**US-06 — Blood Inventory Management**

As an administrator, I want to view and update blood stock information so that the inventory reflects recorded quantities.

**US-07 — Request Approval**

As an administrator, I want to approve valid pending blood requests so that the corresponding inventory is updated.

**US-08 — Request Cancellation**

As an administrator, I want to cancel pending requests when they should not be approved.

## 3.4 Functional Requirements

Functional requirements describe the services that the system must provide.

| ID | Functional Requirement | Current Status |
|---|---|---|
| FR-01 | The system shall allow new users to register with valid information. | Implemented |
| FR-02 | The system shall allow registered users to log in and log out. | Implemented |
| FR-03 | The system shall authenticate administrators before granting administrative access. | Implemented; security review needed |
| FR-04 | Administrators shall be able to add, view, edit, and delete donor records. | Implemented |
| FR-05 | Administrators shall be able to manage receiver records. | Implemented |
| FR-06 | Administrators shall be able to view and update blood stock quantities. | Implemented |
| FR-07 | Registered users shall be able to submit blood requests. | Implemented |
| FR-08 | Newly submitted blood requests shall initially have Pending status. | Implemented |
| FR-09 | Administrators shall be able to approve valid pending blood requests when sufficient stock exists. | Implemented |
| FR-10 | Approved blood requests shall deduct the corresponding units from available stock. | Implemented |
| FR-11 | Administrators shall be able to cancel pending blood requests. | Implemented |
| FR-12 | Registered users shall be able to view their previous blood requests. | Implemented |
| FR-13 | The system shall reject missing, negative, or otherwise invalid stock quantities. | Implemented; original validation tests passed on latest verification |
| FR-14 | The system shall maintain a record of stock adjustments and their reasons. | Implemented in PR #9; manually tested |

Statuses reflect the merged source code and the manually reported test results in `docs/07-testing.md`. FR-14 covers manual updates and deductions from approved requests; broader audit reporting and export remain future enhancements.

## 3.5 Non-Functional Requirements

Non-functional requirements describe constraints and quality characteristics of the application.

| ID | Category | Requirement |
|---|---|---|
| NFR-01 | Security | Passwords must be stored using secure password hashing. |
| NFR-02 | Security | Administrative pages must require authenticated administrator access. |
| NFR-03 | Security | State-changing forms must be protected against Cross-Site Request Forgery (CSRF). |
| NFR-04 | Data Integrity | A blood request must not reduce inventory below zero. |
| NFR-05 | Reliability | Request approval and inventory deduction must be completed as one database transaction. |
| NFR-06 | Input Validation | Invalid, missing, and out-of-range input must be rejected with appropriate error messages. |
| NFR-07 | Maintainability | Source code should be organized into understandable modules. |
| NFR-08 | Configuration | Database credentials and local settings must be configurable without exposing private information in GitHub. |
| NFR-09 | Usability | Forms should provide understandable labels, feedback, and validation messages. |
| NFR-10 | Testability | Important workflows should have repeatable test cases with recorded results. |

The original application already used a database transaction for approving requests. During this semester, PR #8 added CSRF protection to administrator stock updates and request approval/cancellation, while PR #9 added stock adjustment history. NFR-03 is **partially satisfied** because other state-changing forms are not yet protected. Local configuration management (NFR-08), stronger password recovery, and comprehensive automated testing remain future work.

## 3.6 Requirements Validation and Acceptance Criteria

The following acceptance criteria will be used to evaluate important system functions.

### AC-01 — User Registration

- Given a new user provides valid registration information,
- When the registration form is submitted,
- Then the system should create the user account.

An existing email address must not be registered twice.

### AC-02 — Administrator Login

- Given an administrator provides valid credentials,
- When the login form is submitted,
- Then the system should allow access to the administrator dashboard.

Incorrect credentials must be rejected.

### AC-03 — Blood Request Submission

- Given an authenticated user enters valid patient information, blood group, units, and reason,
- When the request is submitted,
- Then a new request should be saved with Pending status.

### AC-04 — Blood Request Approval

- Given a pending request and sufficient blood stock,
- When an administrator approves the request,
- Then the request status should become Approved and the available stock should decrease by the requested number of units.

If sufficient stock is unavailable, the request must not be approved or deducted from inventory.

### AC-05 — Duplicate Approval Protection

- Given a blood request has already been approved,
- When an administrator attempts to approve the same request again,
- Then the system must reject the second approval without deducting additional stock.

### AC-06 — Blood Stock Validation

- Given an administrator enters a negative or missing stock quantity,
- When the stock update form is submitted,
- Then the application must reject the invalid value.

## 3.7 System Boundaries and Assumptions

Our system currently focuses on administrative record management and blood request processing.

The application does not provide automated medical eligibility assessment, blood compatibility verification, or clinical transfusion decisions.

Registering a donor is not the same as recording medically verified blood inventory.

For this academic project, the database contains application records and inventory quantities rather than a complete clinical blood supply chain.

## 3.8 Requirements Management

Our team will manage requirement changes through GitHub.

When a new requirement or improvement is proposed, we will:

1. Identify the problem or stakeholder need.
2. Update the requirement description.
3. Review how the change affects existing modules.
4. Implement the change on a dedicated branch.
5. Test the implementation against the acceptance criteria.
6. Review and merge the Pull Request.
7. Update the relevant documentation.

This process supports traceability between requirements, development activities, and testing.

## 3.9 Conclusion

Requirements Engineering helps our team understand what the Blood Bank Management System must provide and which quality constraints need attention.

By documenting user stories, functional requirements, non-functional requirements, and acceptance criteria, we establish a foundation for system modeling, implementation, testing, and maintenance.

These requirements will guide the next development increments and will be updated when necessary to reflect verified changes.