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
| 3 | Add selected administrator-action CSRF protection | Completed for selected actions (PR #8); other forms remain |
| 4 | Improve stock validation and add stock adjustment history | Completed (validation fix and PR #9) |
| 5 | Execute manual tests and investigate defects | Completed |
| 6 | Finalize documentation and maintenance planning | Completed |

Increment 4 includes the missing-quantity validation fix (commit `7ae2eb24`) and the new stock-adjustment audit trail (PR #9). Increment 3 added CSRF token checks to administrator stock updates and request approval/cancellation (PR #8), but other forms are not yet protected.

The team recorded 13 original functional checks, six CSRF checks, and six stock-history checks (25 recorded passes on the latest verification, with some overlapping workflows). TC-12 initially required investigation and passed on retesting. Final documentation was synchronized in PR #10.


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

Examples from the merged project work:

- `docs/project-baseline`
- `docs/software-process`
- `feature/csrf-protection`
- `feature/stock-adjustment-history`
- `docs/final-feature-update`

Each branch separated one documentation or functional improvement before it was merged into `main`.

### Commit Management

Each meaningful change should have a clear commit message explaining its purpose.

Examples:

- `docs: record existing project baseline`
- `fix: reject missing blood stock quantities`
- `docs: document incremental development process`

This helps the team understand the project history and identify changes made during development.

### Pull Requests and Code Review

Pull Requests allow team members to compare their changes with the main branch before integration.

As of December 5, 2026, eleven PRs (#1–#11) had been merged into `main`. The repository history shows changed files and merge events; a separate formal automated review pipeline was not established. This report-preparation update, when merged, will appear as a later PR.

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
| #7 | Finalize Software Engineering documentation and README |
| #8 | CSRF protection for selected administrator actions |
| #9 | Blood stock adjustment history and database migration |
| #10 | Update testing and maintenance documentation after new features |
| #11 | Align process, implementation, README and UML/database models with implemented features |

PRs #1 through #11 were merged into `main` by December 5, 2026. Nine PRs covered documentation; PRs #8 and #9 introduced the two substantive code improvements. Later report-preparation changes should be tracked separately.

### Manual Software Testing

Testing used a local Windows/XAMPP installation with MySQL/MariaDB. The team recorded:

- 13 original functionality checks, all passing on their latest execution after retesting TC-12.
- 6 checks of selected administrator-action CSRF protection.
- 6 checks of stock adjustment history, including four negative tests.

That is **25 passing check results across three rounds**. Several scenarios overlap, and no automated regression suite was implemented. The full results are recorded in `docs/07-testing.md`.

### Remaining Improvements

The project still needs broader CSRF coverage, stronger password recovery, removal of exposed demo administrator credentials, automated testing, and improved deployment safeguards. Stock adjustment history is already implemented; further reporting or export functions would be a future enhancement.

This semester's contribution demonstrates incremental code improvements, testing, modeling, documentation, and version control on an existing application.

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

By combining incremental changes, GitHub branches, manually tested security improvements, stock history, and project documentation, the team improved the existing application without rebuilding it.

As the project progresses, we will record the actual implementation changes, test results, and reviews to demonstrate how Software Engineering principles were applied in practice.