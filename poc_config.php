<?php
// poc_config.php
//
// Session setup, access levels, password checking, login throttling and
// redirect-target safety for the POC login system.
//
// PASSWORDS ARE NOT STORED IN THIS FILE.
// They live (as hashes) in poc_secrets.php, which is git-ignored.
// See poc_secrets.example.php and README.md ("First-time setup").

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

// ---------------------------------------------------------------
// Password hashes (from poc_secrets.php, never committed)
// ---------------------------------------------------------------
$poc_secrets_file = __DIR__ . '/poc_secrets.php';
if (!is_file($poc_secrets_file)) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    exit("POC login is not configured.\n"
       . "Copy poc_secrets.example.php to poc_secrets.php and set the two password hashes.\n"
       . "See README.md, First-time setup.");
}
$poc_secrets = require $poc_secrets_file;
define('POC_HASH_STANDARD', (string) ($poc_secrets['standard_hash'] ?? ''));
define('POC_HASH_ADMIN',    (string) ($poc_secrets['admin_hash'] ?? ''));
unset($poc_secrets, $poc_secrets_file);

/**
 * Returns the access level an entered password unlocks (0 = no match).
 * Both checks always run so timing doesn't reveal which one matched.
 */
function poc_level_for_password(string $entered): int
{
    $level = 0;

    $is_admin    = POC_HASH_ADMIN !== ''    && password_verify($entered, POC_HASH_ADMIN);
    $is_standard = POC_HASH_STANDARD !== '' && password_verify($entered, POC_HASH_STANDARD);

    if ($is_admin) {
        $level = max($level, POC_LEVEL_ADMIN);
    }
    if ($is_standard) {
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

// ---------------------------------------------------------------
// Login throttling (per IP address, file based, no database needed)
// 5 wrong passwords in 15 minutes locks that address out for 15 minutes.
// ---------------------------------------------------------------
const POC_MAX_FAILS   = 5;
const POC_LOCK_WINDOW = 900; // seconds

function poc_throttle_file(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    return sys_get_temp_dir() . '/det842_login_' . hash('sha256', $ip) . '.json';
}

/** Seconds left on a lockout, or 0 if the address may try. */
function poc_throttle_remaining(): int
{
    $file = poc_throttle_file();
    if (!is_file($file)) {
        return 0;
    }
    $d = json_decode((string) @file_get_contents($file), true);
    if (!is_array($d) || (time() - ($d['first'] ?? 0)) > POC_LOCK_WINDOW) {
        @unlink($file);
        return 0;
    }
    return ($d['fails'] ?? 0) >= POC_MAX_FAILS ? max(1, POC_LOCK_WINDOW - (time() - $d['first'])) : 0;
}

function poc_throttle_fail(): void
{
    $file = poc_throttle_file();
    $d = is_file($file) ? json_decode((string) @file_get_contents($file), true) : null;
    if (!is_array($d) || (time() - ($d['first'] ?? 0)) > POC_LOCK_WINDOW) {
        $d = ['first' => time(), 'fails' => 0];
    }
    $d['fails']++;
    @file_put_contents($file, json_encode($d), LOCK_EX);
}

function poc_throttle_clear(): void
{
    @unlink(poc_throttle_file());
}

// ---------------------------------------------------------------
// Redirect safety
// ---------------------------------------------------------------

/**
 * Only allow a post-login redirect to a page on this same site.
 * Blocks absolute URLs (https://evil.example), protocol-relative URLs (//evil.example),
 * backslash tricks and control characters, so a crafted login link can never
 * send a freshly issued token to another website.
 */
function poc_safe_target(string $target, string $default = 'poc_afscs.php'): string
{
    $target = trim($target);

    if ($target === ''
        || preg_match('#^[a-z][a-z0-9+.\-]*:#i', $target)   // has a scheme (https:, javascript:, ...)
        || strpos($target, '//') === 0                        // protocol-relative
        || strpos($target, '\\') !== false
        || preg_match('/[\x00-\x1F\x7F]/', $target)) {
        return $default;
    }

    return $target;
}
