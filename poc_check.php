<?php
// poc_check.php

require_once __DIR__ . '/poc_config.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$entered = isset($data['password']) ? (string) $data['password'] : '';

if (hash_equals(POC_PASSWORD, $entered)) {
    // Generate secure random per-tab token
    $tab_token = bin2hex(random_bytes(32));
    $_SESSION['poc_tokens'][$tab_token] = time();

    echo json_encode([
        'success' => true,
        'token'   => $tab_token
    ]);
} else {
    echo json_encode(['success' => false]);
}