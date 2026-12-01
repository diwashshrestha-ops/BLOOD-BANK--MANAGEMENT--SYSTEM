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

## 4.8 Database Entity Relationship Diagram

The Blood Bank Management System uses a MySQL database
to store users, administrators, donors, receivers,
blood inventory, and blood requests.

The database currently contains six main tables.

```mermaid
erDiagram
    USERS ||--o{ BLOOD_REQUESTS : submits

    ADMIN {
        int id PK
        string username UK
        string password
        datetime created_at
    }

    USERS {
        int id PK
        string name
        string email UK
        string phone
        string password
        datetime created_at
    }

    DONORS {
        int id PK
        string name
        string contact
        date donate_date
        string blood_group
        datetime created_at
    }

    RECEIVERS {
        int id PK
        string name
        string contact
        date receive_date
        string blood_group
        datetime created_at
    }

    BLOOD_STOCK {
        int id PK
        string blood_group UK
        int units
    }

    BLOOD_REQUESTS {
        int id PK
        int user_id FK
        string patient_name
        string blood_group
        int units
        string reason
        string status
        datetime created_at
    }
```

### Explanation of Database Tables

**1. Admin**

The admin table stores administrator account information
used for administrative authentication.

**2. Users**

The users table stores registered user information,
including names, emails, phone numbers, and password hashes.

**3. Donors**

The donors table stores donor information, including
names, contact details, donation dates, and blood groups.

**4. Receivers**

The receivers table stores receiver information,
including contact details, receiving dates, and blood groups.

**5. Blood Stock**

The blood_stock table stores the recorded number
of available units for each blood group.

Each blood group has one stock record.

**6. Blood Requests**

The blood_requests table stores requests submitted
by registered users.

Each request contains a patient name, blood group,
number of units, reason, status, and creation date.

### Database Relationships

The main foreign-key relationship is:

blood_requests.user_id references users.id

This creates a one-to-many relationship:

- One user can submit multiple blood requests.
- Each blood request belongs to one registered user.

The foreign key uses ON DELETE CASCADE in the existing
database schema.

The other tables do not have declared foreign-key
relationships.

Blood requests are matched with inventory records
using the blood_group value in application logic.

### Database Constraints

The existing database uses several constraints:

- Primary keys uniquely identify records.
- User email addresses must be unique.
- Administrator usernames must be unique.
- Blood stock records have unique blood groups.
- Stock quantities cannot be negative.
- Blood request quantities must be between 1 and 10.
- Request status can be Pending, Approved, or Cancelled.

The diagram shows the main attributes for readability.
The actual database also contains password-recovery
questions and hashed answers.

## 4.9 System Modeling Summary

We created the following models for our existing
Blood Bank Management System:

1. Conceptual UML Class Diagram
2. UML Sequence Diagram for Blood Request Approval
3. System Context Diagram
4. Database Entity Relationship Diagram

The models represent the existing application's
structure, interactions, and database organization.

They will support our architectural design,
software implementation, and testing activities.