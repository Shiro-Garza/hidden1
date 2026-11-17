<?php
// poc_check.php

require_once __DIR__ . '/poc_config.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$entered = isset($data['password']) ? (string) $data['password'] : '';

$level = poc_level_for_password($entered);

if ($level > 0) {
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
    echo json_encode(['success' => false]);
}