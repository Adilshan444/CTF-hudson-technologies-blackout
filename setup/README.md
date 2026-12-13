# Lab Setup – HUDSON TECHNOLOGIES BLACKOUT

## 1. Overview

This folder contains setup documentation for the HUDSON TECHNOLOGIES – BLACKOUT Linux CTF machine.

The machine is designed to run inside an isolated virtual environment for cybersecurity learning and CTF practice.

## 2. Lab Environment

| Component | Details |
|---|---|
| Virtualization | Oracle VirtualBox |
| Target OS | Ubuntu 14.10 |
| Architecture | 32-bit |
| Attacker OS | Kali Linux |
| Network | Host-only Adapter (recommended) |

## 3. Required Software

- Oracle VirtualBox
- Ubuntu 14.10 virtual machine
- Kali Linux virtual machine

## 4. Network Configuration

The target and attacker machines should communicate through an isolated virtual network.

A Host-only Adapter is recommended for the CTF environment.

Avoid exposing the vulnerable target directly to the public internet.

## 5. Target Services

| Service | Port |
|---|---:|
| FTP | 21 |
| SSH | 22 |
| HTTP | 80 |

## 6. Challenge Environment

The target machine includes:

- Anonymous FTP access.
- Apache and PHP web application.
- Digital evidence files.
- Internal dispatch upload functionality.
- Linux user-level access.
- Intended privilege escalation stage.

## 7. Verification

Before starting the challenge, verify:

- [ ] Ubuntu virtual machine boots successfully.
- [ ] Network connectivity works between Kali and Ubuntu.
- [ ] FTP service is running.
- [ ] SSH service is running.
- [ ] Apache web server is running.
- [ ] Website loads successfully.
- [ ] Evidence files are accessible.
- [ ] Challenge stages work as intended.

## 8. Security Warning

Ubuntu 14.10 is an end-of-life operating system.

This machine is intentionally vulnerable and must be used only in an isolated virtual lab. Do not expose it to the public internet.

## 9. Project Status

Setup documentation is being prepared. Final configuration and challenge functionality should be validated before distributing the virtual machine.
