<?php
// poc_check.php
//
// Receives the password from the login form (JSON), returns a per-tab token on success.
// Wrong guesses are throttled: see poc_throttle_* in poc_config.php.

require_once __DIR__ . '/poc_config.php';

header('Content-Type: application/json');
header('Cache-Control: no-store');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false]);
    exit;
}

$wait = poc_throttle_remaining();
if ($wait > 0) {
    http_response_code(429);
    header('Retry-After: ' . $wait);
    echo json_encode(['success' => false, 'locked' => true, 'retry_after' => $wait]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$entered = isset($data['password']) && is_string($data['password']) ? $data['password'] : '';

$level = poc_level_for_password($entered);

if ($level > 0) {
    poc_throttle_clear();

    // New session ID on privilege change; existing per-tab tokens are carried over
    session_regenerate_id(true);

    // Generate secure random per-tab token, tied to the level this password unlocked
    $tab_token = bin2hex(random_bytes(32));
    $_SESSION['poc_tokens'][$tab_token] = [
        'level' => $level,
        'time'  => time(),
    ];

    echo json_encode([
        'success' => true,
        'token'   => $tab_token,
        'level'   => $level
    ]);
} else {
    poc_throttle_fail();
    echo json_encode(['success' => false]);
}
