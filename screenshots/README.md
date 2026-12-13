# HUDSON TECHNOLOGIES – BLACKOUT

**A Story-Driven Linux CTF Machine**

<escape> </escape>

| Project Detail | Information |
|---|---|
| Project Name | HUDSON TECHNOLOGIES – BLACKOUT |
| Category | Linux CTF Machine |
| Difficulty | Hard |
| Target OS | Ubuntu 14.10 (32-bit) |
| Attacker OS | Kali Linux |
| Virtualization | Oracle VirtualBox |
| Project Type | Cybersecurity / Capture The Flag |

## 1. Project Overview

**HUDSON TECHNOLOGIES – BLACKOUT** is a custom story-driven Linux vulnerable machine designed for Capture The Flag (CTF) competitions and cybersecurity learning.

The challenge places the attacker in the role of an investigator examining a fictional corporate security incident. Each stage contains information and evidence that guides the attacker towards the next stage.

The machine combines network enumeration, FTP investigation, web application analysis, digital forensics, Linux access, and privilege escalation into a connected challenge.

## 2. Storyline

**Incident Date:** 17 October 2015

A security incident has disrupted the internal systems of Hudson Technologies. Important records have disappeared, and system administrator Daniel Morgan is missing.

Sarah Mitchell is mentioned in the investigation records, but her involvement remains unclear.

The attacker must investigate the company's exposed services, examine digital evidence, uncover hidden information, and reach the final system objective.

## 3. Attack Path

The intended challenge progression is:

```text
Network Enumeration
        |
        v
Anonymous FTP
        |
        v
Corporate Website
        |
        v
Archive Investigation
        |
        v
Digital Evidence Analysis
        |
        v
Internal Dispatch Page
        |
        v
Initial Shell – www-data
        |
        v
SSH Access – blackout
        |
        v
Linux Privilege Escalation
        |
        v
Root Access
```

## 4. Challenge Features

- Anonymous FTP investigation.
- Corporate-style web application.
- Apache URL rewriting.
- Base64 and hexadecimal decoding.
- Image and audio steganography investigation.
- Password-protected internal dispatch page.
- File upload challenge.
- Linux reverse shell access.
- SSH user access.
- Linux permissions and ACL configuration.
- Intended kernel privilege escalation stage.

## 5. Lab Environment

| Component | Configuration |
|---|---|
| Target | Ubuntu 14.10 |
| Architecture | 32-bit |
| Kernel | 3.16.0-23-generic |
| Attacker | Kali Linux |
| Virtualization | Oracle VirtualBox |
| FTP | vsftpd |
| SSH | OpenSSH |
| Web Server | Apache |
| Web Technology | PHP |

*Service versions and configurations should be verified against the final distributed VM.*

## 6. Tools Used

- Nmap
- Kali Linux
- Netcat
- Audacity
- FTP client
- Linux command-line utilities
- Oracle VirtualBox

## 7. Repository Structure

```text
CTF-hudson-technologies-blackout/
│
├── README.md
│
├── documentation/
│   ├── 01-project-overview.md
│   ├── 02-storyline.md
│   ├── 03-attack-path.md
│   ├── 04-lab-setup.md
│   ├── 05-service-configuration.md
│   ├── 06-web-application.md
│   ├── 07-digital-forensics.md
│   ├── 08-linux-privilege-escalation.md
│   └── 09-lessons-learned.md
│
├── screenshots/
│   ├── 01-network-enumeration/
│   ├── 02-ftp/
│   ├── 03-website/
│   ├── 04-archive/
│   ├── 05-digital-evidence/
│   ├── 06-internal-dispatch/
│   ├── 07-reverse-shell/
│   ├── 08-ssh/
│   └── 09-privilege-escalation/
│
├── ftp/
├── web/
├── evidence/
└── setup/
```

## 8. Learning Outcomes

This project demonstrates practical learning in:

- Network reconnaissance and service enumeration.
- FTP and SSH service investigation.
- Web application architecture.
- Encoding and digital forensics.
- Linux user and permission management.
- ACL configuration.
- Reverse shell concepts.
- Linux privilege escalation methodology.
- CTF machine design and documentation.

## 9. Project Status

The machine is under development and documentation is being prepared.

The complete attack path, challenge reliability, and final privilege escalation stage must be validated on a clean copy of the virtual machine before competition release.

## 10. Disclaimer

This project is developed strictly for educational purposes and authorized cybersecurity testing.

The target uses Ubuntu 14.10, an end-of-life operating system. It must be run in an isolated virtual lab and should never be exposed directly to the public internet.

Do not use techniques learned from this project against systems without explicit authorization.

---

**Project:** HUDSON TECHNOLOGIES – BLACKOUT  
**Category:** Linux CTF Machine  
**Difficulty:** Hard  
**Purpose:** Cybersecurity Learning and CTF Practice
