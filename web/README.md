# Website Application – HUDSON TECHNOLOGIES

## 1. Overview

This folder contains the web application files developed for the HUDSON TECHNOLOGIES – BLACKOUT CTF machine.

The website represents a fictional corporate portal used as part of the challenge investigation.

## 2. Technologies Used

- Apache HTTP Server
- PHP
- HTML
- CSS
- JavaScript
- Apache URL rewriting

## 3. Application Information

| Property | Details |
|---|---|
| Web Server | Apache |
| Port | 80 |
| Application | PHP |
| Document Root | `/var/www/html/` |
| Main Application File | `index.php` |

## 4. Website Routes

| Route | Purpose |
|---|---|
| `/` | Corporate homepage |
| `/incident/` | Incident information |
| `/archive/` | Encoded archive clue |
| `/evidence/` | Digital evidence information |
| `/internal/dispatch/` | Internal dispatch page |

## 5. Application Features

- Corporate-style website.
- Multiple investigation pages.
- URL rewriting through `.htaccess`.
- Encoded information in the archive section.
- Digital evidence references.
- Password-protected internal dispatch page.
- File upload functionality.

## 6. Repository Contents

This folder will contain the actual application source files and related assets used by the CTF machine.

Only verified project files should be added.

## 7. Security Note

Before publishing, remove working passwords, private credentials, sensitive configuration values, and executable reverse-shell payloads.

The application is designed for an isolated educational CTF environment.
