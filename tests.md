# Testing and Verification — Revisit

## 1. Testing Objective

The objective of testing is to verify that Revisit satisfies the functional requirements of the visitor photo slideshow assignment, including photograph uploads, automatic display, returning visitor recognition, replay functionality, security and consent management.

The testing approach combines PHP syntax validation, source code inspection and manual integration testing.

## 2. Testing Environment

| Component | Environment |
|---|---|
| Operating System | Windows |
| Local Server | XAMPP |
| Web Server | Apache |
| Backend | PHP 8+ |
| Database | MySQL / MariaDB |
| Database Management | phpMyAdmin |
| Browser | Brave |
| Development Tool | Visual Studio Code |
| Version Control | Git and GitHub |
| Application URL | http://localhost/revisit/ |
| Slideshow URL | http://localhost/revisit/display.php |

## 3. PHP Syntax Testing

The following PHP syntax checks were recorded using PHP 8.4 CLI during the initial build and studio edition development.

| Test ID | File | Result |
|---|---|---|
| ST01 | admin.php | PASS |
| ST02 | common.php | PASS |
| ST03 | config.example.php | PASS |
| ST04 | display.php | PASS |
| ST05 | feed.php | PASS |
| ST06 | index.php | PASS |
| ST07 | photo.php | PASS |
| ST08 | memory.php | Requires final syntax verification |

The previously recorded syntax results apply to the versions tested at that time. The latest modified files should be checked again before final deployment.

## 4. Manual Functional Testing

| Test ID | Test Scenario | Expected Result | Recorded Result |
|---|---|---|---|
| FT01 | Open application on localhost | Visitor homepage loads successfully | PASS |
| FT02 | Enter visitor name | Name is accepted and associated with photographs | PASS |
| FT03 | Upload multiple valid photographs | Photographs are accepted and stored | PASS |
| FT04 | Open slideshow display | Uploaded photographs appear on the display | PASS |
| FT05 | Observe automatic slideshow | Photographs change automatically | PASS |
| FT06 | Measure slideshow duration | Each photograph displays for approximately five seconds | Exact duration not measured |
| FT07 | Return using the same browser | Existing visitor is recognised | PASS |
| FT08 | View returning visitor gallery | Previously uploaded photographs appear | PASS |
| FT09 | Select Replay All Memories with consent | Saved photographs are queued and displayed | Requires separate confirmation |
| FT10 | Upload new photographs as a returning visitor | New and previous photographs are queued | User checklist indicates completion |
| FT11 | Verify redesigned interface | Updated colourful interface renders correctly | PASS |
| FT12 | Preview selected photographs | Selected photographs appear before submission | PASS |

## 5. Input Validation and Security Testing

| Test ID | Test Scenario | Expected Result | Recorded Result |
|---|---|---|---|
| VT01 | Upload a text file renamed as an image | Invalid file is rejected | User checklist indicates completion |
| VT02 | Upload a photograph larger than 5 MiB | Upload is rejected | Pending |
| VT03 | Submit without a visitor name | Request is rejected | Not separately verified |
| VT04 | Submit without consent | Request is rejected | Not separately verified |
| VT05 | Upload more than five photographs | Request is rejected | Not separately verified |
| VT06 | Upload an unsupported image format | Request is rejected | Not separately verified |
| VT07 | Submit an invalid CSRF token | Request is rejected | Source code reviewed; runtime test pending |
| VT08 | Access another visitor's gallery image | Unauthorised gallery access is rejected | Pending |

## 6. Database and Integration Testing

| Test ID | Test Scenario | Expected Result | Recorded Result |
|---|---|---|---|
| DB01 | Import schema.sql | All required tables are created | PASS |
| DB02 | Connect PHP application to MySQL | Application connects successfully | PASS |
| DB03 | Store uploaded photographs | Photographs are stored and retrievable | PASS |
| DB04 | Retrieve previously uploaded photographs | Existing visitor photographs are retrieved | PASS |
| DB05 | Upload from two browsers simultaneously | Queue entries are processed without loss | Requires dedicated concurrency verification |
| DB06 | Withdraw visitor consent | Associated photographs and queue entries are removed | User checklist indicates completion |
| DB07 | Administrator removes a photograph | Removed photograph no longer appears | Pending |
| DB08 | Simulate database connection failure | Application handles failure without exposing sensitive details | Pending |

## 7. User Interface Testing

| Test ID | Test Scenario | Recorded Result |
|---|---|---|
| UI01 | Visitor homepage renders correctly | PASS |
| UI02 | Photograph selection interface displays | PASS |
| UI03 | Photograph previews display | PASS |
| UI04 | Updated colourful SaaS theme renders | PASS |
| UI05 | Memories gallery displays saved photographs | PASS |
| UI06 | Manual replay button is visible | PASS |
| UI07 | Consent controls are visible | PASS |
| UI08 | Slideshow displays uploaded photographs | PASS |
| UI09 | Mobile responsiveness across different devices | Pending |

## 8. Defects Identified and Corrections

### Defect 1 — Database Error Handling

The initial error handler could attempt another database connection while handling a database failure.

**Correction:** Protected rollback handling using exception handling.

**Verification:** Source code review completed. Dedicated database failure testing remains pending.

### Defect 2 — Duplicate Slideshow Queue Entries

The initial replay query could include newly uploaded photographs twice.

**Correction:** Restricted the replay query to previously stored photographs.

A singleton queue lock was also introduced to coordinate concurrent queue-writing transactions.

**Verification:** Source code reviewed. Dedicated concurrency testing remains pending.

### Defect 3 — Stylesheet Mismatch

The first interface upgrade displayed new page elements with the previous colour theme.

**Correction:** Incorporated the revised stylesheet into the visitor homepage and aligned the shared visual theme.

**Verification:** PASS — subsequent browser screenshots confirmed the updated interface.

### Enhancement — Returning Visitor Replay Controls

The initial interface automatically queued previous photographs but did not provide a dedicated manual replay button.

**Correction:** Added a memories gallery, replay consent control and Replay All Memories button.

**Verification:** PASS for gallery retrieval and control visibility. Manual replay execution requires separate confirmation.

## 9. Version Control Verification

| Test Scenario | Result |
|---|---|
| Git repository initialised | PASS |
| Meaningful development commits available | PASS |
| Application uploaded to GitHub | PASS |
| Mandatory documentation files uploaded | PASS |
| Local configuration absent from current public file listing | PASS |
| Complete historical secret audit | Not independently verified |

## 10. Testing Limitations

The application has been demonstrated in a local Windows XAMPP environment.

The following scenarios require further verification:

- Exact slideshow timing.
- Dedicated concurrent upload stress testing.
- Complete security and invalid input testing.
- Administrator removal functionality.
- Cross-browser and mobile compatibility.
- Deployment on the college's Ubuntu Apache server.
- Production scalability and performance testing.

## 11. Conclusion

Manual testing and browser observations confirmed that the application runs locally, accepts visitor photographs, displays photographs automatically, recognises returning visitors and retrieves previously uploaded photographs.

The redesigned interface and returning visitor gallery were also verified visually.

The application demonstrates the core visitor photo slideshow functionality required by the assignment. Remaining unverified scenarios are documented transparently rather than reported as successful without evidence.

## 12. Repository

https://github.com/yashvi04-dev/Revisit-visitor-slideshow
