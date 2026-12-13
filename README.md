# HUDSON TECHNOLOGIES – BLACKOUT

### Story-Based Linux Vulnerable Machine | Capture The Flag (CTF) Project

## Project Overview

**HUDSON TECHNOLOGIES – BLACKOUT** is a story-driven Linux Capture The Flag (CTF) machine designed to simulate a fictional corporate security incident.

The challenge takes participants through multiple stages of a penetration testing investigation, starting with network enumeration and progressing through service discovery, web application investigation, digital evidence analysis, initial access and Linux privilege escalation.

### Project Details

- **Project Type:** Custom Linux CTF Machine
- **Difficulty:** Hard
- **Target OS:** Ubuntu 14.10 (32-bit)
- **Attacker OS:** Kali Linux
- **Virtualization:** Oracle VirtualBox
- **Primary Focus:** Linux Penetration Testing

### Learning Objectives

- Network and service enumeration
- FTP anonymous access investigation
- Web application analysis
- Digital forensics and steganography
- Initial access and shell handling
- SSH access investigation
- Linux privilege escalation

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

Each stage contains clues that guide participants towards the next stage of the investigation.
## Technologies & Tools

| Technology | Purpose |
|---|---|
| Ubuntu 14.10 | Target operating system |
| Kali Linux | Attacker environment |
| Oracle VirtualBox | Virtual lab environment |
| Nmap | Network and service enumeration |
| FTP | Anonymous access investigation |
| Apache | Web server |
| PHP | Web application |
| Audacity | Audio evidence analysis |
| Linux utilities | Digital investigation and system analysis |

### Technical Areas

- Network reconnaissance
- Linux administration
- Web application security
- Digital forensics
- Reverse shell analysis
- SSH access
- Linux privilege escalation
## Storyline

In October 2015, Hudson Technologies experienced a major security incident. Several internal systems became unavailable, company records went missing, and system administrator Daniel Morgan disappeared.

The incident was named **BLACKOUT**.

Years later, an attacker discovers the abandoned server and begins investigating the incident. Each stage reveals another part of the company's hidden records.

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

*Service versions are the versions recorded during project development. Installed package builds and security patch status should be verified separately.*

## Attack Path

The challenge follows a multi-stage investigation:

1. **Network Enumeration** – Discover the target and available services.
2. **Anonymous FTP** – Access the FTP service and investigate the available text files.
3. **Website Investigation** – Explore the fictional corporate website.
4. **Archive Investigation** – Decode Base64 and hexadecimal information.
5. **Digital Forensics** – Investigate image and audio evidence.
6. **Internal Dispatch** – Access the password-protected internal page and examine its upload functionality.
7. **Initial Access** – Establish a PHP reverse-shell connection as `www-data`.
8. **SSH Access** – Obtain an interactive session as the `blackout` user.
9. **Privilege Escalation** – Investigate and complete the intended Linux kernel privilege-escalation challenge.
10. **Root Access** – Retrieve the final root flag.

## Key Features

- Custom fictional corporate investigation storyline.
- Anonymous FTP configuration.
- Custom PHP-based corporate website.
- Hidden and encoded investigation information.
- Base64 and hexadecimal decoding challenges.
- Image and audio steganography.
- Password-protected internal dispatch page.
- File-upload security challenge.
- Reverse-shell initial access.
- SSH-based Linux user access.
- Kernel privilege-escalation challenge.

## Tools and Technologies

- Kali Linux
- Ubuntu Linux
- Oracle VirtualBox
- Nmap
- Apache
- PHP
- vsftpd
- OpenSSH
- Netcat
- Audacity
- Linux command-line utilities

## Repository Structure

| Directory | Purpose |
|---|---|
| `screenshots/` | Practical evidence and screenshots |
| `documentation/` | Project story and technical documentation |
| `ftp/` | FTP configuration notes and sample documents |
| `web/` | Sanitized website source and asset documentation |
| `evidence/` | Digital evidence descriptions |
| `setup/` | Virtual machine setup and configuration |

## Installation & Setup

### Requirements

- Oracle VirtualBox
- HUDSON TECHNOLOGIES – BLACKOUT virtual machine
- Kali Linux or another penetration testing environment

### Lab Setup

1. Install Oracle VirtualBox.
2. Import or configure the Ubuntu 14.10 target virtual machine.
3. Configure the target and attacker machines on an isolated virtual network.
4. Start the target machine.
5. Identify the target IP address from the attacker environment.
6. Begin the CTF investigation.

### Important Safety Notice

This machine is intentionally vulnerable and is designed for educational use in an isolated virtual lab.

**Do not expose the target machine to the public internet or an untrusted network.**

## Key Features

- **Story-driven challenge:** A fictional corporate security incident with interconnected clues.
- **Network enumeration:** Discover exposed services and investigate their purpose.
- **FTP investigation:** Explore anonymous FTP access and recovered incident files.
- **Web investigation:** Navigate a multi-stage website investigation.
- **Digital evidence:** Analyse image and audio files to uncover hidden information.
- **Initial access:** Investigate the upload functionality and obtain an initial shell.
- **SSH access:** Progress from web-server access to a dedicated Linux user.
- **Privilege escalation:** Investigate Linux privilege escalation techniques to reach root.

## Project Goals

This project was developed to practise Linux system administration, penetration testing, digital forensics, and vulnerable machine development in a controlled lab environment.
## Screenshots

The repository includes screenshots documenting the development and investigation stages of HUDSON TECHNOLOGIES – BLACKOUT.

Screenshots are organised into the following categories:

| Folder | Description |
|---|---|
| `01-network-enumeration` | Network scanning and service discovery |
| `02-ftp` | Anonymous FTP investigation |
| `03-website` | Corporate website investigation |
| `04-archive` | Encoded clue investigation |
| `05-digital-evidence` | Image and audio forensics |
| `06-internal-dispatch` | Internal dispatch investigation |
| `07-reverse-shell` | Initial shell access |
| `08-ssh` | SSH user access |
| `09-privilege-escalation` | Linux privilege escalation |

See the [screenshots directory](screenshots/) for the available visual documentation.

## Learning Outcomes

Through this project, I gained practical experience in:

- Linux system administration and permissions.
- Network and service enumeration.
- FTP and SSH configuration.
- Web application security testing.
- Encoding and decoding techniques.
- Digital forensics and steganography.
- Reverse-shell concepts.
- Linux privilege escalation.
- Building and documenting a custom CTF environment.

## Disclaimer

This project is developed strictly for educational purposes and authorized cybersecurity training.

The target machine contains intentionally vulnerable services and should only be deployed in an isolated virtual lab environment. Do not expose it to public networks.

Public repository content is intended for documentation and learning. Credentials, private keys, real flags and sensitive challenge payloads are excluded.

The CTF machine and its documentation are under development and preparation for publication.

- Project environment: Developed
- Documentation: Prepared
- Screenshot collection: In progress
- End-to-end validation: Pending final verification

The project will be considered competition-ready after the complete challenge path has been tested successfully on a clean virtual machine.

---

**Project:** HUDSON TECHNOLOGIES – BLACKOUT  
**Category:** Cybersecurity | Linux | CTF | Penetration Testing
