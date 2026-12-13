# 09 – Linux Privilege Escalation

## Overview

This folder documents the final privilege escalation stage of HUDSON TECHNOLOGIES – BLACKOUT.

After obtaining SSH access as `blackout`, participants investigate the Linux environment and work towards the final objective: obtaining root-level access.

## Environment Information

| Property | Details |
|---|---|
| Operating System | Ubuntu 14.10 |
| Architecture | 32-bit |
| Kernel | 3.16.0-23-generic |
| Initial User | `blackout` |
| Final Privilege | root |

## Challenge Progression

1. Verify the current Linux user.
2. Enumerate system information.
3. Inspect user and file permissions.
4. Investigate the available privilege escalation path.
5. Validate the intended kernel escalation challenge.
6. Verify root-level access.

## Screenshots

Screenshots may include:

1. Current user verification.
2. Kernel information.
3. System architecture.
4. Permission enumeration.
5. Privilege escalation investigation.
6. Successful root access.
7. Final flag location (without revealing the flag value).

## Objective

Complete the final Linux privilege escalation stage and obtain root-level access to the target machine.

## Verification Note

The intended kernel escalation path must be tested successfully on the final virtual machine before claiming that the challenge is fully validated.

## Security Note

Do not publish working exploit payloads, sensitive credentials, or the actual root flag in this public repository.

## Disclaimer

This challenge is intended for isolated cybersecurity education and authorized CTF practice only.
