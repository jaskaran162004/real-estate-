<?php
// KolkataCommercials JWT Configuration
// Defines security secrets and token expiry times

return [
    'secret' => getenv('JWT_SECRET') ?: 'kolkatacommercials_secure_jwt_secret_key_2026_987654321',
    'expiry' => getenv('JWT_EXPIRY') ?: 86400, // 24 Hours in seconds
    'algorithm' => 'HS256'
];
