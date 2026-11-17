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

// ---------------------------------------------------------------
// Access levels (higher number = more access)
// ---------------------------------------------------------------
define('POC_LEVEL_STANDARD', 1);
define('POC_LEVEL_ADMIN', 2);

// One password per level. Change both.
define('POC_PASSWORD_STANDARD', 'bestinblue');
define('POC_PASSWORD_ADMIN', 'godfather');

/**
 * Returns the access level an entered password unlocks (0 = no match).
 * Both comparisons always run so timing doesn't reveal which one matched.
 */
function poc_level_for_password(string $entered): int
{
    $level = 0;

    if (hash_equals(POC_PASSWORD_ADMIN, $entered)) {
        $level = max($level, POC_LEVEL_ADMIN);
    }
    if (hash_equals(POC_PASSWORD_STANDARD, $entered)) {
        $level = max($level, POC_LEVEL_STANDARD);
    }

    return $level;
}

/**
 * Returns the access level of the token in the current request (0 = none/invalid).
 */
function poc_current_level(): int
{
    $token = $_GET['poc_token'] ?? $_POST['poc_token'] ?? null;

    if (!$token || !is_string($token) || !isset($_SESSION['poc_tokens'][$token])) {
        return 0;
    }

    $entry = $_SESSION['poc_tokens'][$token];

    // Older tokens were stored as a bare timestamp; treat them as standard access
    if (!is_array($entry)) {
        return POC_LEVEL_STANDARD;
    }

    return (int) ($entry['level'] ?? 0);
}

/**
 * Handy inside pages: if (poc_has_level(POC_LEVEL_ADMIN)) { ...admin-only content... }
 */
function poc_has_level(int $required): bool
{
    return poc_current_level() >= $required;
}