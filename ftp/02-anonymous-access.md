# Anonymous FTP Access Configuration

## 1. Overview

This document describes the anonymous FTP access configuration used in **HUDSON TECHNOLOGIES – BLACKOUT**.

Anonymous FTP allows participants to connect to the FTP service without using a personal Linux account.

This is the first access stage of the CTF investigation.

## 2. Anonymous Access

The FTP service is configured to permit anonymous login.

Participants can connect to the FTP server using an FTP client and the anonymous account.

## 3. FTP Directory

The anonymous FTP directory is:

```text
/srv/ftp/
```

The directory contains two narrative files:

```text
/srv/ftp/
├── readme.txt
└── incident_report.txt
```

## 4. Access Permissions

The intended FTP access is read-only.

Participants can:

- Connect to the FTP service.
- List the available files.
- Download the narrative documents.
- Examine the downloaded files locally.

The anonymous account is not intended to modify or upload files.

## 5. Access Verification

From the attacker machine, connect using:

```bash
ftp <TARGET_IP>
```

At the login prompt, enter:

```text
Name: anonymous
```

Then inspect the available files:

```ftp
ls
```

Download the documents:

```ftp
get readme.txt
get incident_report.txt
```

Exit the FTP session:

```ftp
bye
```

## 6. Challenge Objective

The objective is to successfully access the FTP service anonymously, retrieve both documents, and understand the background of the Hudson Technologies incident.

The documents provide narrative context for the next investigation stage.

## 7. Security Considerations

Anonymous FTP access is intentionally enabled for this controlled CTF challenge.

The service should remain restricted to the isolated virtual lab.

Do not expose this configuration to an untrusted public network.

## 8. Verification Checklist

- [ ] Anonymous login works.
- [ ] FTP directory is accessible.
- [ ] Both narrative files are visible.
- [ ] Both files can be downloaded.
- [ ] Anonymous upload is disabled.
- [ ] Anonymous write access is disabled.

*Verify these settings against the final virtual machine before releasing the challenge.*
