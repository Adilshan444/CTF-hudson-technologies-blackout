# FTP Service Configuration

## 1. Overview

This document describes the FTP service configuration used in the HUDSON TECHNOLOGIES – BLACKOUT CTF machine.

The FTP service allows participants to connect to the target and investigate the available files.

## 2. Service Information

| Property | Details |
|---|---|
| Service | FTP |
| FTP Server | vsftpd |
| Version | 3.0.2 |
| Port | 21 |
| Protocol | TCP |
| Access Type | Anonymous |

## 3. FTP Server

The machine uses **vsftpd (Very Secure FTP Daemon)** as its FTP server.

The service is configured to provide anonymous access for the initial investigation stage.

## 4. Configuration File

The main vsftpd configuration file is:

```text
/etc/vsftpd.conf
```

This file controls FTP service settings, including anonymous access, local user access, and directory permissions.

## 5. FTP Directory

The challenge FTP directory is:

```text
/srv/ftp/
```

It contains the following narrative files:

```text
/srv/ftp/
├── readme.txt
└── incident_report.txt
```

## 6. Service Verification

The FTP service can be checked using:

```bash
sudo systemctl status vsftpd
```

The listening port can be inspected using:

```bash
sudo ss -lntp
```

## 7. Challenge Purpose

The FTP service is the initial entry point for the challenge investigation.

Participants must identify the service, connect to it, and inspect the available corporate documents.

## 8. Security Note

This configuration is intended for an isolated CTF virtual machine. The target uses an end-of-life operating system and must not be exposed to the public internet.

*Note: Verify the final service configuration and directory permissions against the actual virtual machine before publishing this document.*
