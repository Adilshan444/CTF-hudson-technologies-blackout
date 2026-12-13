# Linux Privilege Escalation

## 1. Overview

The final stages of **HUDSON TECHNOLOGIES – BLACKOUT** focus on Linux privilege escalation.

After gaining initial access through the web application, the attacker obtains a shell as the `www-data` user. The next objective is to identify the available users, understand the system's privilege configuration, access the intended SSH account, and investigate the final privilege escalation challenge.

The intended progression is:

```text
Web Application
      |
      v
www-data shell
      |
      v
System enumeration
      |
      v
SSH access as blackout
      |
      v
Privilege escalation investigation
      |
      v
Root access
```

## 2. Initial Access – www-data

The web application upload functionality is part of the challenge's initial access path.

After successfully reaching the upload stage, the attacker obtains a shell running under the web server account:

```text
www-data
```

This account is used by the web server to handle application-related operations. It is not intended to provide unrestricted system access.

The attacker should investigate the account's permissions and the system environment before moving to the next stage.

## 3. User Account – blackout

The machine contains a dedicated Linux user account named:

```text
blackout
```

This account is intended to provide the next stage of access through SSH.

The challenge requires the attacker to identify the relevant credentials from the available investigation evidence.

**Important:** Do not publish actual usernames and passwords together with any recovered secrets or working credentials in this public documentation.

## 4. SSH Access

SSH provides the intended remote login path for the `blackout` account.

| Property | Configuration |
|---|---|
| Service | OpenSSH |
| Port | 22 |
| Intended account | blackout |
| Purpose | User-level system access |

SSH is an access stage in this challenge, not an intended SSH service exploitation challenge.

The exact authentication configuration and package security status should be verified on the final machine before publication.

## 5. Sudo Permissions

The `blackout` account is intended to operate without sudo privileges.

This means the user should not have unrestricted administrative access through sudo.

The privilege escalation stage requires further investigation of the system rather than relying on sudo access.

## 6. GCC Permission Restriction

A permission restriction was configured to prevent the `www-data` account from executing the configured GCC compiler binary.

The relevant compiler path is:

```text
/usr/bin/gcc-4.9
```

The ACL configuration used during development was:

```bash
setfacl -m u:www-data:--- /usr/bin/gcc-4.9
```

The intended result was:

- `www-data` cannot execute the restricted GCC binary.
- The `blackout` account can execute GCC, subject to its normal permissions.
- The ACL can be inspected using `getfacl`.

Example verification command:

```bash
getfacl /usr/bin/gcc-4.9
```

### Important limitation

This ACL restricts access to one compiler binary. It does not prevent every possible compilation method, execution of precompiled binaries, or all privilege escalation techniques.

It should therefore be documented as a specific challenge configuration, not as a complete security boundary.

## 7. AppArmor Configuration

AppArmor was enabled on the machine during development.

The system showed loaded and enforcing profiles during the configuration checks. However, an Apache-specific AppArmor profile had not been confirmed.

The final machine should be checked again to document the exact profiles and enforcement state.

## 8. Kernel Privilege Escalation

The final challenge stage is intended to involve Linux kernel privilege escalation.

The attacker must investigate the operating system, kernel version, architecture, and available system configuration to determine whether the intended escalation route is applicable.

Recorded development environment:

| Property | Value |
|---|---|
| Operating system | Ubuntu 14.10 |
| Architecture | 32-bit |
| Kernel version | 3.16.0-23-generic |
| Intended final privilege | root |

The exact exploit and its compatibility must be validated against the final virtual machine before this section is treated as a confirmed walkthrough.

**Lab note:** Ubuntu 14.10 is end-of-life. Keep this vulnerable machine isolated and do not expose it to the public internet.

## 9. Final Objective – Root Access

The final objective is to obtain root-level access to the machine and locate the final challenge flag.

Expected result:

```text
root.txt
```

The actual flag value is intentionally excluded from this public documentation.

## 10. Challenge Learning Outcomes

This stage is designed to introduce:

- Linux user and group permissions.
- Sudo privilege enumeration.
- ACL inspection and configuration.
- Compiler execution permissions.
- SSH authentication.
- AppArmor awareness.
- Linux kernel and architecture enumeration.
- Privilege escalation methodology.

## 11. Verification Status

Before publishing the final challenge walkthrough, verify:

- [ ] Initial shell runs as `www-data`.
- [ ] `blackout` SSH login works with the intended credentials.
- [ ] `blackout` has no unintended sudo privileges.
- [ ] GCC ACL behaves as expected for both accounts.
- [ ] AppArmor profile status is documented accurately.
- [ ] The intended kernel escalation works on a clean copy of the final VM.
- [ ] Root access and `root.txt` are confirmed.

## 12. Security and Disclaimer

This machine is designed for controlled cybersecurity education and CTF practice.

All testing should take place in an isolated virtual lab with systems owned by the author or explicitly authorized for testing.

The machine uses an end-of-life operating system and must not be deployed as a public-facing server.
