<?php

function appBasePath(): string
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $scriptFile = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '');
    $appDirectory = str_replace('\\', '/', dirname(__DIR__)) . '/';
    if (str_starts_with($scriptFile, $appDirectory)) {
        $entryFile = substr($scriptFile, strlen($appDirectory));
        if (str_ends_with($scriptName, '/' . $entryFile)) {
            $base = substr($scriptName, 0, -strlen($entryFile));
            if (preg_match('#\A/(?:[A-Za-z0-9._~%-]+/)*\z#', $base)) {
                return $base;
            }
        }
    }

    $base = preg_replace('#/(?:admin|controllers)/[^/]+$|/[^/]+$#', '/', $scriptName);
    return preg_match('#\A/(?:[A-Za-z0-9._~%-]+/)*\z#', $base) ? $base : '/';
}

function sendPrivateNoStore(): void
{
    header('Cache-Control: no-store, private, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
}

function startAppSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('TRICYCLESESSID');
    session_cache_limiter('');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => appBasePath(),
        'domain' => '',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function beginAuthenticatedSession(string $source): void
{
    startAppSession();
    if (!session_regenerate_id(true)) {
        throw new RuntimeException('Unable to begin an authenticated session.');
    }
    $_SESSION = ['login_source' => $source, 'account_authenticated' => true];
}

function appLogout(): void
{
    startAppSession();
    sendPrivateNoStore();
    $_SESSION = [];
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $params['path'],
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'],
    ]);
    session_destroy();
}

function sendAccessJson(array $payload, int $status): never
{
    sendPrivateNoStore();
    header('Content-Type: application/json; charset=utf-8');
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

function requireAppMethod(array $allowed): void
{
    if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', $allowed, true)) {
        header('Allow: ' . implode(', ', $allowed));
        sendAccessJson(['success' => false, 'message' => 'Method not allowed.'], 405);
    }
}

function rememberAdminIdentity(array $admin): void
{
    $_SESSION['admin_id'] = (int) $admin['admin_id'];
    $_SESSION['admin_username'] = $admin['username'];
    $_SESSION['admin_email'] = $admin['email'];
    $_SESSION['admin_role'] = $admin['role'];
    $_SESSION['admin_name'] = trim($admin['first_name'] . ' ' . $admin['last_name']) ?: $admin['username'];
}

function openAdminSession(array $admin, bool $riderPortal = false): void
{
    beginAuthenticatedSession('admin');
    rememberAdminIdentity($admin);
    if ($riderPortal) {
        $_SESSION['rider_id'] = $_SESSION['admin_id'];
        $_SESSION['rider_name'] = $_SESSION['admin_name'];
        $_SESSION['rider_email'] = $_SESSION['admin_email'];
    }
}

function currentAdmin(mysqli $conn): ?array
{
    startAppSession();
    $id = $_SESSION['admin_id'] ?? null;
    if (($_SESSION['account_authenticated'] ?? false) !== true
        || ($_SESSION['login_source'] ?? '') !== 'admin'
        || !is_int($id) || $id < 1) {
        return null;
    }

    $stmt = $conn->prepare("SELECT admin_id, first_name, last_name, username, email, role, status
        FROM admins WHERE admin_id = ? AND status = 'Active' LIMIT 1");
    $stmt->execute([$id]);
    $admin = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$admin || !in_array($admin['role'], ['Admin', 'Super Admin'], true)) {
        $_SESSION = [];
        return null;
    }

    rememberAdminIdentity($admin);
    return $admin;
}

function currentRider(mysqli $conn): ?array
{
    startAppSession();
    $id = $_SESSION['rider_id'] ?? null;
    if (($_SESSION['account_authenticated'] ?? false) !== true
        || ($_SESSION['login_source'] ?? '') !== 'rider'
        || !is_int($id) || $id < 1) {
        return null;
    }

    $stmt = $conn->prepare("SELECT rider_id, full_name, email FROM riders
        WHERE rider_id = ? AND status = 'Active' LIMIT 1");
    $stmt->execute([$id]);
    $rider = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$rider) {
        $_SESSION = [];
        return null;
    }

    $_SESSION['rider_name'] = $rider['full_name'];
    $_SESSION['rider_email'] = $rider['email'];
    return $rider;
}

function requireAdmin(mysqli $conn, array $roles = ['Admin', 'Super Admin']): array
{
    sendPrivateNoStore();
    try {
        $admin = currentAdmin($conn);
    } catch (Throwable $error) {
        error_log('Unable to validate administrator session: ' . $error->getMessage());
        sendAccessJson(['success' => false, 'message' => 'Unable to verify access right now.'], 503);
    }
    if (!$admin) {
        sendAccessJson(['success' => false, 'message' => 'Admin login required.'], 401);
    }
    if (!in_array($admin['role'], $roles, true)) {
        sendAccessJson(['success' => false, 'message' => 'You do not have permission for this action.'], 403);
    }
    return $admin;
}

function findAdminForLogin(mysqli $conn, string $identifier): ?array
{
    $stmt = $conn->prepare('SELECT admin_id, first_name, last_name, username, email, password, role, status
        FROM admins WHERE username = ? OR email = ? LIMIT 1');
    $stmt->execute([$identifier, $identifier]);
    $admin = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $admin;
}

function matchesPasswordHash(string $password, mixed $hash): bool
{
    return is_string($hash) && password_get_info($hash)['algo'] !== null && password_verify($password, $hash);
}
