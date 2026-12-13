# 03 – Attack Path

# HUDSON TECHNOLOGIES – BLACKOUT

## 1. Overview

The BLACKOUT CTF machine follows a multi-stage attack path.

The objective is to investigate the target system, discover the available services, obtain initial access, move to the intended SSH user account and complete the Linux privilege-escalation challenge.

## 2. Network Enumeration

**Objective:** Identify the target machine and discover exposed services.

The attacker begins by identifying the target IP address and scanning the available network services.

**Tools:**
- Kali Linux
- Nmap

**Expected discovery:**
- FTP service
- HTTP service
- SSH service

## 3. FTP Enumeration

**Objective:** Investigate the FTP service and retrieve the available documents.

The target FTP service permits anonymous access.

The attacker connects to the FTP server and discovers:

- `readme.txt`
- `incident_report.txt`

Both documents provide information about the fictional Hudson Technologies incident.

**Concepts demonstrated:**
- FTP enumeration
- Anonymous authentication
- File retrieval

## 4. Web Application Investigation

**Objective:** Investigate the corporate website.

The attacker accesses the HTTP service and examines the available corporate website pages.

The website contains different investigation-related routes:

- `/`
- `/incident/`
- `/archive/`
- `/evidence/`
- `/internal/dispatch/`

The attacker investigates the available pages to understand the next stage of the challenge.

**Concepts demonstrated:**
- HTTP service enumeration
- Web application investigation
- URL and route analysis

## 5. Archive Password Recovery

**Objective:** Recover the archive keyword.

The investigation reveals two encoded fragments.

The attacker uses:

- Base64 decoding
- Hexadecimal decoding

After processing and combining the encoded information, the keyword `SHADOW` is recovered.

This keyword is used to progress to the evidence archive.

## 6. Digital Evidence Investigation

**Objective:** Investigate the two recovered evidence files.

The archive contains:

- `photograph.jpg`
- `recording.wav`

The attacker examines both files.

**Tools and concepts:**
- Audacity
- Image analysis
- Audio analysis
- Steganography

The photograph reveals information about the internal dispatch page.

The audio recording contains the password required for the next stage.

## 7. Internal Dispatch and File Upload

**Objective:** Investigate the internal dispatch application.

The attacker locates the internal dispatch page and uses the recovered password to access it.

The page contains a file-upload feature.

The attacker investigates the upload functionality and establishes initial access through a PHP reverse shell.

**Result:**

Initial access as:

`www-data`

**Concepts demonstrated:**
- File-upload security
- PHP execution
- Reverse-shell concepts

## 8. SSH Authentication

**Objective:** Obtain an interactive Linux user session.

After initial access, the attacker investigates the system and discovers the credentials associated with the intended Linux account.

The attacker connects through SSH as:

`blackout`

**Result:**

An interactive shell is obtained under the `blackout` account.

**Concepts demonstrated:**
- SSH authentication
- Linux user enumeration
- Remote command-line access

## 9. Linux Privilege Escalation

**Objective:** Obtain root privileges.

The `blackout` account does not have administrative privileges.

The attacker investigates the Linux environment and identifies the intended kernel privilege-escalation challenge.

Successful completion of this stage provides root access.

**Concepts demonstrated:**
- Linux system enumeration
- Kernel vulnerability investigation
- Privilege escalation

## 10. Final Objective

After obtaining root access, the attacker retrieves:

`root.txt`

This completes the BLACKOUT CTF challenge.

## 11. Attack Path Summary

| Stage | Activity | Result |
|---|---|---|
| 01 | Network enumeration | Target services discovered |
| 02 | FTP investigation | Documents retrieved |
| 03 | Website investigation | Internal pages discovered |
| 04 | Archive decoding | SHADOW recovered |
| 05 | Digital evidence | Hidden information recovered |
| 06 | Internal dispatch | Upload functionality investigated |
| 07 | Reverse shell | www-data access |
| 08 | SSH authentication | blackout access |
| 09 | Privilege escalation | Root access |
| 10 | Final flag | root.txt retrieved |

## 12. Conclusion

The attack path demonstrates how multiple cybersecurity concepts can be connected through a single investigation.

The challenge progresses from network enumeration and service investigation to web application security, digital forensics, initial access, SSH authentication and Linux privilege escalation.

The machine is intended for authorized educational use within an isolated virtual environment.
