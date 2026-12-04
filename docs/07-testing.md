# 7. Software Testing & Validation

**Project:** Blood Bank Management System  
**Course:** Software Engineering  
**Responsible Member:** Roshan Dhungel  
**Tester:** Roshan Dhungel
**Related Chapter:** Chapter 8 — Software Testing

## 7.1 Introduction

Software testing helps us check whether the application works according to its requirements.

For our Blood Bank Management System, we tested user authentication, donor management, stock updates, and blood request processing. We later tested CSRF protection and stock adjustment history added during the Software Engineering work.

We will compare actual results with expected results and record any problems found during testing.

## 7.2 Testing Environment

The application is developed using:

- PHP
- MySQL/MariaDB
- Apache through XAMPP
- Google Chrome or another web browser
- Windows
- Visual Studio Code

Manual testing was performed locally on Windows using XAMPP,
PHP, MySQL/MariaDB, and Google Chrome.

The tests used the existing local development database named
bloodbank_new. Fictional test data was used where applicable.
## 7.3 Testing Approach

We performed manual functional, input validation, integration, and selected security-focused negative testing.

**Functional Testing:** Check whether individual features behave according to their requirements.

**Input Validation Testing:** Check how the application handles invalid or missing inputs.

**Integration Testing:** Check whether connected operations work together, particularly blood request approval and inventory deduction.

We will record actual execution results after testing. We have not yet established formal Test-Driven Development or an automated test suite.

## 7.4 Initial Test Cases

| Test ID | Feature | Test Scenario | Expected Result | Status |
|---|---|---|---|---|
| TC-01 | Admin Login | Enter correct credentials | Administrator can log in | Pass |
| TC-02 | Admin Login | Enter incorrect password | Login is rejected | Pass |
| TC-03 | Authentication | Access protected page without login | Redirect to login page | Pass |
| TC-04 | Registration | Submit valid user information | Account is created | Pass |
| TC-05 | Registration | Register using an existing email | Duplicate email is rejected | Pass |
| TC-06 | Donor Management | Add valid donor information | Donor record is saved | Pass |
| TC-07 | Stock Management | Enter a negative quantity | Update is rejected | Pass |
| TC-08 | Stock Management | Submit a missing quantity | Update is rejected | Pass |
| TC-09 | Blood Request | Submit a valid blood request | Request is saved as Pending | Pass |
| TC-10 | Blood Approval | Approve a request with sufficient stock | Status becomes Approved and stock decreases | Pass |
| TC-11 | Blood Approval | Approve a request without sufficient stock | Approval is rejected and stock remains unchanged | Pass |
| TC-12 | Blood Approval | Attempt to approve the same request twice | Second approval is rejected without another deduction | Pass |
| TC-13 | Blood Request | Cancel a pending request | Status becomes Cancelled | Pass |
## 7.5 Test Execution

Each test will be executed on the local application.

For each test, we will record:

- Test ID
- Date
- Tester
- Input or action performed
- Expected result
- Actual result
- Pass or Fail status
- Screenshot or other evidence where appropriate

Only executed tests are marked Pass or Fail. New feature tests are recorded separately to preserve the original 13-case test history.
### 7.5.1 Administrator Authentication Test Results

**Test Date:** December 1, 2026
**Testing Type:** Manual Functional Testing
**Tester:** Roshan
**Environment:** Windows, XAMPP, PHP, MySQL, Google Chrome
**Database:** bloodbank_new (local development database)

The first three test cases were executed on the local
Blood Bank Management System.

| Test ID | Expected Result | Actual Result | Status |
|---|---|---|---|
| TC-01 | Valid admin login opens the dashboard | Login successful; dashboard accessible | Pass |
| TC-02 | Incorrect password is rejected | Invalid login rejected | Pass |
| TC-03 | Unauthenticated dashboard access is denied | Redirected to admin login page | Pass |

### Interim Test Summary (TC-01 to TC-03)

- Total test cases defined: 13
- Test cases executed: 3
- Passed: 3
- Failed: 0
- Blocked: 0
- Not yet executed: 10

### Observations

All three authentication test cases passed.

The administrator could log in using valid credentials.
An invalid password was rejected.
Attempting to access the dashboard without authentication
resulted in redirection to the login page.

No unexpected behavior was reported during these tests.

These results are based on manual testing.
An automated authentication test suite has not yet
been implemented.
### 7.5.2 User Registration Test Results

**Test Date:** December 1, 2026
**Testing Type:** Manual Functional Testing
**Database:** bloodbank_new

| Test ID | Expected Result | Actual Result | Status |
|---|---|---|---|
| TC-04 | Valid registration creates an account | Account created successfully | Pass |
| TC-05 | Duplicate email is rejected | Duplicate registration was rejected | Pass |

Both registration tests passed without unexpected behavior.

### 7.5.3 Donor Management Test Results

**Test Date:** December 1, 2026
**Testing Type:** Manual Functional Testing
**Database:** bloodbank_new

| Test ID | Expected Result | Actual Result | Status |
|---|---|---|---|
| TC-06 | Valid donor information is saved | Donor record saved successfully | Pass |

The Add Donor feature was tested using fictional data.

The donor record was successfully created, and no
unexpected behavior was reported.

### 7.5.4 Interim Testing Summary (TC-01 to TC-06)
- Total test cases: 13
- Executed: 6
- Passed: 6
- Failed: 0
- Blocked: 0
- Not yet executed: 7

The completed tests cover authentication, access control,
user registration, and donor management.

The remaining tests cover stock validation and blood
request processing.
### 7.5.5 Blood Stock Validation Test Results

**Test Date:** December 2, 2026  
**Testing Type:** Manual Validation Testing  
**Database:** bloodbank_new  
**Blood Group Tested:** A-

| Test ID | Test Input | Actual Result | Status |
|---|---|---|---|
| TC-07 | Negative quantity (-5) | Browser displayed a validation warning and blocked submission | Pass |
| TC-08 | Empty quantity | PHP displayed "Units must be zero or a positive number." | Pass |

#### Observations

Both invalid inputs were rejected.

TC-07 confirmed browser-side validation of negative stock quantities. Server-side rejection of negative quantities was not directly tested.

TC-08 confirmed PHP server-side validation of an empty quantity.

The existing stock quantity remained unchanged after both tests.

Screenshots were captured as testing evidence.

### Interim Testing Summary (TC-01 to TC-08)
- Total test cases: 13
- Executed: 8
- Passed: 8
- Failed: 0
- Blocked: 0
- Remaining: 5
### 7.5.6 Blood Request Processing Test Results

**Test Date:** December 2, 2026  
**Testing Type:** Manual Functional and Integration Testing  
**Database:** bloodbank_new

| Test ID | Expected Result | Actual Result | Status |
|---|---|---|---|
| TC-09 | Valid request is saved as Pending | Request successfully submitted with Pending status | Pass |
| TC-10 | Approval deducts stock once | Request approved and stock decreased | Pass |
| TC-11 | Insufficient stock prevents approval | Approval rejected and stock unchanged | Pass |
| TC-12 | Second approval is rejected without another stock deduction | Request displayed as Approved and stock remained unchanged; expected error message was not observed | Fail - feedback requires investigation |
| TC-13 | Pending request can be cancelled | Request status changed to Cancelled | Pass |

#### TC-12 Observation

The same blood request was opened in two browser tabs. The first approval succeeded. When the approval action was attempted from the second tab, the request displayed as Approved, and the blood stock quantity remained unchanged.

The expected error message, "Pending request not found.", was not observed.

The stock-integrity check passed. However, the tester reported the overall test as Fail because the expected feedback was not seen. Further investigation is required to confirm whether the second approval request reached the server and whether its error message was displayed or consumed.

#### Defect Investigation: D-01

- **Title:** Duplicate approval feedback not observed
- **Related Test:** TC-12
- **Affected Area:** Blood request approval and feedback display
- **Severity:** Low, provisionally, because no additional stock deduction was observed
- **Status at initial execution:** Open for investigation
- **Final status:** Closed after successful retest (see Section 7.5.8)
- **Suggested Action:** Repeat the two-tab test and verify the server response and displayed feedback before changing code

### 7.5.7 Final Manual Testing Summary (Initial Run)

- Total test cases: 13
- Executed: 13
- Passed: 12
- Failed or requiring investigation: 1
- Blocked: 0
- Not executed: 0

All planned manual test cases were executed. Twelve met their reported expectations. TC-12 requires further investigation of the user-visible response, although the second attempt did not reduce stock again.
The application has not yet undergone comprehensive automated or production security testing.
### 7.5.8 TC-12 Retesting and Final Results

**Test Date:** December 2, 2026  
**Test Type:** Manual Regression Testing  
**Related Investigation:** D-01

The duplicate approval test was repeated using two browser tabs.

During the first approval, the request status changed to Approved and the stock quantity decreased once.

During the second approval attempt, the application displayed "Pending request not found." The request remained Approved and no additional stock was deducted.

**Retest Result:** Pass

#### Investigation D-01 — Final Status

- Initial observation: Expected feedback was not seen.
- Retest observation: Expected feedback displayed correctly.
- Final status: Closed after successful retest; original observation not reproduced.
- Code changes: None required based on this retest.

The request remaining Approved is expected behavior because the first approval was successful.

### 7.5.9 Final Testing Summary (After Retest)

- Total test cases: 13
- Executed: 13
- Passed on latest verification: 13
- Failed on latest verification: 0
- Blocked: 0
- Initial TC-12 result: Fail (feedback not observed)
- TC-12 retest result: Pass

All 13 planned manual test cases passed in their latest execution. This does not establish production readiness or replace automated and security testing.

### 7.5.10 CSRF Protection Checks (PR #8)

**Test Date:** December 3, 2026  
**Type:** Manual functional and security-focused testing  
**Environment:** Windows, XAMPP, PHP, MySQL/MariaDB, browser  
**Code Change:** [PR #8 — CSRF Protection](https://github.com/diwashshrestha-ops/BLOOD-BANK--MANAGEMENT--SYSTEM/pull/8)

| Test ID | Scenario | Actual Result | Status |
|---|---|---|---|
| CSRF-01 | Submit stock update with valid form | Stock updated | Pass |
| CSRF-02 | Submit stock update with invalid CSRF token | Request rejected; stock unchanged | Pass |
| CSRF-03 | Approve eligible request with valid token | Request approved | Pass |
| CSRF-04 | Attempt approval with invalid CSRF token | Rejected; request and stock unchanged | Pass |
| CSRF-05 | Cancel pending request with valid token | Request cancelled | Pass |
| CSRF-06 | Attempt cancellation with invalid CSRF token | Rejected; request unchanged | Pass |

**Results:** 6 checks passed, 0 failed. Other state-changing forms were not covered by this change.

### 7.5.11 Blood Stock Adjustment History Checks (PR #9)

**Test Date:** December 4, 2026  
**Type:** Manual functional, integration, and negative testing  
**Environment:** Windows, XAMPP, PHP, MySQL/MariaDB, browser  
**Code Change:** [PR #9 — Blood Stock Adjustment History](https://github.com/diwashshrestha-ops/BLOOD-BANK--MANAGEMENT--SYSTEM/pull/9)

| Test ID | Scenario | Actual Result | Status |
|---|---|---|---|
| SA-01 | Manually adjust stock with a reason | Stock changed and history recorded | Pass |
| SA-02 | Approve eligible request | Stock deduction recorded in history | Pass |
| SA-03 | Submit invalid CSRF token | No stock change or history row | Pass |
| SA-04 | Submit missing adjustment reason | Update rejected; stock/history unchanged | Pass |
| SA-05 | Approve with insufficient stock | Approval rejected; no stock/history change | Pass |
| SA-06 | Approve same request twice | No second deduction or duplicate history row | Pass |

**Results:** 6 checks passed, 0 failed. Testing used the newly created `stock_adjustments` table in the existing local development database.

### 7.5.12 Current Manual Testing Summary

| Testing Round | Pass | Fail (Latest Verification) |
|---|---:|---:|
| Original tests (TC-01–TC-13) | 13 | 0 |
| CSRF protection (CSRF-01–CSRF-06) | 6 | 0 |
| Stock history (SA-01–SA-06) | 6 | 0 |
| **Total reported checks** | **25** | **0** |

Several tests cover similar workflows and should not be treated as independent test coverage. TC-12 initially failed because expected feedback was not observed; its retest passed. No automated test suite or production-grade security assessment was performed.

## 7.6 Defect Tracking

If a test fails, we will record:

1. The problem and steps needed to reproduce it.
2. The affected PHP file or module.
3. The expected and actual behavior.
4. The proposed correction.
5. The GitHub commit or Pull Request containing the fix.
6. The result of testing the corrected version.

## 7.7 Code Review and Quality Management

We use GitHub branches and Pull Requests to manage changes. CSRF protection and stock history were merged separately in PR #8 and PR #9.

For future changes, we plan to ask another team member to review the code before merging it into the main branch.

Reviewers should check whether the change matches the requirements, avoids unnecessary modifications, and has been tested.

We will record completed reviews as evidence rather than claiming formal inspections or automated CI/CD that have not been performed.

## 7.8 Conclusion

The original 13 manual functional tests passed on their latest execution; TC-12 initially required investigation and passed on retesting.

The team subsequently reported six passing CSRF checks and six passing stock adjustment history checks after the corresponding improvements were implemented. Across these three rounds, 25 manually recorded checks passed on their latest verification.

These results support the tested workflows in the local development environment. The project still requires broader security review and automated testing before any use outside its educational demonstration setting.

