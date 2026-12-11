# Upgrade from the previous CareOrbit Dynamic ZIP

1. Back up the current database and the whole website first.
2. Upload the new files, keeping your existing `config/config.php` unchanged.
3. In phpMyAdmin, select the existing CareOrbit database and import `database-upgrade-existing.sql` exactly once. This migration is for the earlier Dynamic ZIP schema (which did not have `users.phone`).
4. Generate a new 32-byte encryption key on your hosting terminal (or local PHP CLI):

   ```bash
   php -r "echo base64_encode(random_bytes(32)), PHP_EOL;"
   ```

5. Edit the existing private `config/config.php` and add these keys inside its returned PHP array. Replace all placeholders with your own values; never paste credentials into public chat:

   ```php
   'app_key' => 'PASTE_THE_GENERATED_BASE64_KEY_HERE',
   'consultation_fee' => '500.00',
   'sslcommerz' => ['enabled' => false, 'sandbox' => true, 'store_id' => '', 'store_passwd' => ''],
   'mail' => ['enabled' => false, 'host' => '', 'port' => 587, 'encryption' => 'tls', 'username' => '', 'password' => '', 'from_email' => 'no-reply@your-domain.com', 'from_name' => 'CareOrbit'],
   'sms' => ['enabled' => false, 'endpoint' => '', 'api_key' => '', 'to_field' => 'to', 'message_field' => 'message', 'key_field' => 'api_key'],
   ```

6. Ensure `private_uploads/` exists and is protected by its `.htaccess`; keep it private. If upgrading, create it if absent.
7. Install Composer dependencies (`composer install --no-dev --optimize-autoloader`) for SMTP support. Alternatively, PHP `mail()` fallback requires a working mail transport on your host.
8. Configure provider credentials and test in sandbox. Do not enable live payment until SSLCOMMERZ activates your merchant account and you have verified callbacks/IPN.
9. Enable HTTPS and verify the deployed site before storing any real medical data.

**Important:** Do not generate a new `app_key` after records have been uploaded. Changing or losing it makes existing encrypted medical files unreadable. Keep a secure, separate backup of the key.
