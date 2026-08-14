<?php
// poc_config.php

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

// Ensure token storage exists in the session
if (!isset($_SESSION['poc_tokens'])) {
    $_SESSION['poc_tokens'] = [];
}

define('POC_PASSWORD', 'godfather'); // Change to your password