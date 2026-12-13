# VirtualBox Configuration

## 1. Overview

This document describes the virtual machine environment used to develop and test HUDSON TECHNOLOGIES – BLACKOUT.

Oracle VirtualBox is used to run the Ubuntu target machine and Kali Linux attacker machine.

## 2. Virtual Machines

| Machine | Operating System | Purpose |
|---|---|---|
| Target | Ubuntu 14.10 (32-bit) | Vulnerable CTF machine |
| Attacker | Kali Linux | Security testing |

## 3. VirtualBox Network Configuration

The recommended network configuration is Host-only Networking.

This allows the attacker and target virtual machines to communicate within an isolated virtual network.

### Network Requirements

- Both virtual machines should use the same Host-only network.
- The target should have a reachable private IP address.
- The target should not be directly exposed to the public internet.
- Verify connectivity before starting the challenge.

## 4. Target Services

The following services are intended to be available on the target:

| Service | Port |
|---|---:|
| FTP | 21 |
| SSH | 22 |
| HTTP | 80 |

## 5. Network Verification

From Kali Linux, verify connectivity to the target:

```bash
ping <TARGET_IP>
```

Check available services:

```bash
nmap -sV <TARGET_IP>
```

Replace `<TARGET_IP>` with the actual IP address of your Ubuntu virtual machine.

## 6. Safety Precautions

- Use an isolated virtual network.
- Take a VirtualBox snapshot before testing.
- Avoid bridged networking for this intentionally vulnerable machine.
- Do not expose vulnerable services to public networks.

## 7. Verification Checklist

- [ ] Ubuntu target boots successfully.
- [ ] Kali Linux boots successfully.
- [ ] Both machines use the intended isolated network.
- [ ] Kali can reach the target.
- [ ] FTP, SSH and HTTP are accessible.
- [ ] A clean snapshot is available for resetting the challenge.

## 8. Notes

Actual VM memory, CPU allocation, network adapter names, and IP addresses should be recorded from the final VirtualBox configuration rather than assumed.
