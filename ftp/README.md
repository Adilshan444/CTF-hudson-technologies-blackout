# FTP Documentation

## Overview

This folder contains the FTP-related documentation and configuration details for **HUDSON TECHNOLOGIES – BLACKOUT**.

The FTP service is the first investigation stage of the CTF challenge. Participants examine the exposed FTP service, investigate anonymous access, and retrieve the available corporate documents.

## Documentation Structure

### 1. FTP Service Configuration
Covers the FTP service setup, including:

- FTP server installation and configuration.
- vsftpd service information.
- Port and service details.
- FTP directory configuration.
- Service status and verification.

### 2. Anonymous Access Configuration
Explains how anonymous FTP access is configured for the challenge, including:

- Anonymous login configuration.
- Read-only access.
- FTP directory permissions.
- Available files.
- Access verification.

## FTP Service Information

| Property | Details |
|---|---|
| Service | FTP |
| Server | vsftpd |
| Version | 3.0.2 |
| Port | 21 |
| Access | Anonymous |
| Access Mode | Read-only |

## FTP Challenge Files

The FTP server provides two narrative documents:

| File | Description |
|---|---|
| `readme.txt` | Internal IT memorandum |
| `incident_report.txt` | Fictional corporate incident report |

These documents introduce the Hudson Technologies incident and provide background information for the investigation.

## Challenge Objective

The objective is to identify the FTP service, establish anonymous access, inspect the available files, and collect the information needed to continue investigating the corporate incident.

## Security Note

This FTP configuration is intentionally designed for a controlled CTF environment.

Do not expose the vulnerable lab machine to the public internet.
