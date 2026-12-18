<?php
// file.php
//
// Serves the login-protected PDFs and images in assets/resources/.
// Those files can't be opened by direct URL (see assets/resources/.htaccess);
// they only come out of here, after the same login check as every other page.
//
// Link to a file like this:   file.php?f=oplan
// To add a file: put it in assets/resources/ and add one line to $files below.

$files = [
    // key        => [file name,                         access level, label]
    'duty'      => ['F26duty.pdf',                       2],
    'oplan'     => ['F26oplan.pdf',                      2],
    'feedback'  => ['Fall 26 Feedback Form.pdf',         2],
    'handbook'  => ['F26handbook.pdf',                   1],
    'ori'       => ['ORI.pdf',                           1],
    'form2'     => ['form2.pdf',                         1],
    'orgchart'  => ['F26 Cadet Organizational Chart.png', 1],
];

$key = $_GET['f'] ?? '';
if (!is_string($key) || !isset($files[$key])) {
    http_response_code(404);
    exit('File not found.');
}

[$name, $poc_required_level] = $files[$key];
require_once __DIR__ . '/poc_guard.php';   // redirects to login, or exits with 401/403

$path = __DIR__ . '/assets/resources/' . $name;
if (!is_file($path)) {
    http_response_code(404);
    exit('File not found.');
}

$types = ['pdf' => 'application/pdf', 'png' => 'image/png', 'jpg' => 'image/jpeg'];
$ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

header('Content-Type: ' . ($types[$ext] ?? 'application/octet-stream'));
header('Content-Length: ' . filesize($path));
header('Content-Disposition: inline; filename="' . str_replace('"', '', $name) . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($path);
