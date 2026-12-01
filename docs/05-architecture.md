# 5. Architectural Design

**Project:** Blood Bank Management System  
**Course:** Software Engineering  
**Responsible Member:** Santosh Khadka  
**Related Chapter:** Chapter 6 — Architectural Design

## 5.1 Introduction

Software architecture explains how the major parts of a system are organized and how they communicate.

Our Blood Bank Management System is developed using PHP, MySQL, HTML, CSS, and JavaScript.

The application follows a client-server approach. Users access the application through a web browser, PHP processes their requests, and MySQL stores the application data.

For this project, we describe the existing architecture using four views: Logical, Process, Development, and Physical.

## 5.2 Architectural Pattern

### Client-Server Architecture

The main architectural pattern used in our system is client-server.

The client is the web browser. The server runs Apache and the PHP application and communicates with the database.

```mermaid
flowchart TB
    B["Web Browser<br/>HTML, CSS, JavaScript"]
    P["Apache + PHP Application<br/>Authentication, Records, Requests"]
    D[("MySQL / MariaDB<br/>Database")]

    B <-->|"HTTP Requests and Responses"| P
    P <-->|"SQL Queries"| D
```

### Why We Use This Architecture

Client-server architecture is suitable for our project because:

- Users can access the application through a browser.
- Application logic is handled on the server.
- Data is stored centrally in MySQL.
- Different users can access the same application.
- Server-side authentication controls access to protected pages.

Our application also separates some responsibilities into folders and shared PHP files.

However, we do not claim that the existing code implements a complete Model-View-Controller (MVC) framework or a strictly enforced layered architecture.

Many PHP pages contain both application logic and HTML presentation code.

## 5.3 Logical View

The Logical View describes the main functional parts of the application.

The major parts are:

1. Authentication and user accounts
2. Donor management
3. Receiver management
4. Blood stock management
5. Blood request management
6. Database access

```mermaid
flowchart TB
    S["Blood Bank Management System"]

    S --> A["Authentication and Accounts"]
    S --> D["Donor Management"]
    S --> R["Receiver Management"]
    S --> I["Blood Stock Management"]
    S --> Q["Blood Request Management"]

    A --> DB[("MySQL Database")]
    D --> DB
    R --> DB
    I --> DB
    Q --> DB
```

### Logical Components

**Authentication and Accounts**

Handles administrator and registered-user login, registration, sessions, and account information.

**Donor Management**

Provides functions for adding, viewing, editing, and deleting donor records.

**Receiver Management**

Provides functions for managing receiver information.

**Blood Stock Management**

Displays and updates recorded blood units for different blood groups.

**Blood Request Management**

Allows users to submit requests and administrators to approve or cancel pending requests.

**Database Access**

Connects the PHP application to MySQL and provides persistent data storage.

## 5.4 Process View

The Process View describes what happens when the system is running.

In our local development environment, Apache receives browser requests, PHP processes them, and MySQL executes database queries.

### Example: Blood Request Approval

1. An administrator logs into the system.
2. The administrator opens the blood request management page.
3. The administrator selects a pending request and clicks Approve.
4. The browser sends a POST request to `requests/approve_request.php`.
5. PHP checks the administrator session and validates the request ID.
6. The application starts a database transaction.
7. The request and matching blood stock records are locked.
8. The system checks whether sufficient stock is available.
9. If sufficient stock exists, PHP updates inventory and the request status.
10. The database transaction is committed.
11. The administrator receives a success message.

If approval fails, the transaction is rolled back and an error message is displayed.

The sequence diagram for this workflow is included in `docs/04-modeling.md`.

### Process Characteristics

The current application uses PHP sessions to maintain authenticated users.

PHP communicates with MySQL through MySQLi functions.

Database transactions are used in the blood request approval workflow to help maintain inventory consistency.

The project does not currently use a separate background worker, message queue, or microservice architecture.

## 5.5 Development View

The Development View explains how the source code is organized.

The existing application uses directories to group related PHP files by functionality.

```text
BLOOD-BANK--MANAGEMENT--SYSTEM/
|
|-- css/             User interface styling
|-- donor/           Donor management
|-- receiver/        Receiver management
|-- requests/        Blood request workflows
|-- stock/           Blood inventory management
|-- user/            User account functions
|-- password/        Password recovery
|-- qr/              QR information page
|-- includes/        Shared PHP configuration and helpers
|-- docs/            Software Engineering documentation
|
|-- index.php        Application entry point
|-- login.php        Administrator login
|-- dashboard.php    Administrator dashboard
|-- bloodbank.sql    Database schema and initial data
|-- README.md        Project information
```

### Shared Components

Important shared PHP files include:

| File | Responsibility |
|---|---|
| `includes/config.php` | Database settings, session initialization, and application base URL |
| `includes/db.php` | MySQL database connection |
| `includes/auth.php` | Administrator authentication guard |
| `includes/user_auth.php` | Registered-user authentication guard |
| `includes/functions.php` | Shared utility functions |
| `includes/header.php` | Shared administrator page layout |
| `includes/user_header.php` | Shared user page layout |

This organization makes it easier to locate individual modules.

However, some application responsibilities remain combined within PHP page files. Further separation of presentation, business logic, and database operations could improve maintainability.

## 5.6 Physical View

The Physical View describes the hardware and software environment where the application runs.

Our current development environment uses XAMPP on a Windows computer.

Apache, PHP, and MySQL/MariaDB run locally on the development machine.

The user accesses the application through a web browser.

```mermaid
flowchart TB
    subgraph PC["Local Development Computer — Windows"]
        B["Web Browser"]
        A["XAMPP — Apache and PHP"]
        D[("MySQL / MariaDB")]
        B <-->|"localhost HTTP"| A
        A <-->|"Local Database Connection"| D
    end
```

### Development Environment

| Component | Technology |
|---|---|
| Operating System | Windows |
| Web Server | Apache through XAMPP |
| Server-Side Language | PHP |
| Database | MySQL/MariaDB |
| Frontend | HTML, CSS, JavaScript |
| Code Editor | Visual Studio Code |
| Version Control | Git and GitHub |

The project is currently tested in a local development environment.

A production deployment would require a properly configured server, HTTPS, secure database credentials, backup procedures, access controls, and additional security testing.

We do not claim that a production deployment has been completed.

## 5.7 Architectural Decisions and Quality Attributes

### Maintainability

The use of separate functional directories and shared PHP files helps developers find and modify related code.

However, mixing database operations and presentation code within some pages can make future changes more difficult.

### Security

The application uses session-based access checks and password hashing.

Some security improvements remain necessary, including protection against CSRF, removal of exposed default credentials, and safer local configuration management.

### Data Integrity

The database includes primary keys, unique constraints, foreign keys, and quantity validation constraints.

The request approval workflow uses a transaction to update request status and inventory together.

### Reliability

Database transactions help prevent partially completed request approvals.

Additional automated tests and backup procedures would improve confidence in the system.

### Scalability

The current architecture is suitable for a small academic web application.

A larger deployment might require improved database management, monitoring, deployment configuration, and stronger separation of application responsibilities.

No performance or scalability benchmark has yet been completed.

## 5.8 Future Architectural Improvements

The following improvements are proposed:

1. Move machine-specific database settings into a local configuration file.
2. Strengthen CSRF protection for actions that modify data.
3. Separate more business logic from HTML presentation.
4. Add a stock movement history for inventory changes.
5. Improve automated testing of critical workflows.
6. Prepare secure deployment and database backup instructions.

These improvements are planned and should not be reported as completed until implemented and verified.

## 5.9 Conclusion

The Blood Bank Management System uses a client-server architecture supported by PHP and MySQL.

The Logical View explains the major functional components, the Process View describes runtime behavior, the Development View explains source-code organization, and the Physical View describes the local XAMPP environment.

Documenting these views helps our team understand the current application, identify architectural limitations, and plan future improvements.