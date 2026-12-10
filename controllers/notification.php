<?php
header('Content-Type: application/json; charset=utf-8');

$modelsPath = __DIR__ . '/../models';
set_include_path($modelsPath . PATH_SEPARATOR . get_include_path());
require_once $modelsPath . '/functions.php';
require_once $modelsPath . '/admin_access.php';

requireAdmin($conn);
requireAppMethod(['GET', 'POST']);

require_once $modelsPath . '/notifications.php';
require_once $modelsPath . '/notification_triggers.php';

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
		'related' => $row['related_type'] ?? ($row['title'] ?? ''),
		'isRead' => (bool) $row['is_read'],
		'createdAt' => str_replace(' ', 'T', $row['created_at']),
		'recipientEmail' => $row['recipient_email'] ?? ''
	];
}

function notificationRecipients()
{
	$adminEmail = strtolower(trim($_SESSION['admin_email']));
	if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
		respond(['success' => false, 'message' => 'Your administrator account needs a valid email address.'], 422);
	}

	$notificationEmails = [$adminEmail];
	if ($_SESSION['admin_role'] === 'Super Admin') {
		$fallback = defined('TRICYCLE_ADMIN_EMAIL') ? TRICYCLE_ADMIN_EMAIL : (getenv('TRICYCLE_ADMIN_EMAIL') ?: '');
		$fallbackEmail = strtolower(trim($fallback));
		if (filter_var($fallbackEmail, FILTER_VALIDATE_EMAIL) && $fallbackEmail !== $adminEmail) {
			$notificationEmails[] = $fallbackEmail;
		}
	}
	return $notificationEmails;
}

function listNotifications($scope, $notificationEmails)
{
	try {
		checkAndTriggerRenewalNotifications($_SESSION['admin_email']);
	} catch (Throwable $error) {
		error_log('Renewal notification check failed: ' . $error->getMessage());
	}
	$rows = getAllRecords(
		'notifications',
		"WHERE $scope ORDER BY is_read ASC, created_at DESC",
		$notificationEmails
	);
	respond(['success' => true, 'notifications' => array_map('formatNotification', $rows)]);
}

function listNotificationsForEmail($email)
{
	$notifications = getNotificationsForEmail($email, 50);
	respond(['success' => true, 'notifications' => array_map('formatNotification', $notifications)]);
}

try {
	$recipients = notificationRecipients();
	$placeholders = implode(', ', array_fill(0, count($recipients), '?'));
	$scope = "LOWER(recipient_email) IN ($placeholders)";
	
	if ($_SERVER['REQUEST_METHOD'] === 'GET') {
		if (isset($_GET['email'])) {
			$email = is_string($_GET['email']) ? strtolower(trim($_GET['email'])) : '';
			if (!in_array($email, $recipients, true)) {
				respond(['success' => false, 'message' => 'You cannot read this mailbox.'], 403);
			}
			listNotificationsForEmail($email);
		}
		listNotifications($scope, $recipients);
	}

	$data = requestData();
	$action = $data['action'] ?? '';
	$id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

	if (in_array($action, ['read', 'delete'], true)) {
		$condition = "notification_id = ? AND $scope";
		$params = array_merge([$id], $recipients);
		if (!$id || !getRecord('notifications', $condition, $params)) {
			respond(['success' => false, 'message' => 'Notification not found.'], 404);
		}
		if ($action === 'read') updateRecord('notifications', ['is_read' => 1], $condition, $params);
		else deleteRecord('notifications', $condition, $params);
		respond(['success' => true]);
	}
	
	if ($action === 'mark_all_read') {
		updateRecord('notifications', ['is_read' => 1], "is_read = 0 AND $scope", $recipients);
		respond(['success' => true]);
	}
	
	if ($action === 'create') {
		$title = trim($data['title'] ?? '');
		$message = trim($data['message'] ?? '');
		$type = trim($data['type'] ?? 'Franchise');
		$severity = trim($data['severity'] ?? 'info');
		$recipient_email = trim($data['recipient_email'] ?? '');
		$recipient_email = $recipient_email !== '' ? $recipient_email : $_SESSION['admin_email'];
		if ($_SESSION['admin_role'] !== 'Super Admin' && strcasecmp($recipient_email, $_SESSION['admin_email']) !== 0) {
			respond(['success' => false, 'message' => 'You cannot create notifications for another account.'], 403);
		}
		if (!filter_var($recipient_email, FILTER_VALIDATE_EMAIL)) {
			respond(['success' => false, 'message' => 'Enter a valid recipient email address.'], 422);
		}
		
		if ($title === '' || $message === '') {
			respond(['success' => false, 'message' => 'Title and message are required.'], 422);
		}
		
		$newId = createNotification($title, $message, $type, $severity, $recipient_email);
		
		if ($newId > 0) {
			respond(['success' => true, 'id' => $newId], 201);
		} else {
			respond(['success' => false, 'message' => 'Failed to create notification.'], 500);
		}
	}
	
	respond(['success' => false, 'message' => 'Invalid request.'], 400);
} catch (Throwable $error) {
	error_log("Notification error: " . $error->getMessage());
	respond(['success' => false, 'message' => 'Unable to process notification request.'], 500);
}
