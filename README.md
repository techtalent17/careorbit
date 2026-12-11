# CareOrbit

CareOrbit is a PHP and MySQL healthcare platform starter for doctor discovery, appointments, patient dashboards, medical records, and payment integration.

## Repository layout

- `index.html`, `doctors.html`, `hospitals.html`, `diagnostics.html`, `pharmacy.html`, `ambulance.html`: public pages
- `login.html`, `register.html`, `patient-dashboard.html`, `doctor-dashboard.html`, `admin-dashboard.html`: account and dashboard pages
- `api/`: PHP API endpoints
- `assets/`: CSS, JavaScript, and image assets
- `config/config.example.php`: configuration template
- `database.sql`: fresh-install schema
- `database-upgrade-existing.sql`: one-time migration for the earlier Dynamic ZIP

The repository intentionally excludes `config/config.php`, credentials, and runtime uploads. Copy `config/config.example.php` to `config/config.php` only on your server and fill in your own values.

## Requirements



PHP 8.1+ / MySQL 5.7+ / MariaDB 10.3+. Requires PDO MySQL, cURL, OpenSSL, Fileinfo, JSON, and (for SMTP) Composer/PHPMailer. HTTPS is mandatory.

## Included integrations

### SSLCOMMERZ hosted checkout
- Server-side session creation, unique transaction IDs, IPN endpoint, server-side Order Validation API call, amount/currency/transaction ID checks, duplicate-safe paid-state update.
- Risk level 1 transactions are marked `review`, not automatically treated as paid/fulfilled.
- Sandbox is the default. You must obtain your own SSLCOMMERZ sandbox/live Store ID and Store Password and configure them in `config/config.php`.
- In the merchant panel set IPN URL to `https://YOURDOMAIN/api/payments.php?action=ipn`.
- Success/fail/cancel callbacks: `https://YOURDOMAIN/api/payments.php?action=success|fail|cancel` (each as separate URL).
- Official docs: https://developer.sslcommerz.com/doc/v4/ . Follow their current merchant onboarding and production activation requirements.

### Medical records
- Patient upload, listing and download; PDF/JPG/PNG only; 10 MB max.
- AES-256-GCM authenticated encryption at rest; random filenames; MIME validation; access checks. Patients access their own files; doctors can access only patients with an approved/completed appointment. Admin is not automatically granted clinical-record access.
- Files live in `private_uploads/` with Apache deny rules. For stronger isolation, move this folder outside the web document root and update `record_dir()` in `api/medical-records.php`.
- Back up encryption key separately and securely. Losing it means encrypted files cannot be recovered.

### Email / SMS
- Email: PHPMailer SMTP adapter is supported when Composer dependencies are installed (`composer install --no-dev --optimize-autoloader`). Configure host, port, TLS/SSL, username, password and sender in `config/config.php`. If PHPMailer is absent, the adapter falls back to PHP `mail()` (requires hosting mail transport). Email is disabled by default.
- SMS: generic JSON POST adapter; patient phone is collected at registration. Configure endpoint, API key and field names in `config/config.php` to match your SMS vendor API. Disabled by default. Different providers have different authentication/payload requirements; verify against your provider's official API.
- `send_notice()` is the central notification adapter. Wire it to relevant events after configuring the provider.

## Existing CareOrbit Dynamic database
If you already installed the previous Dynamic ZIP and need to keep its data, follow `UPGRADE-EXISTING.md`. It includes the one-time SQL migration and the required `config.php` keys (especially the encryption key). Do not rerun `setup.php` against an existing installation.

## Install
1. Create an empty MySQL DB/user in cPanel and grant privileges.
2. Upload the repository contents (the files and folders at this repository's root) into `public_html/`.
3. Visit `https://YOURDOMAIN/setup.php`, enter DB details and create the first admin.
4. Setup creates schema, a private upload directory and a unique 32-byte encryption key in `config/config.php`.
5. Delete `setup.php` immediately; confirm `config/` and `private_uploads/` are not publicly accessible.
6. Configure `app_url`, `consultation_fee`, SSLCOMMERZ sandbox credentials, SMTP and SMS provider credentials in `config/config.php`. Keep this file private and never send credentials in chat.
7. Install Composer dependencies (`composer install --no-dev --optimize-autoloader`) to enable PHPMailer. Configure SMTP host, port, encryption, username and password in the PHPMailer section before turning email on.
8. Test payment in SSLCOMMERZ sandbox first. Do not enable live mode until merchant production credentials and callbacks are verified.

## Security / production checklist
- Enforce HTTPS; use strong unique admin passwords; keep PHP and dependencies patched.
- Login throttling (8 failed attempts per email/IP in 15 minutes), CSRF-protected sign-out, prepared statements and role/ownership checks are included.
- Set secure file permissions; keep `config.php`, database backups and encryption key out of public access.
- Configure SMTP/SMS provider credentials outside source control; rotate them periodically.
- Test restore of encrypted files and database together; protect the encryption key separately.
- Configure off-site encrypted backups, retention, audit-log monitoring, rate limiting/WAF, malware scanning and incident response.
- Review local health-data privacy, consent, retention and breach-notification requirements before production.
- Have an independent professional penetration test/security and privacy review. Automated syntax checks are not a certification or guarantee.

## Important limits
- Payment credentials, merchant approval, SMTP account and SMS provider account are not included. No third-party account can be activated by this ZIP alone.
- SMS adapter requires provider-specific field mapping; some providers require a custom signature or form encoding and will need a small adapter change.
- Medical record encryption is application-level; hosting administrators can still access PHP runtime and keys. This is not a certified EHR/EMR product.
- Consultation fee defaults to BDT 500.00 and is server-side configurable. Confirm your actual fee and tax/refund policy before taking real payments.
