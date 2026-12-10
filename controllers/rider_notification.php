<?php
$modelsPath = __DIR__ . '/../models';
require_once $modelsPath . '/admin_access.php';
startAppSession();
sendPrivateNoStore();
requireAppMethod(['GET', 'POST']);
header('Content-Type: application/json; charset=utf-8');

set_include_path($modelsPath . PATH_SEPARATOR . get_include_path());
require_once $modelsPath . '/functions.php';
require_once $modelsPath . '/notifications.php';

function respond($payload, $status = 200)
{
	http_response_code($status);
	echo json_encode($payload);
	exit;
}

function requestData()
{
	$raw = file_get_contents('php://input');
	$data = json_decode($raw, true);
	return is_array($data) ? $data : $_POST;
}

function formatNotification($row)
{
	return [
		'id' => (int) $row['notification_id'],
		'type' => $row['type'] ?? 'Franchise',
		'severity' => $row['severity'] ?? 'info',
		'title' => $row['title'] ?? '',
		'message' => $row['message'] ?? '',
		'isRead' => (bool) $row['is_read'],
		'createdAt' => str_replace(' ', 'T', $row['created_at'])
	];
}

/**
 * Get admin email from configuration
 */
function getAdminEmail()
{
	return defined('TRICYCLE_ADMIN_EMAIL') ? TRICYCLE_ADMIN_EMAIL : (getenv('TRICYCLE_ADMIN_EMAIL') ?: 'admin@tricyclefranchise.local');
}

try {
	$admin = currentAdmin($conn);
	$rider = $admin ? null : currentRider($conn);
	if (!$admin && !$rider) respond(['success' => false, 'message' => 'Valid account login required.'], 401);
	$email = trim($admin['email'] ?? $rider['email']);
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)
		|| ($rider && getRecord('admins', 'LOWER(TRIM(email)) = LOWER(?)', [$email]))) {
		respond(['success' => false, 'message' => 'This account cannot access notifications.'], 403);
	}

	// Handle GET - retrieve notifications for rider email
	if ($_SERVER['REQUEST_METHOD'] === 'GET') {
		$notifications = getNotificationsForEmail($email, 50);
		$unreadCount = getUnreadNotificationCount($email);
		
		respond([
			'success' => true,
			'notifications' => array_map('formatNotification', $notifications),
			'unreadCount' => $unreadCount
		]);
	}

	// Handle POST - create franchise application or mark notification as read
	$data = requestData();
	$action = $data['action'] ?? '';

	if ($action === 'apply_franchise') {
		$rider_name = $rider['full_name'] ?? $_SESSION['admin_name'];
		$franchise_name = is_string($data['franchise_name'] ?? null) ? trim($data['franchise_name']) : '';
		$franchise_id = filter_var($data['franchise_id'] ?? null, FILTER_VALIDATE_INT) ?: null;
		$rider_id = $rider['rider_id'] ?? null;
		if ($franchise_name === '') respond(['success' => false, 'message' => 'Franchise name is required.'], 422);
		if ($franchise_id && !getRecord('franchises', 'franchise_id = ? AND owner_email = ?', [$franchise_id, $email])) {
			respond(['success' => false, 'message' => 'Franchise not found.'], 404);
		}

		// Create franchise application record
		$appQuery = "INSERT INTO franchise_applications (rider_id, rider_name, rider_email, franchise_id, franchise_name, status, application_date)
		             VALUES (?, ?, ?, ?, ?, 'Pending', NOW())";
		$appStmt = mysqli_prepare($conn, $appQuery);
		mysqli_stmt_bind_param($appStmt, "issis", $rider_id, $rider_name, $email, $franchise_id, $franchise_name);
		
		if (!mysqli_stmt_execute($appStmt)) {
			mysqli_stmt_close($appStmt);
			respond(['success' => false, 'message' => 'Failed to submit application.'], 500);
		}
		
		$app_id = mysqli_insert_id($conn);
		mysqli_stmt_close($appStmt);
		
		// Find the admin who owns this franchise and notify them
		$admin_email = $franchise_id ? getAdminEmailByFranchiseId($franchise_id) : null;
		if (!$admin_email) {
			// Fallback to default admin email if franchise is not yet associated with an admin
			$admin_email = getAdminEmail();
		}
		
		notifyFranchiseApplication($rider_name, $email, $franchise_name, $admin_email);
		
		respond([
			'success' => true,
			'message' => 'Application submitted successfully.',
			'applicationId' => $app_id
		], 201);
	}

	if ($action === 'read_notification') {
		$notif_id = filter_var($data['notification_id'] ?? null, FILTER_VALIDATE_INT);
		
		if (!$notif_id || !getRecord('notifications', 'notification_id = ? AND recipient_email = ?', [$notif_id, $email])) {
			respond(['success' => false, 'message' => 'Notification not found.'], 404);
		}
		
		updateRecord('notifications', ['is_read' => 1], 'notification_id = ? AND recipient_email = ?', [$notif_id, $email]);
		respond(['success' => true]);
	}

	if ($action === 'mark_all_read') {
		$query = "UPDATE notifications SET is_read = 1 WHERE recipient_email = ? AND is_read = 0";
		$stmt = mysqli_prepare($conn, $query);
		mysqli_stmt_bind_param($stmt, "s", $email);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_close($stmt);
		
		respond(['success' => true]);
	}

	respond(['success' => false, 'message' => 'Invalid request.'], 400);
	
} catch (Throwable $error) {
	error_log("Rider notification error: " . $error->getMessage());
	respond(['success' => false, 'message' => 'Unable to process request.'], 500);
}
?>
