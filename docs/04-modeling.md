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

## 4.6 Next Models

The following models will be added to this document:

- UML Sequence Diagram for blood request approval
- System Context Diagram
- Database Entity Relationship Diagram

These models will explain the system's behavior,
interactions, and database structure.