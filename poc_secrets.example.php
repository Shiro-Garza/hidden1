<?php
// poc_secrets.example.php
//
// 1. Copy this file to poc_secrets.php (that copy is git-ignored, never commit it).
// 2. Put a password HASH (not the password itself) on each line below.
// 3. Make a hash by running this from the project folder:
//        php tools/make-password-hash.php
//
// Use two different, long passwords (a few random words works well).
// Change them every semester and whenever a staff member leaves.

return [
    'standard_hash' => 'PASTE_HASH_FOR_STANDARD_POC_PASSWORD_HERE',
    'admin_hash'    => 'PASTE_HASH_FOR_ADMIN_PASSWORD_HERE',
];
