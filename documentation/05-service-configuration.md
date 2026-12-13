# 05 – Service Configuration

# HUDSON TECHNOLOGIES – BLACKOUT

## 1. Introduction

The BLACKOUT CTF machine uses three primary network services: FTP, HTTP and SSH.

These services provide the entry points for the different stages of the investigation.

This document describes their roles, recorded software versions and configuration within the Ubuntu target machine.

## 2. FTP Service – vsftpd

**Software:** vsftpd  
**Recorded Version:** 3.0.2  
**Port:** 21

### Purpose

The FTP service provides the initial entry point for the investigation.

The server is configured to permit anonymous access so that participants can retrieve the available investigation documents.

### FTP Directory

The FTP files are stored in:

`/srv/ftp/`

### Available Files

- `readme.txt`
- `incident_report.txt`

### Configuration Objectives

- Enable anonymous FTP login.
- Allow users to retrieve the available text files.
- Keep FTP access read-only.
- Do not expose unnecessary system files.
- Do not provide anonymous upload permissions.

### Challenge Role

Participants use anonymous FTP access to discover the initial storyline and begin investigating the Hudson Technologies incident.

## 3. HTTP Service – Apache

**Software:** Apache HTTP Server  
**Recorded Version:** 2.4.10  
**Port:** 80

### Purpose

Apache hosts the fictional Hudson Technologies corporate website.

The website contains the investigation pages and digital evidence archive required to progress through the challenge.

### Website Document Root

`/var/www/html/`

### Main Website File

`/var/www/html/index.php`

### Website Configuration

The Apache configuration uses the following features:

- Custom PHP-based website.
- URL rewriting through `.htaccess`.
- Directory listing disabled.
- Website assets stored separately.
- Internal dispatch page.
- File-upload functionality.

### Website Routes

| Route | Purpose |
|---|---|
| `/` | Corporate homepage |
| `/incident/` | Incident information |
| `/archive/` | Archive investigation |
| `/evidence/` | Digital evidence |
| `/internal/dispatch/` | Internal dispatch page |

### Upload Directory

`/var/www/html/casefiles_6c91/`

This directory is used by the file-upload challenge.

### Challenge Role

Participants investigate the corporate website, recover information from the archive, examine digital evidence and investigate the internal file-upload functionality.

## 4. SSH Service – OpenSSH

**Software:** OpenSSH  
**Recorded Version:** 6.6.1p1  
**Port:** 22

### Purpose

SSH provides remote command-line access to the Ubuntu target.

It is used in the later stage of the BLACKOUT investigation.

### Intended User

`blackout`

### Challenge Role

After obtaining initial web access, participants investigate the system and recover the intended SSH credentials.

They then connect through SSH as the `blackout` user to continue the Linux investigation.

### Security Configuration Goals

- Disable direct root SSH login.
- Provide SSH access to the intended challenge account.
- Avoid unnecessary administrative privileges.
- Keep the SSH service separate from the intended privilege-escalation challenge.

*The actual SSH authentication settings and package security status should be verified against the deployed machine.*

## 5. Service Summary

| Service | Software | Recorded Version | Port |
|---|---|---|---|
| FTP | vsftpd | 3.0.2 | 21 |
| HTTP | Apache | 2.4.10 | 80 |
| SSH | OpenSSH | 6.6.1p1 | 22 |

## 6. Service Verification

The following commands can be used to inspect the installed service versions on the Ubuntu target.

### FTP

`vsftpd -v`

### SSH

`ssh -V`

### HTTP

`apache2 -v`

### Service Status

`sudo service vsftpd status`

`sudo service apache2 status`

`sudo service ssh status`

## 7. Security Considerations

The target is intentionally designed as a vulnerable CTF environment.

The following precautions apply:

- Use the machine only in an isolated virtual lab.
- Keep FTP access restricted to the intended files.
- Avoid exposing sensitive credentials through the website.
- Keep directory listing disabled.
- Restrict access to uploaded files where appropriate.
- Do not expose the vulnerable target directly to public networks.

Ubuntu 14.10 is an end-of-life operating system. The recorded service versions do not establish that the installed packages contain current security patches.

## 8. Conclusion

FTP, HTTP and SSH form the main service layer of the BLACKOUT CTF machine.

Each service has a specific role in the investigation, connecting the initial anonymous FTP stage to the corporate website, digital evidence investigation and final SSH-based Linux challenge.
