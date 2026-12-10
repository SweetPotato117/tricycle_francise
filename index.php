<?php
declare(strict_types=1);

require_once __DIR__ . '/models/admin_access.php';
startAppSession();
sendPrivateNoStore();

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function pendingSelection(array $query): array
{
    $group = $query['group'] ?? null;
    $request = $query['request'] ?? null;
    if (!is_string($group) || !is_string($request)
        || !preg_match('/\A[a-z0-9_@. -]{1,190}\z/i', $group)
        || !preg_match('/\A(?:franchise|driver|tricycle|owner_tricycle|renewal)-[1-9][0-9]*\z/', $request)) {
        return [];
    }
    return ['group' => $group, 'request' => $request];
}

$screenDefinitions = [
    'dashboard' => ['Admin Dashboard', 'dashboard.php'],
    'driver_management' => ['Driver Management', 'driver_management.php'],
    'tricycle_management' => ['Tricycle Management', 'tricycle_management.php'],
    'certification_generation' => ['Certificate Generation', 'certification_generation.php'],
    'franchise_management' => ['Operator Management', 'franchise_management.php'],
    'pending' => ['Pending Registrations', 'pending.php'],
    'renewals' => ['Renewals', 'renewals.php'],
    'notification' => ['Notifications', 'notification.php'],
    'account_manager' => ['Account Management', 'account_manager.php'],
];
$base = appBasePath();
$requestPath = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? $base, PHP_URL_PATH) ?: $base);
$baseRequest = $requestPath === $base;
$screen = $_GET['view'] ?? null;
$workspaceStatus = ($_GET['workspace'] ?? null) === 'status';
$bookmark = null;
if (str_starts_with($requestPath, $base)
    && preg_match('~\Aadmin/([a-z_]+)\.html\z~i', substr($requestPath, strlen($base)), $matches)) {
    $bookmark = strtolower($matches[1]);
}

if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
    header('Allow: GET, HEAD');
    http_response_code(405);
    exit;
}

$admin = null;
if (!empty($_SESSION['admin_id'])) {
    try {
        require_once __DIR__ . '/models/dbconn.php';
        $admin = currentAdmin($conn);
    } catch (Throwable $error) {
        error_log('Admin workspace session check failed: ' . $error->getMessage());
        http_response_code(503);
        exit;
    }
}
$allowedScreens = array_map(static fn(array $definition): string => $definition[0], $screenDefinitions);
if (($admin['role'] ?? '') !== 'Super Admin') unset($allowedScreens['account_manager']);

if ($workspaceStatus && $baseRequest) {
    header('Content-Type: application/json; charset=utf-8');
    if (!$admin) http_response_code(401);
    echo json_encode($admin ? ['session' => hash('sha256', session_id()), 'screens' => $allowedScreens] : []);
    exit;
}

header("Content-Security-Policy: frame-ancestors 'none'");
header('X-Frame-Options: DENY');
if ($bookmark !== null && !isset($screenDefinitions[$bookmark])) {
    http_response_code(404);
    exit;
}

if ($baseRequest && array_key_exists('view', $_GET)) {
    if (!is_string($screen) || !isset($screenDefinitions[$screen])) {
        http_response_code(404);
        exit;
    }
    if (!$admin || !isset($allowedScreens[$screen])) {
        http_response_code($admin ? 403 : 401);
        exit;
    }
    if (($_SERVER['HTTP_SEC_FETCH_DEST'] ?? '') !== 'document') {
        header("Content-Security-Policy: frame-ancestors 'self'");
        header('X-Frame-Options: SAMEORIGIN');
        session_write_close();
        define('TRICYCLE_ADMIN_VIEW', true);
        require __DIR__ . '/admin/views/' . $screenDefinitions[$screen][1];
        exit;
    }
    $bookmark = $screen;
}

if ($bookmark !== null && $admin && isset($allowedScreens[$bookmark])) {
    $selection = ['screen' => $bookmark, 'pending' => $bookmark === 'pending' ? pendingSelection($_GET) : []];
    $sessionKey = hash('sha256', session_id());
    session_write_close();
    require __DIR__ . '/views/admin_bookmark.php';
    exit;
}

if (!$baseRequest || $_GET) {
    header('Location: ' . $base, true, 303);
    exit;
}

if (!$admin) {
    $loginError = $_SESSION['admin_login_error'] ?? '';
    unset($_SESSION['admin_login_error']);
    session_write_close();
    require __DIR__ . '/views/admin_login.php';
    exit;
}

$sessionKey = hash('sha256', session_id());
session_write_close();
require __DIR__ . '/views/admin_workspace.php';
