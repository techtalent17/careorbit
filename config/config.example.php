<?php
// Copy to config.php. Never commit/share real credentials.
return [
 'db_host'=>'localhost','db_name'=>'YOUR_DATABASE','db_user'=>'YOUR_DB_USER','db_pass'=>'YOUR_DB_PASSWORD',
 'app_url'=>'https://your-domain.com',
 'app_key'=>'REPLACE_WITH_32_BYTE_BASE64_KEY',
 'consultation_fee'=>'500.00',
 'sslcommerz'=>['enabled'=>false,'sandbox'=>true,'store_id'=>'','store_passwd'=>''],
 'mail'=>['enabled'=>false,'host'=>'smtp.your-provider.com','port'=>587,'encryption'=>'tls','username'=>'SMTP_USERNAME','password'=>'SMTP_PASSWORD','from_email'=>'no-reply@your-domain.com','from_name'=>'CareOrbit'],
 // SMS adapter expects a JSON POST endpoint with configurable field names.
 'sms'=>['enabled'=>false,'endpoint'=>'','api_key'=>'','to_field'=>'to','message_field'=>'message','key_field'=>'api_key'],
];
