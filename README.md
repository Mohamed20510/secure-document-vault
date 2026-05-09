🛡️ Secure Document Vault System
A professional-grade, web-based platform designed to securely store, manage, and verify digital documents. This project implements modern cryptographic standards and authentication mechanisms to ensure Confidentiality, Integrity, and Authenticity.
🚀 Key Features
Modern UI: Beautifully designed with Tailwind CSS, featuring a glassmorphism aesthetic and a Dark/White theme toggle.
Multi-Provider Auth: Support for traditional Email/Password login plus Real OAuth 2.0 integration with Google, Facebook, and GitHub.
Two-Factor Authentication (2FA): Mandatory security layer using TOTP (Time-based One-Time Password) via Google Authenticator.
Document Encryption: Military-grade AES-256-CBC encryption for all stored files.
Integrity Verification: SHA-256 hashing to detect any unauthorized modification of documents.
Digital Signatures: RSA-2048 signatures to prove document authenticity and origin.
File Preview: Secure, in-memory decryption for instant viewing of images and PDF files without compromising storage security.
🔐 Security Mechanisms Explained
Mechanism	Description
Bcrypt Hashing	Passwords are never stored in plain text. We use a salted Bcrypt algorithm to prevent rainbow table attacks.
AES-256-CBC	Each file is encrypted with a unique Initialization Vector (IV). Even if a hacker steals the database, the files are unreadable.
SHA-256	A unique cryptographic fingerprint is generated upon upload. The "Verify Integrity" tool re-calculates this hash to check for tampering.
RSA-2048	Provides a digital signature for each document to verify the uploader's identity.
OAuth 2.0	Secure identity verification through trusted third parties (Google, Meta, GitHub).
TLS/SSL (HTTPS)	All data in transit is encrypted, protecting against sniffing and MITM (Man-in-the-Middle) attacks.
🛠️ Tech Stack
Backend: PHP 8.x
Database: MySQL (MariaDB)
Frontend: Tailwind CSS, JavaScript (ES6+)
Server: XAMPP (Apache)
Protocols: HTTPS/TLS 1.3
⚙️ Setup & Installation
1. Project Files
Move the project folder to C:\xampp\htdocs\secure-vault\.
Ensure you have an uploads folder inside the project directory with write permissions.
2. Database Setup
Open phpMyAdmin (http://localhost/phpmyadmin).
Create a new database named secure_vault.
Import the provided database.sql file.
3. Server Configuration (PHP Extensions)
Open the XAMPP Control Panel.
Click Config (Apache row) -> PHP (php.ini).
Find and remove the semicolon ; from these lines:
extension=curl
extension=openssl
Save and Restart Apache.
4. OAuth Setup
The system is pre-configured with developer keys. Ensure your Redirect URI in Google/Meta/GitHub consoles is set to:
https://localhost/secure-vault/oauth_handler.php
🌐 Running HTTP vs. HTTPS
How to run via HTTP (Insecure)
Access the project at: http://localhost/secure-vault/
Note: Social logins (Google/Facebook) will likely fail here as they require secure connections.
Use this mode only for the Wireshark plain-text demonstration.
How to run via HTTPS (Secure - REQUIRED)
Access the project at: https://localhost/secure-vault/
When you see "Your connection is not private," click Advanced.
Click Proceed to localhost (unsafe).
This uses a self-signed certificate provided by XAMPP to enable TLS encryption.
📊 MITM Simulation using Wireshark
To demonstrate the importance of HTTPS (as required by Project Objective #10):
Part A: The HTTP Attack (Vulnerable)
Open Wireshark and select your Loopback Adapter (or Local Area Connection).
Apply the filter: http.request.method == "POST".
Log in to the vault using HTTP.
In Wireshark, inspect the packet. You will see the email and password in plain text within the HTML Form URL Encoded section.
Part B: The HTTPS Protection (Secure)
Apply the filter: tls.
Log in to the vault using HTTPS.
Observe that Wireshark can only see encrypted "Application Data." The user credentials and document content are completely hidden from the attacker.
👨‍💻 Developed By
[Your Team Members Names Here]
Final Project - Data Integrity and Authentication
🔐 Administrative Access (3FA System)
The system implements a Three-Factor Authentication (3FA) protocol for administrative accounts to ensure that user management and system audits are highly protected.
1. Admin Credentials (Default)
To demonstrate the Admin features, use the following identity:
Email: admin@vault.com
Password: password123
2. The 3FA Authentication Flow
Accessing the Admin Control Center requires passing through three distinct security layers:
Layer	Factor Type	Requirement
Factor 1	Knowledge	Manual login with Email and Password.
Factor 2	Possession	Verification via Google Authenticator (TOTP 6-digit code).
Factor 3	Administrative PIN	Accessing the "Control" sector requires a Level-3 Security PIN.
The Master Admin PIN for this project is: 0000
3. Step-by-Step Admin Login
Navigate to the Login page and enter the Admin credentials.
Scan the provided QR code with your phone using the Google Authenticator app.
Enter the 6-digit code shown on your phone.
Once on the Dashboard, click the "Control" link in the navigation bar.
You will be stopped by the 3FA Secure Gate. Enter the PIN 0000.
You now have access to the Admin Management View.
🛠️ Emergency Admin Recovery
If you are unable to log in due to database mismatches or 2FA sync issues during a live demo, a rescue script has been provided:
Visit: https://localhost/secure-vault/admin_fix.php
This script will automatically repair the Admin account in the database, clear broken sessions, and force-login you directly into the Admin Panel.
👥 Administrative Capabilities
Once authorized at Level-3, the Admin can perform the following:
RBAC Management: Dynamically change user roles (User, Manager, Admin) via the database.
Revoke Access: Permanently delete a user's identity and revoke their access to the vault.
Global File Audit: View a system-wide list of all encrypted documents and their respective owners.
💡 Pro-Tip for your Presentation:
When explaining this to your professor, emphasize that Factor 3 (The PIN) is stored as a Bcrypt hash in the database. Even if an attacker steals the database, they cannot "see" the PIN needed to enter the Admin Panel.