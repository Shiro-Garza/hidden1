<?php
// tools/make-password-hash.php
// Usage (command line only):  php tools/make-password-hash.php
// Prints a hash to paste into poc_secrets.php. The password is never saved anywhere.

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

fwrite(STDOUT, "Type the new password, then press Enter (it will be visible): ");
$password = trim((string) fgets(STDIN));

if (strlen($password) < 12) {
    fwrite(STDERR, "Too short. Use at least 12 characters (a few random words is fine).\n");
    exit(1);
}

echo password_hash($password, PASSWORD_DEFAULT) . PHP_EOL;
