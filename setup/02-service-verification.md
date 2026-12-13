# Service Verification and Machine Preparation

## 1. Overview

This document describes the service verification process for the HUDSON TECHNOLOGIES – BLACKOUT CTF machine.

Before releasing the machine for CTF practice, the target environment should be checked to ensure that the required services and website are functioning correctly.

## 2. Required Services

The machine is intended to provide the following services:

| Service | Port | Purpose |
|---|---:|---|
| FTP | 21 | Anonymous file access |
| SSH | 22 | Linux user authentication |
| HTTP | 80 | Corporate web application |

## 3. Service Status Verification

On the Ubuntu target, check the FTP service:

```bash
sudo systemctl status vsftpd
```

Check SSH:

```bash
sudo systemctl status ssh
```

Check Apache:

```bash
sudo systemctl status apache2
```

## 4. Listening Port Verification

Use the following command to inspect listening network services:

```bash
sudo ss -lntp
```

Confirm that the intended services are listening on their expected ports.

## 5. Website Verification

Open the target IP address in a browser:

```text
http://<TARGET_IP>/
```

Verify the following website routes:

- `/`
- `/incident/`
- `/archive/`
- `/evidence/`
- `/internal/dispatch/`

Check that the website pages load and the investigation flow behaves as intended.

## 6. FTP Verification

Verify that:

- Anonymous FTP login works.
- The expected narrative files are available.
- Files can be downloaded.
- Anonymous write access is disabled.

## 7. SSH Verification

Verify that:

- SSH is reachable.
- The intended `blackout` account can authenticate.
- The account has the intended permissions.
- No unintended administrative privileges are available.

## 8. Final Challenge Validation

Before releasing the machine, test the complete intended challenge progression:

1. Network enumeration.
2. Anonymous FTP investigation.
3. Corporate website investigation.
4. Archive clue analysis.
5. Digital evidence investigation.
6. Internal dispatch authentication.
7. Initial shell access.
8. SSH user access.
9. Intended Linux privilege escalation.

Record any failed or unverified stages rather than describing them as completed.

## 9. Snapshot and Recovery

Create a clean VirtualBox snapshot after completing the machine configuration.

The snapshot can be used to restore the original challenge state after testing or competition attempts.

## 10. Security Warning

Ubuntu 14.10 is an end-of-life operating system.

Keep the vulnerable machine isolated from public networks. Use it only for authorized cybersecurity education and CTF practice.

## 11. Final Status

The machine should be considered ready for competition only after the complete attack path has been tested successfully on a clean snapshot.
