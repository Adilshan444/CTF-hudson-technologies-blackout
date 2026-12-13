# 01 – Project Overview

## HUDSON TECHNOLOGIES – BLACKOUT

### 1. Introduction

HUDSON TECHNOLOGIES – BLACKOUT is a custom story-based Linux vulnerable machine developed for Capture The Flag (CTF) competitions and cybersecurity learning.

The project simulates an abandoned corporate IT environment where participants investigate a fictional security incident through multiple technical challenges.

Instead of presenting independent vulnerabilities, the machine connects each challenge through a continuous investigation storyline.

### 2. Project Objective

The main objective is to design and develop a Linux-based CTF machine that provides practical experience in:

- Network and service enumeration.
- FTP service investigation.
- Web application security testing.
- Encoding and decoding.
- Digital forensics and steganography.
- File-upload security.
- Reverse-shell concepts.
- SSH authentication.
- Linux privilege escalation.

### 3. Lab Environment

| Component | Details |
|---|---|
| Target OS | Ubuntu 14.10 |
| Architecture | 32-bit |
| Attacker OS | Kali Linux |
| Web Server | Apache 2.4.10 |
| FTP | vsftpd 3.0.2 |
| SSH | OpenSSH 6.6.1p1 |
| Web Technology | PHP |
| Virtualization | Oracle VirtualBox |

*These are the recorded development versions. Security patch status is not implied.*

### 4. Project Architecture

The environment consists of two virtual machines:

**Attacker Machine**
- Kali Linux
- Network enumeration and testing tools.
- Used to investigate and interact with the target.

**Target Machine**
- Ubuntu 14.10 (32-bit).
- FTP, HTTP and SSH services.
- Custom corporate website.
- Digital evidence and privilege-escalation challenges.

### 5. Challenge Overview

The challenge is divided into multiple connected stages:

1. Anonymous FTP access.
2. Corporate website investigation.
3. Archive password recovery.
4. Digital evidence analysis.
5. Internal dispatch access.
6. Initial access through a PHP reverse shell.
7. SSH login as the `blackout` user.
8. Linux kernel privilege escalation.
9. Root flag retrieval.

### 6. Expected Outcome

Participants complete the investigation by progressing through the different challenge stages and obtaining root access to the target machine.

### 7. Project Scope

This machine is designed as an isolated educational cybersecurity lab for authorized testing and CTF practice.

It demonstrates Linux administration, web security concepts, digital investigation techniques and privilege-escalation challenges.

### 8. Project Status

The custom machine has been developed. Documentation, screenshots and final validation are being organized for publication.
