<?php
require_once __DIR__ . '/../models/admin_access.php';

requireAppMethod(['POST']);
sendPrivateNoStore();
startAppSession();

$data = json_decode(file_get_contents('php://input'), true);
$data = is_array($data) ? $data : $_POST;
$action = $data['action'] ?? 'login';

if ($action === 'logout') {
    appLogout();
    sendAccessJson(['success' => true], 200);
}
if ($action !== 'login') {
    sendAccessJson(['success' => false, 'message' => 'Unknown account action.'], 422);
}

$identifier = $data['username'] ?? $data['email'] ?? '';
$password = $data['password'] ?? '';
if (!is_string($identifier) || trim($identifier) === '' || !is_string($password) || $password === '') {
    sendAccessJson(['success' => false, 'message' => 'Please enter your email or username and password.'], 422);
}

try {
    require_once __DIR__ . '/../models/dbconn.php';
    $admin = findAdminForLogin($conn, trim($identifier));
    if (!$admin || $admin['role'] !== 'Admin' || $admin['status'] !== 'Active' || !matchesPasswordHash($password, $admin['password'])) {
        sendAccessJson(['success' => false, 'message' => 'Wrong password or account not found.'], 401);
    }
    openAdminSession($admin, true);
} catch (Throwable $error) {
    error_log('Legacy rider sign-in failed: ' . $error->getMessage());
    sendAccessJson(['success' => false, 'message' => 'Unable to sign in right now.'], 503);
}

sendAccessJson(['success' => true, 'name' => $_SESSION['rider_name'], 'role' => 'Admin'], 200);
