# 08 – SSH Access

## Overview

This folder documents the SSH access stage of HUDSON TECHNOLOGIES – BLACKOUT.

After obtaining the initial shell as `www-data`, participants investigate the available system information and identify the intended SSH user account.

The next stage uses SSH authentication to access the Linux account `blackout`.

## SSH Service Information

| Property | Details |
|---|---|
| Service | OpenSSH |
| Port | 22 |
| Intended User | `blackout` |
| Purpose | User-level Linux access |

## Challenge Progression

1. Begin with the initial `www-data` shell.
2. Investigate the Linux environment.
3. Identify the intended SSH account.
4. Recover the required authentication information from the challenge.
5. Establish an SSH session as `blackout`.
6. Verify the current user and permissions.

## Screenshots

Screenshots may include:

1. SSH service discovery.
2. SSH login attempt (hide credentials).
3. Successful SSH connection.
4. Current user verification.
5. User permission inspection.
6. Sudo permission check.

## Objective

Establish authenticated SSH access as `blackout` and prepare for the final Linux privilege escalation stage.

## Security Note

Do not publish actual passwords, private keys, recovered credentials, or sensitive authentication information.

## Disclaimer

SSH testing must be performed only against the isolated CTF machine.
