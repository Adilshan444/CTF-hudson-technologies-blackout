# 06 – Web Application Documentation

# HUDSON TECHNOLOGIES – BLACKOUT

## 1. Introduction

The Hudson Technologies corporate website is a custom PHP-based web application developed as part of the BLACKOUT CTF machine.

The website represents the fictional company's internal corporate portal and contains information connected to the security incident.

Participants must investigate the available pages to progress through the challenge.

## 2. Web Application Environment

| Component | Details |
|---|---|
| Web Server | Apache HTTP Server |
| Recorded Apache Version | 2.4.10 |
| Web Technology | PHP |
| Website Root | `/var/www/html/` |
| Main Application File | `index.php` |
| URL Rewriting | Apache mod_rewrite |
| Rewrite Configuration | `.htaccess` |

## 3. Website Structure

The main website is hosted inside:

`/var/www/html/`

The primary application file is:

`/var/www/html/index.php`

The website uses URL rewriting to provide investigation-related routes.

### Main Website Routes

| Route | Purpose |
|---|---|
| `/` | Corporate homepage |
| `/incident/` | Incident information |
| `/archive/` | Archive investigation |
| `/evidence/` | Digital evidence archive |
| `/internal/dispatch/` | Internal dispatch page |

## 4. Apache URL Rewriting

Apache URL rewriting is used to route multiple website paths through the main PHP application.

The rewrite configuration is stored in:

`/var/www/html/.htaccess`

The application uses the following rewrite rules:

```apache
RewriteEngine On

RewriteRule ^incident/?$ index.php [L,QSA]
RewriteRule ^archive/?$ index.php [L,QSA]
RewriteRule ^evidence/?$ index.php [L,QSA]
RewriteRule ^internal/dispatch/?$ index.php [L,QSA]
```

These rules allow the website to handle different investigation pages through the main application.

## 5. Corporate Homepage

The homepage introduces Hudson Technologies and establishes the fictional corporate environment.

It provides the starting point for participants investigating the company.

## 6. Incident Page

The incident page contains information related to the fictional BLACKOUT security incident.

It provides background information about the company's missing records and the disappearance of system administrator Daniel Morgan.

## 7. Archive Page

The archive page contains encoded information associated with the investigation.

Participants must analyze the encoded fragments and recover the keyword required to progress.

The challenge introduces:

- Base64 decoding.
- Hexadecimal decoding.
- Basic data analysis.

## 8. Digital Evidence Page

The evidence page presents two recovered digital files:

- `photograph.jpg`
- `recording.wav`

These files are part of the digital investigation challenge.

Participants analyze the photograph and audio recording to discover information required for the internal dispatch stage.

## 9. Internal Dispatch Page

The internal dispatch page is a password-protected section of the website.

Access requires information recovered from the digital evidence.

The page contains the file-upload functionality used in the initial-access challenge.

## 10. File-Upload Challenge

The application includes a file-upload feature.

The upload functionality is used to demonstrate web application security testing and the risks associated with insecure file handling.

The upload directory is:

`/var/www/html/casefiles_6c91/`

This challenge is designed to demonstrate how insufficient upload validation and execution controls can create security risks.

## 11. Website Assets

The website uses a separate assets directory for supporting resources such as images, stylesheets and other static content.

Example structure:

```text
/var/www/html/
│
├── index.php
├── .htaccess
├── assets/
├── casefiles_6c91/
└── other website resources
```

## 12. Security Configuration

The website environment includes the following configuration considerations:

- Directory listing disabled.
- Apache access controlled through directory configuration.
- Website files separated from uploaded content.
- User flag files restricted from direct HTTP access.
- Uploaded content stored in a dedicated directory.

The web application is intentionally vulnerable for the purposes of the CTF challenge.

## 13. Challenge Learning Outcomes

This stage demonstrates:

- PHP-based web application structure.
- Apache configuration.
- URL rewriting.
- Website investigation.
- Password-protected pages.
- File-upload security concepts.
- Risks associated with executable uploaded files.

## 14. Conclusion

The Hudson Technologies website connects the fictional incident storyline with the technical investigation.

The corporate homepage, archive, evidence page and internal dispatch page guide participants through the web application stage before they obtain initial access to the target machine.
