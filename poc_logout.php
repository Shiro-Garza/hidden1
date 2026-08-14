<?php
// poc_logout.php

require_once __DIR__ . '/poc_config.php';

$revoke_token = $_POST['revoke_token'] ?? null;

if ($revoke_token && isset($_SESSION['poc_tokens'][$revoke_token])) {
    unset($_SESSION['poc_tokens'][$revoke_token]);
}

http_response_code(200);