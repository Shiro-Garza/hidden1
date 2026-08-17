<?php
// poc_guard.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('POC_GUARD_ACTIVE', true); // Marks this page as protected, so footer.php knows to enforce login

// Safely ignore asset files completely
$requested_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$extension = strtolower(pathinfo($requested_path, PATHINFO_EXTENSION));
$asset_extensions = ['css', 'js', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'ico', 'woff', 'woff2', 'ttf'];

if (in_array($extension, $asset_extensions)) {
    return;
}

$token = $_GET['poc_token'] ?? $_POST['poc_token'] ?? null;
$is_authenticated = false;

if ($token && isset($_SESSION['poc_tokens'][$token])) {
    $is_authenticated = true;
    $_SESSION['poc_tokens'][$token] = time();
}

if (!$is_authenticated) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    $target = urlencode($_SERVER['REQUEST_URI']);
    header('Location: poc_login.php?target=' . $target);
    exit;
}