# 02 – Project Storyline 

# HUDSON TECHNOLOGIES – BLACKOUT

## 1. Background

In October 2015, Hudson Technologies experienced a serious security incident.

Several internal systems suddenly became unavailable, and important company records went missing.

Daniel Morgan, the company's system administrator responsible for maintaining its IT infrastructure, disappeared following the incident.

The company initiated an internal investigation to understand what had happened. However, several records were missing, and access to important internal systems was restricted.

Sarah Mitchell, who had previously worked with the IT department, was also mentioned in the investigation records.

The incident was officially named **BLACKOUT**.

Years later, an attacker discovers the company's abandoned server and begins investigating the incident.

## 2. The Investigation Begins

### Stage 1 – Anonymous FTP

The attacker discovers an FTP service running on the target machine.

The server allows anonymous access.

After connecting, the attacker discovers two text files:

- `readme.txt`
- `incident_report.txt`

These documents provide background information about Hudson Technologies and the unresolved security incident.

### Stage 2 – Corporate Website

During further investigation, the attacker discovers the company's corporate website.

Initially, the website appears to be a normal corporate portal. However, it contains internal pages associated with the incident.

The attacker investigates the website to uncover the company's archived records.

### Stage 3 – Archive Investigation

The investigation leads to encoded information associated with the incident.

The attacker discovers two Base64-encoded fragments.

After decoding the fragments and combining the resulting hexadecimal values, the attacker obtains the keyword:

**SHADOW**

This keyword provides access to the next stage of the investigation.

### Stage 4 – Digital Evidence

Inside the evidence archive, the attacker discovers two files:

- `photograph.jpg`
- `recording.wav`

Both files contain information that requires further investigation.

The photograph contains information leading to an internal dispatch page.

The audio recording contains a hidden password required for the next stage.

This challenge introduces digital forensics and steganography concepts.

### Stage 5 – Internal Dispatch

Using the information recovered from the digital evidence, the attacker locates the internal dispatch page.

The recovered password allows access to the page.

Inside the page, the attacker discovers a file-upload feature.

By investigating the upload functionality, the attacker establishes a PHP reverse-shell connection to the target server.

The initial access is obtained as the Apache web server account:

`www-data`

### Stage 6 – SSH Access

After obtaining initial access, the attacker investigates the Linux system.

Further investigation reveals credentials for the restricted Linux account:

`blackout`

Using these credentials, the attacker connects to the machine through SSH.

This provides an interactive shell for further system investigation.

### Stage 7 – Privilege Escalation

Although the attacker has obtained SSH access, the `blackout` account does not have administrative privileges.

The attacker investigates the Linux environment and identifies the intended kernel privilege-escalation challenge.

After successfully completing the challenge, the attacker obtains root access.

### Stage 8 – Final Objective

With root access, the attacker retrieves the final flag:

`root.txt`

The investigation is complete.

The attacker has successfully progressed from anonymous FTP access to full administrative access on the Hudson Technologies server.

## 3. Complete Investigation Sequence

| Stage | Challenge | Result |
|---|---|---|
| 01 | Anonymous FTP | Initial information |
| 02 | Corporate website | Internal investigation |
| 03 | Archive decoding | SHADOW keyword |
| 04 | Digital evidence | Hidden information |
| 05 | Internal dispatch | Access to upload page |
| 06 | PHP reverse shell | www-data access |
| 07 | SSH authentication | blackout access |
| 08 | Kernel privilege escalation | Root access |
| 09 | Final objective | root.txt |

## 4. Storyline Objective

The main objective of the BLACKOUT storyline is to provide an interconnected cybersecurity investigation experience.

Each stage introduces a different security concept and requires the participant to investigate the available information before progressing.

Rather than presenting unrelated vulnerabilities, the challenge connects network enumeration, web application security, digital forensics and Linux privilege escalation through a single fictional corporate incident.

## 5. Conclusion

HUDSON TECHNOLOGIES – BLACKOUT transforms a traditional Linux exploitation challenge into a story-driven CTF experience.

The participant begins with limited information and gradually uncovers the investigation until obtaining root access to the target machine.

The project is intended for educational purposes and authorized cybersecurity training in an isolated virtual lab environment.
