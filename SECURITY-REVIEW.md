# CareOrbit security review notes

## Automated checks performed for this package
- PHP syntax validation across every PHP file.
- JavaScript syntax validation for the browser scripts.
- ZIP archive integrity check.
- Manual review of payment callback validation, medical-record access checks, encryption/decryption flow, CSRF checks, role restrictions, and database parameterization.

## Implemented safeguards
- Password hashing with PHP password_hash/password_verify; session ID regeneration at login/registration.
- HttpOnly, SameSite session cookies; Secure cookie flag when HTTPS is active.
- CSRF token checks on state-changing API operations and logout.
- Login attempt throttling by email/IP hash.
- PDO prepared statements; role and ownership checks.
- Medical uploads restricted by MIME inspection, file size, random stored names, AES-256-GCM encryption and private-folder deny rules.
- SSLCOMMERZ transaction validation performed server-side; local amount, transaction ID and currency checked; risk_level=1 requires manual review.
- Security response headers and audit event logging.

## Not a professional audit / outstanding production controls
This document is not a penetration-test report, compliance certification, or guarantee. No external security firm has audited this deployment. Before real patient data or live payments, a qualified independent reviewer should test the deployed domain and hosting configuration. Also configure off-site encrypted backups, encryption-key escrow, monitoring, malware scanning, incident response, rate limiting/WAF, secure SMTP/SMS secrets, privacy/consent policy, retention rules, and provider webhook/IPN settings.

## Important operator action
Keep `config/config.php` and the AES key secret. Back up the database and encrypted files together, and keep a separate protected backup of the AES key. If the key is lost, encrypted records cannot be decrypted.
