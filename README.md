# Revisit — Visitor Photo Slideshow

## Project Overview

Revisit is a web-based visitor photo slideshow application developed as part of an AI-assisted software development college assignment.

The application allows visitors to enter their names, upload photographs and display their memories automatically on a digital slideshow. Returning visitors are recognised through a browser-based identity mechanism, allowing them to access their previously uploaded photographs and replay their memories.

The application is designed for events, exhibitions, reception areas and interactive memory walls.

## Key Features

- Visitor name registration.
- Multiple photograph uploads.
- Automatic photo slideshow with a five-second display interval.
- Returning visitor recognition using secure browser tokens.
- Previous photograph gallery.
- Consent-based replay of saved memories.
- Automatic queuing of newly uploaded and previous photographs.
- Image type, size and dimension validation.
- Database transaction-based upload and queue management.
- Visitor consent and photograph deletion controls.
- Colourful, responsive SaaS-style user interface.
- Administrative controls for slideshow management.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8+ | Backend application logic |
| MySQL / MariaDB | Database and photograph storage |
| PDO | Secure database communication |
| HTML5 | Application structure |
| CSS3 | Responsive interface design |
| Vanilla JavaScript | Image previews and slideshow functionality |
| Apache | Web server |
| XAMPP | Local development environment |
| phpMyAdmin | Database administration |
| Git and GitHub | Version control and source code management |

Core PHP was selected to minimise external dependencies and ensure compatibility with both Windows XAMPP and Ubuntu Apache environments.

## System Requirements

- PHP 8.0 or later
- Apache web server
- MySQL or MariaDB
- PHP PDO MySQL extension
- PHP Fileinfo extension
- Modern web browser

## Installation and Setup

### 1. Clone the repository

```bash
git clone https://github.com/yashvi04-dev/Revisit-visitor-slideshow.git
```

### 2. Configure the web server

For Windows, place the project inside:

```text
C:\xampp\htdocs\revisit
```

Start Apache and MySQL using the XAMPP Control Panel.

For Ubuntu, place the project inside the assigned Apache document root and use the existing Apache and database services.

### 3. Set up the database

1. Open phpMyAdmin.
2. Import the provided `schema.sql` file.
3. Confirm that the visitors, photos, queue and queue_lock tables have been created.

If database creation is restricted, select the assigned database and import the schema without the CREATE DATABASE and USE statements.

### 4. Configure the application

Copy `config.example.php` to `config.local.php`.

Enter the appropriate database credentials and configure a strong administrator password.

The `.env.example` file documents placeholder configuration values.

Never commit actual credentials, passwords or local configuration files to GitHub.

### 5. Run the application

Open the visitor interface:

```text
http://localhost/revisit/
```

Open the slideshow display in a separate browser tab or connected display:

```text
http://localhost/revisit/display.php
```

For deployment on Ubuntu, replace the localhost address with the assigned domain.

## How to Use

### New Visitor

1. Enter your name.
2. Select one to five photographs.
3. Confirm consent for displaying the photographs.
4. Submit the photographs.
5. View the photographs on the live slideshow.

### Returning Visitor

1. Open the application using the same browser.
2. View previously uploaded photographs in the memories gallery.
3. Confirm replay consent.
4. Select Replay All Memories.
5. Alternatively, upload new photographs to queue both new and previous memories.

## Security and Privacy

The application includes:

- Prepared SQL statements.
- CSRF protection.
- Random visitor identity tokens.
- Hashed visitor tokens in the database.
- Server-side image validation.
- Consent-based photograph display.
- Photograph deletion controls.
- Database transaction-based queue management.
- Local credential protection.

HTTPS should be used when deploying outside localhost.

## Repository Documentation

| File | Description |
|---|---|
| [README.md](README.md) | Project overview, technology stack and setup instructions |
| [ASSUMPTIONS.md](ASSUMPTIONS.md) | Assumptions, requirement gaps and design decisions |
| [AI_LOG.md](AI_LOG.md) | AI-assisted development interactions, mistakes and corrections |
| [ARCHITECTURE.md](ARCHITECTURE.md) | System architecture, technology choices, data model and diagrams |
| [tests.md](tests.md) | Manual testing plan and recorded results |
| [.env.example](.env.example) | Placeholder configuration values |
| [schema.sql](schema.sql) | Database structure |
| [config.example.php](config.example.php) | Example application configuration |

## Testing

Manual testing is used to evaluate visitor registration, photograph uploads, slideshow behaviour, returning visitor recognition, replay functionality, input validation and privacy controls.

The test cases and recorded results are documented in `tests.md`.

## AI-Assisted Development

AI assistance was used during requirement analysis, application development, interface design, debugging and documentation.

Key interactions, identified AI mistakes and their corrections are documented in `AI_LOG.md`.

## Version Control

Git and GitHub are used to maintain meaningful development commits covering application setup, security, database implementation, interface improvements, testing and returning visitor functionality.

## Deployment Status

Currently running in a local XAMPP development environment.

Public deployed application URL: Not available yet.

GitHub repository:

https://github.com/yashvi04-dev/Revisit-visitor-slideshow
