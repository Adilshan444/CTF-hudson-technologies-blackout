# HUDSON TECHNOLOGIES – BLACKOUT
<p align="center">
  <img src="screenshots/project-banner.png" alt="HUDSON TECHNOLOGIES - BLACKOUT CTF Banner" width="100%">
</p>

### Story-Driven Linux Vulnerable Machine | Capture The Flag (CTF)

A custom Linux CTF machine built around a fictional corporate security incident, combining network enumeration, web application investigation, digital forensics, initial access and Linux privilege escalation.

---

## Project Overview

**HUDSON TECHNOLOGIES – BLACKOUT** is a story-driven Linux Capture The Flag (CTF) machine designed to simulate a fictional corporate security incident.

Participants investigate an abandoned corporate server and follow a sequence of interconnected clues to uncover what happened inside Hudson Technologies.

The challenge begins with network enumeration and progresses through FTP investigation, web application analysis, digital evidence examination, initial access, SSH access and Linux privilege escalation.

## Project Details

| Category | Details |
|---|---|
| Project Type | Custom Linux CTF Machine |
| Difficulty | Hard |
| Target OS | Ubuntu 14.10 (32-bit) |
| Attacker OS | Kali Linux |
| Virtualization | Oracle VirtualBox |
| Primary Focus | Linux Penetration Testing |
| Project Theme | Corporate Security Incident Investigation |

## Storyline

In October 2015, Hudson Technologies experienced a major security incident. Several internal systems became unavailable, company records went missing, and system administrator Daniel Morgan disappeared.

The incident was named **BLACKOUT**.

Years later, an investigator discovers the abandoned corporate server and begins examining its services, website and recovered digital evidence.

Each discovery reveals another part of the incident. The investigation gradually leads towards the internal systems and the final objective: gaining root access to the machine.

## Challenge Architecture

The challenge follows a staged investigation path:

```text
Network Enumeration
        |
        v
FTP Anonymous Access
        |
        v
Website Investigation
        |
        v
Archive Analysis
        |
        v
Digital Evidence Analysis
        |
        v
Internal Dispatch
        |
        v
Initial Access (www-data)
        |
        v
SSH Access (blackout)
        |
        v
Linux Privilege Escalation
        |
        v
Root Access
```

Each stage contains clues that guide participants towards the next stage.

## Attack Path

1. **Network Enumeration** – Discover the target and identify available services.
2. **Anonymous FTP** – Investigate the FTP service and retrieve available text files.
3. **Website Investigation** – Explore the fictional corporate website and follow its clues.
4. **Archive Analysis** – Investigate encoded information using Base64 and hexadecimal decoding.
5. **Digital Forensics** – Analyse image and audio evidence to discover hidden information.
6. **Internal Dispatch** – Access the internal dispatch page and investigate its upload functionality.
7. **Initial Access** – Obtain an initial shell as `www-data`.
8. **SSH Access** – Progress to an interactive session as the `blackout` user.
9. **Privilege Escalation** – Investigate the intended Linux kernel privilege-escalation challenge.
10. **Root Access** – Complete the final objective and retrieve the root flag.

*Note: The complete attack path is subject to final end-to-end validation.*

## Lab Environment

| Component | Configuration |
|---|---|
| Target Operating System | Ubuntu 14.10 |
| Architecture | 32-bit |
| Attacker Machine | Kali Linux |
| Web Server | Apache 2.4.10 |
| Web Technology | PHP |
| FTP Service | vsftpd 3.0.2 |
| SSH Service | OpenSSH 6.6.1p1 |
| Virtualization | Oracle VirtualBox |
| Kernel | 3.16.0-23-generic |

*Service versions are the versions recorded during project development. Installed package builds and security patch status should be verified separately.*

## Technologies & Tools

| Technology / Tool | Purpose |
|---|---|
| Ubuntu Linux | Target operating system |
| Kali Linux | Penetration testing environment |
| Oracle VirtualBox | Virtual lab environment |
| Nmap | Network and service enumeration |
| vsftpd | FTP service |
| Apache | Web server |
| PHP | Web application development |
| Netcat | Shell connection handling |
| Audacity | Audio evidence analysis |
| Linux utilities | System investigation and administration |

## Key Features

- Custom fictional corporate investigation storyline.
- Multiple interconnected challenge stages.
- Anonymous FTP access investigation.
- Custom PHP-based corporate website.
- Hidden and encoded investigation information.
- Base64 and hexadecimal decoding challenges.
- Image and audio evidence investigation.
- Password-protected internal dispatch page.
- File-upload security challenge.
- Initial shell access as `www-data`.
- SSH-based Linux user access.
- Intended kernel privilege-escalation challenge.

## Learning Objectives

This project provides practical experience in:

- Network reconnaissance and service enumeration.
- Linux system administration and permissions.
- FTP and SSH service investigation.
- Web application security testing.
- Encoding and decoding techniques.
- Digital forensics and steganography.
- File-upload security concepts.
- Reverse-shell concepts and shell handling.
- Linux privilege escalation.
- Designing and documenting a custom CTF environment.

## Repository Structure

```text
CTF-hudson-technologies-blackout/
│
├── README.md
├── LICENSE
├── .gitignore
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
│
├── web/
│   └── assets/
│
├── evidence/
│
└── setup/
```

## Installation & Setup

### Requirements

- Oracle VirtualBox.
- HUDSON TECHNOLOGIES – BLACKOUT virtual machine.
- Kali Linux or another penetration testing environment.

### Lab Setup

1. Install Oracle VirtualBox.
2. Import or configure the Ubuntu 14.10 target virtual machine.
3. Configure the target and attacker machines on an isolated virtual network.
4. Start the target machine.
5. Identify the target IP address from the attacker environment.
6. Begin the CTF investigation.

Refer to the `setup/` directory for additional configuration documentation.

## Screenshots

Screenshots document the practical stages of the challenge and its development.

| Folder | Description |
|---|---|
| `01-network-enumeration` | Network scanning and service discovery |
| `02-ftp` | Anonymous FTP investigation |
| `03-website` | Corporate website investigation |
| `04-archive` | Encoded clue investigation |
| `05-digital-evidence` | Image and audio investigation |
| `06-internal-dispatch` | Internal dispatch investigation |
| `07-reverse-shell` | Initial shell access |
| `08-ssh` | SSH user access |
| `09-privilege-escalation` | Linux privilege escalation |

See the [screenshots directory](screenshots/) for visual documentation.

## Project Status

| Component | Status |
|---|---|
| CTF storyline and challenge design | Developed |
| Target environment | Developed |
| Project documentation | Prepared |
| Screenshot organisation | Completed |
| End-to-end testing | Pending |
| Final challenge validation | Pending |

The machine will be considered competition-ready after the complete challenge path has been successfully tested from a clean virtual machine snapshot.
## Download the CTF Machine

**Virtual Machine:** HUDSON TECHNOLOGIES – BLACKOUT

**Format:** OVA  
**File size:** Approximately 1.4 GB  
**Platform:** Oracle VirtualBox

[Download HUDSON TECHNOLOGIES – BLACKOUT (OVA)](https://github.com/Adilshan444/CTF-hudson-technologies-blackout/releases/download/v1.0/BLACKOUT.ova)

**Warning:** This machine is intentionally vulnerable. Use only in an isolated lab environment.

## Disclaimer

This project is developed for educational purposes and authorised cybersecurity training.

The target machine contains intentionally vulnerable services and configurations. It must only be deployed in an isolated virtual lab environment controlled by the user.

**Do not expose the target machine to the public internet or untrusted networks.**

Public repository content is intended for documentation and learning. Private credentials, real flags and sensitive challenge payloads should not be published.

---

**Project:** HUDSON TECHNOLOGIES – BLACKOUT  
**Category:** Cybersecurity | Linux | CTF | Penetration Testing  
**Difficulty:** Hard
