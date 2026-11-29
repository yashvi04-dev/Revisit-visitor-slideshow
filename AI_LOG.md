# AI Interaction Log — Revisit

## Overview

AI assistance was used throughout the development of Revisit for requirement analysis, architecture planning, code generation, interface design, debugging, security review, documentation and version control.

The following ten interactions summarise the development process. Prompts are paraphrased rather than presented as exact quotations. AI-generated solutions were reviewed and refined based on assignment requirements, source code inspection and observed application behaviour.

## Interaction 1 — Requirement Analysis and Technology Selection

**User request:** Develop a visitor photo slideshow application that satisfies the college assignment requirements.

**AI response:** Initially proposed a full-stack JavaScript architecture.

**AI mistake:** The proposed technology stack did not match the required PHP development environment.

**How it was identified:** The user clarified that PHP was mandatory.

**Correction:** The architecture was changed to Core PHP, MySQL, HTML, CSS and vanilla JavaScript.

**Outcome:** The revised technology stack was compatible with the required development environment.

## Interaction 2 — Portable Deployment Architecture

**User request:** Ensure that the application works on Windows XAMPP and the college's Ubuntu Apache environment with phpMyAdmin.

**AI response:** Proposed a portable PHP application with configurable database credentials and an importable SQL schema.

**Implementation:** Introduced separate example and local configuration files, database setup instructions and minimal external dependencies.

**Outcome:** The application was successfully run locally using XAMPP. Deployment on the actual college Ubuntu server remains unverified.

## Interaction 3 — Application Design and User Experience

**User request:** Create a unique, professional interface with strong backend functionality rather than a generic student project.

**AI response:** Proposed a distinctive visual identity for Revisit, including a visitor upload interface, live memory wall and administrative controls.

**Implementation:** Developed a custom interface using HTML, CSS and vanilla JavaScript.

**Outcome:** Established a consistent visual direction for the application.

## Interaction 4 — Complete Application Development

**User request:** Generate the complete project with working PHP files, database schema, documentation and meaningful Git commits.

**AI response:** Generated the application structure, visitor registration, photograph uploads, slideshow queue, returning visitor recognition and administrative functionality.

**Implementation:** The application was organised into separate PHP files for shared functionality, visitor interactions, slideshow display, image delivery and administration.

**Outcome:** The project was installed locally and connected to the MySQL database.

## Interaction 5 — AI Mistake: Database Error Handling

**Problem:** The initial AI-generated error handler attempted to call the database connection function again while handling a database-related exception.

**Why it was incorrect:** If the database connection itself failed, calling the connection function again could produce another exception and obscure the original error.

**How it was identified:** Source code inspection during the build review revealed the repeated database connection attempt.

**Correction:** Rollback handling was protected using exception handling so that a secondary database error would not unnecessarily mask the original failure.

**Learning:** Error-handling logic must account for failures in the resources it attempts to recover.

**Verification:** Corrected through source code review. A dedicated database connection failure test was not independently confirmed.

## Interaction 6 — AI Mistake: Duplicate Queue Entries and Concurrent Uploads

**Problem:** The initial queue implementation selected all visitor photographs for replay after already inserting newly uploaded photographs.

**Why it was incorrect:** Newly uploaded photographs could be queued twice during the same visit.

**How it was identified:** Inspection of the SQL INSERT and SELECT statements revealed that newly uploaded photographs were included in both operations.

**Correction:** The replay query was restricted to previously stored photograph IDs.

A further review identified that out-of-order database commits could cause a polling cursor to miss queue entries. A singleton database row lock was introduced to serialise queue-writing transactions.

**Learning:** Database transaction ordering and duplicate prevention must be considered when designing asynchronous slideshow queues.

**Verification:** Corrections were reviewed in the source code. Dedicated concurrent upload stress testing remains unverified.

## Interaction 7 — AI Mistake: Interface Stylesheet Mismatch

**User request:** Redesign the application with a playful, colourful and professional SaaS-style interface.

**Problem:** The first interface upgrade displayed the revised page structure with the previous burgundy styling.

**How it was identified:** The user shared a browser screenshot showing that the expected visual redesign had not been applied correctly.

**Correction:** The revised visitor homepage incorporated its own stylesheet to reduce dependency on the previous shared stylesheet. The administrative and slideshow interfaces were aligned with the updated colour theme.

**Outcome:** Subsequent browser screenshots confirmed that the redesigned interface displayed correctly.

**Learning:** Generated interface changes must be verified in the actual browser rather than relying solely on generated source code.

## Interaction 8 — Returning Visitor Gallery and Replay

**User request:** Provide an accessible option for returning visitors to view and replay their previous photographs.

**Problem:** The existing interface did not provide a dedicated manual replay control, although automatic historical photograph queuing was already implemented.

**AI response:** Initially treated the missing manual replay option as a possible failure of the previous photograph replay functionality.

**How it was identified:** Reviewing the existing PHP source showed that older photographs were already automatically queued when a recognised visitor uploaded new photographs.

**Correction:** The distinction between automatic replay and manual replay was clarified. A memories gallery, separate replay consent and a Replay All Memories button were added.

**Outcome:** A subsequent browser screenshot confirmed that previously uploaded photographs appeared in the returning visitor's gallery.

**Learning:** Missing interface controls should not automatically be interpreted as missing backend functionality.

## Interaction 9 — Application Testing and Verification

**User request:** Verify the application before final submission.

**AI response:** Provided manual testing steps covering visitor registration, photograph uploads, slideshow behaviour, returning visitor recognition, replay, validation and consent withdrawal.

**Observed results:**

- The application successfully ran in the local XAMPP environment.
- Uploaded photographs appeared on the slideshow display.
- The user confirmed that slideshow photographs changed automatically.
- Browser screenshots confirmed the redesigned interface.
- Previously uploaded photographs appeared in the memories gallery.

**Outcome:** Core application functionality was demonstrated locally. Additional test results and unverified scenarios are recorded separately in tests.md.

**Learning:** Source code review, syntax checks and observed runtime behaviour provide different levels of verification and should not be treated as interchangeable.

## Interaction 10 — GitHub and Assignment Documentation

**User request:** Publish the application to a public GitHub repository and ensure that the documentation satisfies the college requirements.

**AI response:** Provided guidance for installing Git, configuring author identity, protecting local credentials, creating meaningful commits and publishing the repository.

**Implementation:** The returning visitor gallery and replay functionality were committed separately. The README was expanded to include application features, technology stack, installation instructions, usage, security considerations and deployment status.

**Outcome:** The application source code and documentation were successfully uploaded to GitHub.

**Repository:** https://github.com/yashvi04-dev/Revisit-visitor-slideshow

## Overall Learning

The development process demonstrated that AI-generated code requires human review, debugging and practical verification.

Important lessons included:

- Confirming technology constraints before selecting an architecture.
- Reviewing generated database queries for duplicate records.
- Considering concurrent database operations.
- Handling database failures safely.
- Verifying interface changes through browser testing.
- Distinguishing missing interface controls from missing backend functionality.
- Protecting credentials in public repositories.
- Maintaining meaningful version control history.
- Documenting actual test results without claiming unperformed tests.

AI was used as a development assistant, while user feedback, source inspection and local application testing guided corrections and implementation decisions.
