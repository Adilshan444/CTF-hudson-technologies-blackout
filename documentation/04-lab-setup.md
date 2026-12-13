# 04 – Lab Setup

# HUDSON TECHNOLOGIES – BLACKOUT

## 1. Introduction

This document explains the virtual lab environment used to develop and test the HUDSON TECHNOLOGIES – BLACKOUT CTF machine.

The environment consists of two virtual machines:

- Kali Linux – Attacker machine
- Ubuntu 14.10 (32-bit) – Target machine

Both machines are configured in Oracle VirtualBox for controlled cybersecurity testing.

## 2. Lab Requirements

### Software Requirements

| Software | Purpose |
|---|---|
| Oracle VirtualBox | Virtual machine management |
| Kali Linux | Attacker environment |
| Ubuntu 14.10 (32-bit) | Vulnerable target machine |

### Target Machine Specifications

| Component | Configuration |
|---|---|
| Operating System | Ubuntu 14.10 |
| Architecture | 32-bit |
| Web Server | Apache |
| FTP Service | vsftpd |
| SSH Service | OpenSSH |
| Web Technology | PHP |

*Hardware allocation and exact network adapter settings should be documented according to the final VirtualBox configuration.*

## 3. Virtual Machine Architecture

The lab contains two separate virtual machines.

### Attacker Machine – Kali Linux

Kali Linux is used to:

- Discover the target machine.
- Enumerate network services.
- Investigate FTP and HTTP.
- Examine digital evidence.
- Test the intended challenge path.
- Connect to the target through SSH.

### Target Machine – Ubuntu 14.10

Ubuntu hosts the custom BLACKOUT challenge environment.

The target provides:

- Anonymous FTP access.
- A custom corporate website.
- An internal evidence archive.
- A password-protected dispatch page.
- A PHP file-upload challenge.
- SSH access for the intended Linux user.
- A kernel privilege-escalation challenge.

## 4. Network Configuration

The attacker and target machines are configured as a controlled virtual lab.

The recommended setup is a VirtualBox Host-Only Network.

This allows the virtual machines to communicate with each other without exposing the intentionally vulnerable target directly to a public network.

Record the actual network configuration used in the lab:

| Machine | IP Address |
|---|---|
| Kali Linux | Add your actual IP |
| Ubuntu Target | Add your actual IP |
| Network Mode | Add your actual VirtualBox mode |

## 5. Target Services

The Ubuntu target runs the following services:

| Service | Software | Recorded Version |
|---|---|---|
| FTP | vsftpd | 3.0.2 |
| SSH | OpenSSH | 6.6.1p1 |
| HTTP | Apache | 2.4.10 |
| Web Application | PHP | Record installed version |

These services form the foundation of the multi-stage investigation.

## 6. Lab Testing

After configuring the virtual machines, the following areas should be tested:

- Network connectivity between Kali and Ubuntu.
- FTP anonymous login.
- HTTP website accessibility.
- SSH authentication.
- Internal website functionality.
- File-upload functionality.
- Intended challenge progression.
- Final root access in the isolated lab.

## 7. Safety and Isolation

The BLACKOUT machine intentionally contains vulnerable services and challenge functionality.

Therefore:

- Run the target in an isolated virtual environment.
- Do not expose vulnerable services to public networks.
- Use dedicated lab credentials.
- Do not reuse personal passwords.
- Take VirtualBox snapshots before making major configuration changes.
- Keep sensitive credentials and real challenge flags out of public documentation.

## 8. Conclusion

Oracle VirtualBox provides the isolated environment required to develop, configure and test the BLACKOUT CTF machine.

The combination of Kali Linux and Ubuntu allows the challenge to simulate a controlled attacker-target environment for practical cybersecurity learning.
