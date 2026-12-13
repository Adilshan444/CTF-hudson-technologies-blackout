# Lessons Learned

## 1. Overview

Building **HUDSON TECHNOLOGIES – BLACKOUT** provided practical experience in designing a story-driven Linux CTF machine.

The project combines network enumeration, web application investigation, digital forensics, Linux access control, and privilege escalation into one challenge.

Rather than presenting isolated vulnerabilities, the machine uses a fictional corporate incident to connect each stage of the investigation.

## 2. Technical Skills Practised

### Network Enumeration
- Identifying exposed services and open ports.
- Understanding the purpose of FTP, SSH, and HTTP.
- Using Nmap during initial reconnaissance.

### FTP Investigation
- Understanding anonymous FTP access.
- Investigating files available through FTP.
- Using narrative documents as part of a challenge storyline.

### Web Application Investigation
- Understanding Apache and PHP-based applications.
- Working with URL routes and `.htaccess` rewrite rules.
- Investigating website content and hidden information.
- Understanding file upload functionality.

### Encoding and Digital Forensics
- Decoding Base64 and hexadecimal data.
- Investigating image-based evidence.
- Analysing WAV audio files.
- Using forensic investigation techniques to identify clues.

### Linux Administration
- Understanding Linux users and groups.
- Working with file permissions and ACLs.
- Investigating sudo permissions.
- Understanding SSH access and AppArmor status.

### Privilege Escalation
- Learning the importance of Linux system enumeration.
- Understanding kernel versions and architecture.
- Investigating the intended kernel privilege escalation stage.

## 3. Tools Used

| Tool | Purpose |
|---|---|
| Oracle VirtualBox | Virtual lab environment |
| Ubuntu 14.10 | CTF target operating system |
| Kali Linux | Attacker testing environment |
| Nmap | Network enumeration |
| FTP client | FTP investigation |
| Browser | Web application investigation |
| Netcat | Reverse shell communication |
| Audacity | Audio investigation |
| Linux ACL tools | Permission configuration |

## 4. Challenge Design Experience

One of the main goals was to make the challenge story-driven rather than a collection of unrelated tasks.

The fictional Hudson Technologies incident connects the stages of the challenge.

Each stage is designed to provide information needed to investigate the next stage:

1. FTP documents introduce the incident.
2. The corporate website provides further investigation routes.
3. Archive data contains an encoded clue.
4. Digital evidence provides additional information.
5. The internal dispatch page leads to the web access stage.
6. The Linux environment introduces SSH access.
7. The final stage focuses on privilege escalation.

## 5. Challenges During Development

The development process involved several configuration and design challenges:

- Configuring FTP anonymous access.
- Building website routes using Apache rewrite rules.
- Creating a connected investigation storyline.
- Preparing image and audio evidence.
- Configuring the upload functionality.
- Managing permissions for different Linux accounts.
- Restricting compiler access for the web server account.
- Designing the intended privilege escalation stage.

These tasks helped develop practical Linux administration and CTF design experience.

## 6. Improvements and Future Work

Possible improvements for future versions include:

- Testing the entire attack path from a clean virtual machine.
- Improving the realism of the fictional corporate website.
- Adding more forensic evidence and investigation details.
- Validating the intended kernel privilege escalation.
- Reviewing permissions and service configurations.
- Creating a complete walkthrough for competition administrators.
- Preparing a reset procedure for repeated CTF attempts.
- Adding a difficulty and scoring system for competition use.

## 7. Security Considerations

The target uses Ubuntu 14.10, an end-of-life operating system.

It is intended only for an isolated virtual lab and controlled CTF environments.

The machine should not be exposed directly to the public internet.

All challenge stages should be tested before distributing the virtual machine.

## 8. Final Reflection

This project provided an opportunity to combine Linux administration, web application concepts, network reconnaissance, digital forensics, and penetration-testing methodology into a single practical challenge.

It also provided experience in designing a fictional incident, developing investigation clues, configuring a vulnerable environment, and documenting the development process.

**HUDSON TECHNOLOGIES – BLACKOUT** represents a practical learning project focused on building and documenting a story-based Linux CTF machine.

---

**Project:** HUDSON TECHNOLOGIES – BLACKOUT  
**Category:** Linux CTF Machine  
**Difficulty:** Hard  
**Environment:** Isolated Virtual Lab
