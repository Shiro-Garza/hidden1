<?php
// poc_guard.php
//
// Usage on a protected page (set the level BEFORE including the guard):
//
//   $poc_required_level = 1;   // standard password or admin password (default)
//   $poc_required_level = 2;   // admin password only
//   require_once 'poc_guard.php';

require_once __DIR__ . '/poc_config.php';

define('POC_GUARD_ACTIVE', true); // Marks this page as protected, so footer.php knows to enforce login

// Safely ignore asset files completely
$requested_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$extension = strtolower(pathinfo($requested_path, PATHINFO_EXTENSION));
$asset_extensions = ['css', 'js', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'ico', 'woff', 'woff2', 'ttf'];

if (in_array($extension, $asset_extensions)) {
    return;
}

// URL path of the folder this guard lives in (the site root), so redirects to the login
// page work from any subfolder (for example /lrs-store/) and can't loop.
$poc_docroot   = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$poc_here      = str_replace('\\', '/', __DIR__);
$poc_root      = ($poc_docroot !== '' && strpos($poc_here, $poc_docroot) === 0) ? substr($poc_here, strlen($poc_docroot)) : '';
$poc_login_url = rtrim($poc_root, '/') . '/poc_login.php';

$required_level = isset($poc_required_level) ? (int) $poc_required_level : POC_LEVEL_STANDARD;
$current_level  = poc_current_level();

// Refresh the token's last-seen time if it's valid
$token = $_GET['poc_token'] ?? $_POST['poc_token'] ?? null;
if ($current_level > 0 && is_string($token) && is_array($_SESSION['poc_tokens'][$token] ?? null)) {
    $_SESSION['poc_tokens'][$token]['time'] = time();
}

$is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
    && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// Not logged in at all -> login page
if ($current_level === 0) {
    if ($is_ajax) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    $target = urlencode($_SERVER['REQUEST_URI']);
    header('Location: ' . $poc_login_url . '?target=' . $target);
    exit;
}

// Logged in, but not high enough for this page
if ($current_level < $required_level) {
    http_response_code(403);

    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Strip the current token so the login page doesn't bounce straight back here
    $target = urlencode($_SERVER['REQUEST_URI']);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Access Denied | Detachment 842</title>
        <style>
            body { font-family: Roboto, Arial, sans-serif; background: #F4F7FA; color: #172033;
                   display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
            .box { background: #fff; border: 1px solid #D9E0EA; border-left: 3px solid #00308F;
                   padding: 40px; max-width: 380px; text-align: center; }
            a { color: #00308F; font-weight: bold; }
        </style>
    </head>
    <body>
        <div class="box">
            <h2>Access Denied</h2>
            <p>Your password doesn't grant access to this page.</p>
            <p><a href="<?php echo htmlspecialchars($poc_login_url, ENT_QUOTES); ?>?target=<?php echo $target; ?>">Log in with a different password</a></p>
        </div>
    </body>
    </html>
    <?php
    exit;
}