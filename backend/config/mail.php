<?php
// KolkataCommercials SMTP Configuration
// Supports environment variables or default local SMTP credentials

return [
    'host' => getenv('SMTP_HOST') ?: 'smtp.gmail.com',
    'port' => getenv('SMTP_PORT') ?: 587,
    'username' => getenv('SMTP_USER') ?: 'thescoutstravellers@gmail.com',
    'password' => getenv('SMTP_PASS') ?: 'mfgkxxtjksdufzeq', // Spaces removed from the app password for compatibility
    'encryption' => getenv('SMTP_ENCRYPTION') ?: 'tls', // ssl or tls
    'from_email' => getenv('SMTP_FROM_EMAIL') ?: 'thescoutstravellers@gmail.com',
    'from_name' => getenv('SMTP_FROM_NAME') ?: 'KolkataCommercials'
];
