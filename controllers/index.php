<?php
require_once __DIR__ . '/../models/admin_access.php';

sendPrivateNoStore();
startAppSession();

function adminLoginResult(?string $error = null, int $status = 200, ?string $message = null): never
{
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        $payload = $error === null ? ['success' => true] : ['success' => false, 'error' => $error, 'message' => $message];
        sendAccessJson($payload, $status);
    }

    if ($error !== null) {
        $_SESSION['admin_login_error'] = $error;
    }
    header('Location: ' . appBasePath(), true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: ' . appBasePath(), true, 303);
    exit;
}

$identifier = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
if (!is_string($identifier) || trim($identifier) === '' || !is_string($password) || $password === '') {
    adminLoginResult('missing', 422, 'Enter your email address or username and password.');
}

try {
    require_once __DIR__ . '/../models/dbconn.php';
    $admin = findAdminForLogin($conn, trim($identifier));
    if (!$admin || $admin['status'] !== 'Active' || !matchesPasswordHash($password, $admin['password'])) {
        adminLoginResult('invalid', 401, 'The email address, username, or password did not match.');
    }
    if (!in_array($admin['role'], ['Admin', 'Super Admin'], true)) {
        adminLoginResult('restricted', 403, 'This account does not have access to the admin portal.');
    }
    openAdminSession($admin);
} catch (Throwable $error) {
    error_log('Admin sign-in failed: ' . $error->getMessage());
    adminLoginResult('unavailable', 503, 'Sign-in could not finish. Please try again.');
}

try {
    $update = $conn->prepare('UPDATE admins SET last_login = NOW() WHERE admin_id = ?');
    $update->execute([$_SESSION['admin_id']]);
    $update->close();

    if ($admin['role'] === 'Super Admin') {
        require_once __DIR__ . '/../models/notifications.php';
        createNotification(
            'Super Admin Login Detected',
            $_SESSION['admin_name'] . ' signed in to the Tricycle Franchise System on ' . date('F j, Y \a\t g:i A') . '.',
            'Admin',
            'info',
            $_SESSION['admin_email'],
            $_SESSION['admin_id'],
            'super_admin_login'
        );
    }
} catch (Throwable $error) {
    error_log('Admin sign-in bookkeeping failed: ' . $error->getMessage());
}

adminLoginResult();
