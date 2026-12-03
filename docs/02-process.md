# 2. Software Process & Agile Methodology

**Project:** Blood Bank Management System  
**Course:** Software Engineering  
**Responsible Member:** Diwash Shrestha  
**Development Approach:** Incremental Development

## 2.1 Introduction

The Blood Bank Management System was originally developed as a Web Programming course project using PHP, MySQL, HTML, CSS, and JavaScript.

For our Software Engineering course, our objective is to improve the existing application through a more organized development process. Instead of developing a completely new system, we are focusing on requirements analysis, system design, code improvements, testing, documentation, and team collaboration.

Our development approach is based on incremental development, supported by Git and GitHub for version control and collaboration.

## 2.2 Software Process Model

### Incremental Development Model

We selected the **Incremental Development Model** because our Blood Bank Management System already contains several working modules, including user authentication, donor management, receiver management, blood stock management, and blood request processing.

Rather than rewriting the application, we plan to improve individual modules in small increments.

Each increment follows four main software process activities:

1. **Specification:** Identify requirements and determine which feature or problem needs attention.
2. **Development:** Design and implement the required improvement.
3. **Validation:** Test whether the change behaves correctly.
4. **Evolution:** Review feedback and improve the application further.

This approach allows our team to work on different parts of the application while maintaining an existing codebase.

### Development Increments and Current Status

| Increment | Development Activity | Status |
|---|---|---|
| 1 | Review the existing system and create baseline documentation | Completed |
| 2 | Requirements analysis, UML modeling, and architecture | Completed |
| 3 | Improve authentication and application security | Planned |
| 4 | Improve blood request and stock management | Partially completed |
| 5 | Execute manual tests and investigate defects | Completed |
| 6 | Finalize documentation and maintenance planning | Completed |

Increment 4 includes the stock input validation improvement and verification of blood request processing. Further stock auditing and security improvements remain planned.

The completed testing work included 13 manual test cases. TC-12 was investigated and passed on retesting.


## 2.3 Agile Development Practices

Our team follows a lightweight Agile-inspired workflow. We focus on making manageable improvements, reviewing changes, and maintaining communication among team members.

### Small and Incremental Changes

Instead of introducing multiple major changes at once, we divide development work into smaller tasks.

For example, a blood stock validation improvement can be developed and committed separately from authentication or request processing improvements.

This makes changes easier to understand, test, and review.

### User Stories

We plan to use user stories to describe important system requirements from the user's perspective.

Examples include:

- **US-01:** As a registered user, I want to submit a blood request so that I can request blood when needed.
- **US-02:** As an administrator, I want to review blood requests so that I can approve or reject them appropriately.
- **US-03:** As an administrator, I want to monitor blood stock so that I can identify available blood units.

These user stories will be reviewed and expanded in the Requirements Engineering section.

### Frequent Integration

Our intended workflow is to integrate completed improvements regularly using GitHub Pull Requests.

Each member works on an assigned task, commits the changes, pushes their branch, and opens a Pull Request.

After checking the changes, the team can merge them into the main branch.

We do not currently use a formal release schedule.

### Extreme Programming Practices

Extreme Programming (XP) includes practices such as pair programming, test-first development, continuous integration, and frequent feedback.

Our project has not yet established formal pair programming or Test-Driven Development (TDD).

We plan to use practical testing and peer reviews where appropriate. We will document any additional practices only after they are actually implemented.

## 2.4 Team Organization and Responsibilities

Our project consists of four members, with roles based on the Software Engineering project documentation template.

| Team Member | Assigned Role | Main Responsibility |
|---|---|---|
| Abishek Karki | Product Owner / Analyst | Requirements analysis, stakeholders, user stories, and admin security |
| Diwash Shrestha | ScrumMaster / Developer | Development coordination, GitHub collaboration, and blood request improvements |
| Santosh Khadka | Lead Architect / Developer | UML diagrams, system architecture, database design, and blood stock improvements |
| Roshan Dhungel | QA Lead / Developer | Software testing, quality assurance, and maintenance documentation |

These responsibilities allow members to focus on their assigned areas while contributing to the overall application.

### Team Coordination

We organize the work by assigning responsibilities, discussing requirements, and tracking code changes through GitHub.

Our planned coordination process is:

1. Agree on the next development task.
2. Assign responsibility to a team member.
3. Create a dedicated GitHub branch.
4. Implement and test the change.
5. Open a Pull Request for review.
6. Merge the approved changes into the main branch.
7. Update the relevant project documentation.

Although we use roles similar to Scrum, we are not claiming to follow the complete Scrum framework or conduct formal daily standup meetings.

Our main development model remains incremental development.

## 2.5 Version Control and GitHub Collaboration

We use Git and GitHub to manage the project's source code and track development activities.

**Team Repository:**  
https://github.com/diwashshrestha-ops/BLOOD-BANK--MANAGEMENT--SYSTEM

GitHub Desktop is used to manage branches, commits, and synchronization with the remote repository.

Visual Studio Code is used for editing the application and documentation.

### Branching Strategy

The `main` branch contains the integrated version of the project.

We create separate branches for individual development tasks.

Examples:

- `docs/project-baseline`
- `docs/software-process`
- `feature/admin-security`
- `feature/request-security`
- `feature/stock-improvements`
- `feature/testing`

The feature branches are planned examples and will be created when the corresponding development work begins.

### Commit Management

Each meaningful change should have a clear commit message explaining its purpose.

Examples:

- `docs: record existing project baseline`
- `fix: reject missing blood stock quantities`
- `docs: document incremental development process`

This helps the team understand the project history and identify changes made during development.

### Pull Requests and Code Review

Pull Requests allow team members to compare their changes with the main branch before integration.

We intend to use Pull Requests to support code review, prevent accidental overwriting of changes, and maintain a record of development activities.

## 2.6 Development Activities Completed

The team completed the following activities using Git and GitHub.

### Stock Validation Improvement

On November 28, 2026, the team improved `stock/update_stock.php` to reject missing quantity inputs.

This change was recorded in commit `7ae2eb24`.

### Documentation and Pull Requests

| Pull Request | Completed Work |
|---|---|
| #1 | Project baseline |
| #2 | Software process and Agile methodology |
| #3 | Project vision and requirements engineering |
| #4 | UML system modeling and architectural design |
| #5 | Software testing and maintenance planning |
| #6 | Design, implementation, and software reuse |

All six Pull Requests were merged into the team's `main` branch.

### Manual Software Testing

The team executed 13 manual tests using Windows, XAMPP, and a local MySQL/MariaDB database.

The tests covered authentication, registration, donor management, stock validation, and blood request processing.

TC-12 initially required investigation because the expected feedback was not observed. During retesting, the correct error message appeared, and no duplicate stock deduction occurred.

All 13 planned tests passed on their latest execution.

The results are documented in `docs/07-testing.md`.

### Remaining Improvements

Security hardening, automated testing, and detailed stock adjustment history remain future work.

The completed work demonstrates incremental improvement, documentation, testing, and collaboration on an existing software project.

## 2.7 Advantages and Limitations

### Advantages

Incremental development is appropriate for our project because:

- The system already contains functioning modules.
- Different members can take responsibility for different tasks.
- Small improvements are easier to test and review.
- Existing functionality can be preserved while new improvements are introduced.
- GitHub provides a history of changes and team contributions.

### Limitations

Some challenges include:

- Different modules may depend on shared files or database structures.
- Concurrent changes may lead to Git merge conflicts.
- Integration testing is needed when changes affect multiple modules.
- Team members must coordinate shared requirements.
- Documentation must remain consistent with the actual implementation.

We plan to reduce these problems by using separate branches, coordinating changes, and testing improvements before merging.

## 2.8 Conclusion

The Incremental Development Model provides a suitable approach for improving our existing Blood Bank Management System.

By combining incremental development with GitHub-based collaboration, our team aims to develop a more secure, maintainable, and well-documented application.

As the project progresses, we will record the actual implementation changes, test results, and reviews to demonstrate how Software Engineering principles were applied in practice.