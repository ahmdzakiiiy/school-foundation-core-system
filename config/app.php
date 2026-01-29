<?php
/**
 * Application Configuration
 */

return [
    'name' => 'Sistem Informasi Yayasan SDIT',
    'env' => 'development',
    'debug' => true,
    'url' => 'http://sekolahit.test',
    'base_path' => '',
    
    // Session configuration
    'session' => [
        'name' => 'SDIT_SESSION',
        'lifetime' => 1800, // 30 minutes in seconds
        'secure' => false,  // Set to true in production with HTTPS
        'httponly' => true,
        'samesite' => 'Lax',
    ],
    
    // Database configuration
    'database' => [
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'sekolah_it',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
    ],
    
    // Security settings
    'security' => [
        'password_min_length' => 8,
        'csrf_token_lifetime' => 3600, // 1 hour
    ],
];
