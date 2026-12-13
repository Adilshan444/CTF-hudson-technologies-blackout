# 07 – Reverse Shell

## Overview

This folder documents the initial shell access stage of HUDSON TECHNOLOGIES – BLACKOUT.

After investigating the internal dispatch page and its upload functionality, participants proceed to the web server access stage.

The intended initial shell account is `www-data`.

## Environment

| Property | Details |
|---|---|
| Target | Ubuntu 14.10 |
| Initial Account | `www-data` |
| Web Server | Apache |
| Application | PHP |
| Access Type | Reverse shell |

## Challenge Progression

1. Investigate the internal dispatch page.
2. Examine the file upload functionality.
3. Understand the server-side upload behaviour.
4. Reach the intended initial shell stage.
5. Identify the current Linux user.
6. Begin local system enumeration.

## Screenshots

Screenshots may include:

1. Upload interface.
2. Upload response.
3. Listener waiting for a connection.
4. Successful shell connection.
5. Current user verification.
6. Initial system information.

## Objective

Obtain and verify the intended initial access as `www-data`, then investigate the Linux environment for the next challenge stage.

## Security Note

Do not upload working reverse-shell payloads, private IP information, credentials, or sensitive terminal output to the public repository.

## Disclaimer

All reverse-shell testing must remain inside the isolated CTF virtual environment and be performed only on systems you own or are authorized to test.
