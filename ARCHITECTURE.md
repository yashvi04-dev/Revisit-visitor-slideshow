# System Architecture — Revisit

## 1. Architecture Overview

Revisit follows a lightweight three-tier web application architecture consisting of a presentation layer, an application layer and a database layer.

The application separates visitor interactions, photograph management, slideshow rendering and administrative functionality into dedicated PHP components.

This architecture prioritises simplicity, portability, maintainability and data consistency.

## 2. Technology Stack and Justification

| Technology | Purpose | Reason for Selection |
|---|---|---|
| Core PHP 8+ | Backend application logic | Compatible with the college's preconfigured Apache environment and requires no additional framework |
| MySQL / MariaDB | Database management | Supports relational data, transactions, foreign keys and BLOB storage |
| PDO | Database connectivity | Supports prepared statements and transaction management |
| HTML5 | Page structure | Provides standard browser compatibility |
| CSS3 | Interface styling | Enables custom responsive design without external UI dependencies |
| Vanilla JavaScript | Client-side interactions | Supports photograph previews and dynamic slideshow behaviour without build tools |
| Apache | Web server | Compatible with Windows XAMPP and Ubuntu deployment |
| phpMyAdmin | Database administration | Simplifies database setup and inspection |
| Git and GitHub | Version control | Maintains development history and supports source code submission |

Core PHP was selected over a framework-based architecture to minimise installation requirements and simplify deployment in the college laboratory environment.

## 3. System Architecture Diagram

```mermaid
flowchart TD
    A[Visitor Browser] --> B[Visitor Interface - index.php]
    C[Administrator Browser] --> D[Admin Interface - admin.php]
    E[Computer or TV Display] --> F[Slideshow - display.php]

    B --> G[Shared PHP Services - common.php]
    D --> G
    B --> H[Memory Image Handler - memory.php]
    F --> I[Queue Feed - feed.php]
    F --> J[Public Image Handler - photo.php]

    H --> G
    I --> G
    J --> G

    G --> K[PDO Database Layer]
    K --> L[(MySQL Database)]

    L --- M[Visitors]
    L --- N[Photos]
    L --- O[Queue]
    L --- P[Queue Lock]
```

## 4. Application Layers

### Presentation Layer

The presentation layer consists of HTML, CSS and JavaScript.

Responsibilities include:

- Visitor name and photograph input.
- Photograph selection and previews.
- Consent confirmation.
- Returning visitor memories gallery.
- Manual replay controls.
- Automatic slideshow rendering.
- Administrative interface.

### Application Layer

The application layer consists of Core PHP scripts.

Responsibilities include:

- Request validation.
- Visitor identification.
- Photograph validation and storage.
- Consent handling.
- Slideshow queue management.
- Database transactions.
- Administrative authentication.
- Photograph deletion.

### Database Layer

The database layer uses MySQL or MariaDB through PDO.

Responsibilities include:

- Persistent visitor information.
- Photograph storage.
- Slideshow queue records.
- Referential integrity.
- Transaction management.
- Queue write synchronisation.

## 5. Application Components

| File | Responsibility |
|---|---|
| index.php | Visitor registration, uploads, memories gallery and replay controls |
| common.php | Shared configuration, database connectivity and security functions |
| display.php | Automatic slideshow presentation |
| feed.php | Retrieves slideshow queue entries |
| photo.php | Serves photographs for public slideshow display |
| memory.php | Handles photograph access for the returning visitor gallery |
| admin.php | Administrative access and content management |
| style.css | Shared visual styling |
| schema.sql | Database table definitions and relationships |
| config.example.php | Example application configuration |
| config.local.php | Private environment-specific configuration excluded from Git |

## 6. Database Design

The relational database contains four primary tables.

### Visitors Table

Stores visitor identity and display information.

| Field | Data Type | Description |
|---|---|---|
| id | BIGINT | Primary key, auto-increment |
| token | CHAR(64) | Unique hashed visitor identity token |
| name | VARCHAR(100) | Visitor display name |

### Photos Table

Stores uploaded photographs and their ownership information.

| Field | Data Type | Description |
|---|---|---|
| id | BIGINT | Primary key, auto-increment |
| visitor_id | BIGINT | Foreign key referencing visitors |
| mime | VARCHAR(30) | Validated image MIME type |
| data | MEDIUMBLOB | Binary photograph data |

### Queue Table

Stores photograph references in slideshow display order.

| Field | Data Type | Description |
|---|---|---|
| id | BIGINT | Primary key, auto-increment |
| photo_id | BIGINT | Foreign key referencing photos |

### Queue Lock Table

Coordinates concurrent queue-writing transactions.

| Field | Data Type | Description |
|---|---|---|
| id | INT | Primary key containing a singleton lock record |

## 7. Entity Relationship Diagram

```mermaid
erDiagram
    VISITORS ||--o{ PHOTOS : owns
    PHOTOS ||--o{ QUEUE : appears_in

    VISITORS {
        BIGINT id PK
        CHAR token UK
        VARCHAR name
    }

    PHOTOS {
        BIGINT id PK
        BIGINT visitor_id FK
        VARCHAR mime
        MEDIUMBLOB data
    }

    QUEUE {
        BIGINT id PK
        BIGINT photo_id FK
    }

    QUEUE_LOCK {
        INT id PK
    }
```

### Database Relationships

- One visitor can own multiple photographs.
- One photograph belongs to one visitor.
- One photograph can appear in multiple slideshow queue entries.
- Each queue entry references one photograph.
- The queue_lock table operates independently as a transaction synchronisation mechanism.

Foreign keys with cascading deletion maintain consistency when visitors or photographs are removed.

## 8. Photograph Upload Workflow

```mermaid
flowchart TD
    A[Visitor enters name and selects photos] --> B[Confirm consent]
    B --> C[Server-side validation]
    C --> D{Valid request?}
    D -->|No| E[Display validation error]
    D -->|Yes| F[Identify returning visitor]
    F --> G[Begin database transaction]
    G --> H[Acquire queue lock]
    H --> I[Create or update visitor]
    I --> J[Store new photographs]
    J --> K[Queue new photographs]
    K --> L[Queue previously stored photographs]
    L --> M[Commit transaction]
    M --> N[Slideshow retrieves queue entries]
    N --> O[Display photographs automatically]
```

## 9. Returning Visitor Workflow

The application uses a randomly generated browser token to identify returning visitors.

1. The visitor opens the application.
2. The browser sends its existing identity cookie.
3. The server hashes the token and searches for the corresponding visitor.
4. Previously uploaded photographs are retrieved for the memories gallery.
5. The visitor can upload additional photographs or request manual replay.
6. Manual replay requires explicit consent.
7. Relevant photographs are added to the slideshow queue.

This approach avoids mandatory account registration while maintaining persistent visitor recognition within the same browser.

## 10. Slideshow Queue Architecture

The slideshow uses a First-In, First-Out queue.

New photographs are queued first, followed by previously uploaded photographs belonging to the returning visitor.

The intended display duration is five seconds per photograph, with one-second polling when the display is idle.

Database transactions ensure that photograph storage and queue insertion are treated as a coordinated operation.

A singleton queue_lock record is locked during queue-writing transactions to serialise concurrent writers and reduce the risk of skipped queue entries caused by out-of-order commits.

## 11. Security Architecture

The application incorporates the following security mechanisms:

| Security Mechanism | Purpose |
|---|---|
| PDO prepared statements | Reduce SQL injection risks |
| CSRF tokens | Protect state-changing requests |
| HTML escaping | Reduce cross-site scripting risks |
| Random visitor tokens | Provide browser-based visitor identification |
| Hashed tokens | Avoid storing raw identity tokens in the database |
| MIME and image validation | Reject unsupported or invalid uploads |
| File size restrictions | Limit resource consumption |
| Consent confirmation | Require permission before public photograph display |
| Foreign key constraints | Maintain relational data integrity |
| Private local configuration | Prevent credentials from being published |

Photographs intended for the public slideshow are publicly accessible through the image delivery mechanism. Therefore, the application is intended for consenting visitors and non-sensitive photographs.

HTTPS is recommended for deployment outside localhost.

## 12. Photograph Storage Strategy

Photographs are stored directly in the database using MEDIUMBLOB fields.

Advantages:

- Simplified deployment.
- Centralised photograph management.
- Consistent database relationships.
- Easier cascading deletion.
- No separate writable upload directory.

Trade-offs:

- Increased database storage requirements.
- Database packet size restrictions.
- Larger database backups.
- Reduced suitability for very large-scale media storage.

For a larger production deployment, object storage and a content delivery network could be considered.

## 13. Deployment Architecture

The application supports two intended environments.

### Local Development

- Windows
- XAMPP
- Apache
- PHP
- MySQL/MariaDB
- phpMyAdmin

### College Laboratory

- Ubuntu
- Preconfigured Apache server
- PHP
- MySQL/MariaDB
- phpMyAdmin
- Assigned document root and database credentials

Environment-specific credentials are stored in config.local.php and excluded from the public Git repository.

The application has been run locally on XAMPP. Deployment on the college's Ubuntu server remains unverified.

## 14. Architectural Limitations

The current application is designed as a small-scale academic prototype.

The following capabilities are outside its current scope:

- Multiple independent venues.
- Distributed slideshow synchronisation.
- Cross-device visitor account recovery.
- Automatic photograph retention policies.
- Production-level rate limiting.
- Automated content moderation.
- Large-scale cloud media storage.

These limitations are documented to distinguish the implemented application from potential future production improvements.
