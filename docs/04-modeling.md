# 4. System Modeling

**Project:** Blood Bank Management System  
**Course:** Software Engineering  
**Responsible Member:** Santosh Khadka  
**Related Chapter:** Chapter 5 - System Modeling

## 4.1 Introduction

System modeling helps us understand the structure and
behavior of a software application.

For our Blood Bank Management System, we use UML diagrams
to explain the main system entities and their relationships.

Our existing application uses PHP and MySQL. The diagrams
are based on the actual application modules and database.

## 4.2 System Boundaries

The Blood Bank Management System has two main user roles:

1. Administrator
2. Registered User

Administrators can manage donors, receivers, blood stock,
and blood requests.

Registered users can register, log in, submit blood requests,
and view their request history.

The application stores information in a MySQL database.

External medical laboratory testing, blood compatibility
checking, and clinical decision-making are outside the
current system boundaries.

## 4.3 UML Class Diagram

The following diagram represents the main data entities
used by our application.

```mermaid
classDiagram
    direction TB

    class Administrator {
        +int id
        +string username
        +string password
    }

    class RegisteredUser {
        +int id
        +string name
        +string email
        +string phone
        +string password
    }

    class Donor {
        +int id
        +string name
        +string contact
        +date donate_date
        +string blood_group
    }

    class Receiver {
        +int id
        +string name
        +string contact
        +date receive_date
        +string blood_group
    }

    class BloodStock {
        +int id
        +string blood_group
        +int units
    }

    class BloodRequest {
        +int id
        +int user_id
        +string patient_name
        +string blood_group
        +int units
        +string reason
        +string status
    }

    RegisteredUser "1" --> "0..*" BloodRequest : submits
    Administrator ..> Donor : manages
    Administrator ..> Receiver : manages
    Administrator ..> BloodStock : updates
    Administrator ..> BloodRequest : reviews
    BloodRequest ..> BloodStock : uses matching group
```

## 4.4 Explanation of the Class Diagram

### Administrator

The Administrator manages donor records, receiver records,
blood stock, and blood requests.

### RegisteredUser

A registered user can access their account and submit
blood requests.

One registered user can submit multiple blood requests.

### Donor

The Donor entity stores information such as the donor's
name, contact information, blood group, and donation date.

### Receiver

The Receiver entity stores receiver information, including
the name, contact, blood group, and receiving date.

### BloodStock

The BloodStock entity represents the recorded number
of available units for each blood group.

### BloodRequest

The BloodRequest entity stores patient information,
blood group, requested units, reason, and request status.

Each blood request belongs to one registered user.

## 4.5 Relationship Between UML and Database

The diagram is a conceptual representation of the
application's data entities.

The existing PHP application mainly uses procedural code,
so these UML classes do not represent implemented PHP
object-oriented classes.

The database contains six main tables:

- admin
- users
- donors
- receivers
- blood_stock
- blood_requests

The blood_requests table has a foreign key referencing
users.id.

Other relationships shown in the diagram represent
application operations rather than database foreign keys.

## 4.6 UML Sequence Diagram — Blood Request Approval

This sequence diagram explains how an administrator
approves a pending blood request.

The approval process is implemented in
`requests/approve_request.php`.

```mermaid
sequenceDiagram
    actor Admin as Administrator
    participant Page as Admin Requests Page
    participant PHP as approve_request.php
    participant DB as MySQL Database

    Admin->>Page: Click Approve
    Page->>PHP: POST request ID
    PHP->>DB: Begin transaction
    PHP->>DB: Lock pending request
    DB-->>PHP: Request record

    alt No pending request
        PHP->>DB: Roll back transaction
        PHP-->>Admin: Display error
    else Pending request exists
        PHP->>DB: Lock matching blood stock
        DB-->>PHP: Available units

        alt Insufficient stock
            PHP->>DB: Roll back transaction
            PHP-->>Admin: Display error
        else Sufficient stock
            PHP->>DB: Deduct requested units
            PHP->>DB: Set status to Approved
            PHP->>DB: Commit transaction
            PHP-->>Admin: Display success
        end
    end
```

### Explanation

1. The administrator selects a pending request.
2. The application receives the request ID.
3. A database transaction begins.
4. The pending request and matching stock are locked.
5. The system checks whether sufficient stock exists.
6. If stock is sufficient, inventory is reduced and
   the request status changes to Approved.
7. Both database changes are committed together.
8. If approval fails, the transaction is rolled back.

This process helps maintain inventory consistency
and prevents the same request from being approved twice.

## 4.7 System Context Diagram

The System Context Diagram shows the boundary of our
Blood Bank Management System and its interactions with
external users.

The system has two main actors:

1. Registered User
2. Administrator

```mermaid
flowchart TB
    U["Registered User"]
    A["Administrator"]
    S["Blood Bank Management System"]

    U -->|"Register and login"| S
    U -->|"Submit blood requests"| S
    U -->|"View request history"| S
    S -->|"Account and request feedback"| U

    A -->|"Administrator login"| S
    A -->|"Manage donors and receivers"| S
    A -->|"Manage blood stock"| S
    A -->|"Approve or cancel requests"| S
    S -->|"Records, stock and request results"| A
```

### Explanation

**Registered User**

Registered users can create accounts, log in,
submit blood requests, and view their request history.

**Administrator**

Administrators can manage donor records, receiver
records, blood stock, and blood requests.

They can approve or cancel pending requests.

**Blood Bank Management System**

The application processes requests from users and
administrators and stores the relevant information
in a MySQL database.

### System Boundary

The context diagram represents the complete Blood
Bank Management System as one application.

The MySQL database is an internal component of the
system rather than an external actor.

Medical testing, blood compatibility checking,
and clinical transfusion decisions are outside
the scope of this academic project.

## 4.8 Remaining Model

The Database Entity Relationship Diagram will be added
to show the structure of the six database tables.