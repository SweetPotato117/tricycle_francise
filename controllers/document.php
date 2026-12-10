<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/admin_access.php';

sendPrivateNoStore();
requireAppMethod(['GET', 'HEAD']);

function documentNotFound(): never
{
    http_response_code(404);
    exit;
}

function documentFranchiseId(mysqli $conn, array $account, bool $isRider): int
{
    $email = trim($account['email'] ?? '');
    if ($email === '') {
        return 0;
    }

    $scope = $isRider ? ' AND NOT EXISTS (SELECT 1 FROM admins a WHERE a.email = f.owner_email)' : '';
    $stmt = $conn->prepare('SELECT f.franchise_id FROM franchises f WHERE f.owner_email = ?'
        . $scope . ' ORDER BY f.franchise_id DESC LIMIT 1');
    $stmt->execute([$email]);
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return (int) ($row['franchise_id'] ?? 0);
}

function documentSchema(mysqli $conn): array
{
    // Some older installations only add optional document columns when a screen is first used.
    $result = $conn->query("SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME IN ('admins', 'riders', 'drivers', 'tricycles',
            'franchise_applications', 'franchise_documents', 'franchise_driver', 'franchise_tricycle',
            'franchise_owner_tricycle', 'renewals')");
    $columns = [];
    while ($column = $result->fetch_assoc()) {
        $columns[$column['TABLE_NAME']][$column['COLUMN_NAME']] = true;
    }
    $result->free();
    return $columns;
}

function canReadDocument(mysqli $conn, string $storedPath, ?array $admin, ?array $rider): bool
{
    $schema = documentSchema($conn);
    $franchiseId = documentFranchiseId($conn, $admin ?? $rider, $rider !== null);
    $adminId = (int) ($admin['admin_id'] ?? 0);
    $riderId = (int) ($rider['rider_id'] ?? 0);
    $superAdmin = ($admin['role'] ?? '') === 'Super Admin';
    $rules = $admin
        ? [['admins', ['profile_photo'], 'd.admin_id = ?', [$adminId]]]
        : [['riders', ['profile_photo', 'driver_license'], 'd.rider_id = ?', [$riderId]]];

    $applicationScope = $admin ? '1 = 1' : 'd.rider_id = ? AND d.rider_email = ?';
    $rules[] = ['franchise_applications', ['receipt_photo', 'cedula_document', 'drivers_license_photo', 'drivers_license_back_photo'],
        $applicationScope, $admin ? [] : [$riderId, trim($rider['email'])]];

    if ($admin || $franchiseId) {
        $franchiseScope = $admin
            ? 'EXISTS (SELECT 1 FROM franchises f WHERE f.franchise_id = d.franchise_id)'
            : 'd.franchise_id = ?';
        $franchiseParams = $admin ? [] : [$franchiseId];
        $rules[] = ['franchise_documents', ['receipt_photo', 'cedula_photo', 'drivers_license_photo', 'drivers_license_back_photo'],
            $franchiseScope, $franchiseParams];
        $rules[] = ['renewals', ['receipt_photo'], $franchiseScope, $franchiseParams];
    }

    if ($superAdmin || $franchiseId) {
        $activeOwnerUnit = isset($schema['franchise_owner_tricycle']['status']) ? " AND d.status <> 'Archived'" : '';
        $scope = $superAdmin
            ? 'EXISTS (SELECT 1 FROM franchises f WHERE f.franchise_id = d.franchise_id)'
            : 'd.franchise_id = ?' . $activeOwnerUnit;
        $rules[] = ['franchise_owner_tricycle', ['or_cr_document', 'vehicle_image'], $scope, $superAdmin ? [] : [$franchiseId]];
    }

    $registrations = [
        ['drivers', 'driver_id', 'franchise_driver', ['driver_license', 'driver_license_back', 'or_cr', 'president_certificate'], "d.status IN ('Pending', 'For Review')"],
        ['tricycles', 'tricycle_id', 'franchise_tricycle', ['or_document', 'cr_document', 'vehicle_image'], "d.status = 'Pending'"],
    ];
    foreach ($registrations as [$table, $recordKey, $assignmentTable, $fields, $reviewStatus]) {
        if ($superAdmin) {
            $rules[] = [$table, $fields, '1 = 1', []];
            continue;
        }

        $scopes = [];
        $values = [];
        $hasAdminId = isset($schema[$table]['admin_id']);
        if ($admin && $hasAdminId) {
            $scopes[] = 'd.admin_id = ?';
            $values[] = $adminId;
        }
        if ($riderId && isset($schema[$table]['rider_id'])) {
            $scopes[] = 'd.rider_id = ?';
            $values[] = $riderId;
        }
        if (isset($schema[$assignmentTable][$recordKey], $schema[$assignmentTable]['franchise_id'])) {
            if ($franchiseId) {
                $scopes[] = "EXISTS (SELECT 1 FROM `$assignmentTable` a WHERE a.`$recordKey` = d.`$recordKey` AND a.franchise_id = ?)";
                $values[] = $franchiseId;
            }
            if ($admin && isset($schema[$table]['status'])) {
                $unassignedAdmin = $hasAdminId ? 'd.admin_id IS NULL AND ' : '';
                $scopes[] = "($unassignedAdmin$reviewStatus AND EXISTS (SELECT 1 FROM `$assignmentTable` a
                    JOIN franchises f ON f.franchise_id = a.franchise_id WHERE a.`$recordKey` = d.`$recordKey`))";
            }
        }
        if ($scopes) {
            $rules[] = [$table, $fields, implode(' OR ', $scopes), $values];
        }
    }

    $queries = [];
    $parameters = [];
    foreach ($rules as [$table, $fields, $scope, $values]) {
        $present = array_intersect($fields, array_keys($schema[$table] ?? []));
        if (!$present) {
            continue;
        }
        // Table names, column names, and scope expressions come only from the rules above.
        $references = implode(' OR ', array_map(static fn ($field) => "BINARY d.`$field` = ?", $present));
        $queries[] = "SELECT 1 FROM `$table` d WHERE ($references) AND ($scope)";
        array_push($parameters, ...array_fill(0, count($present), $storedPath), ...$values);
    }
    if (!$queries) {
        return false;
    }

    $stmt = $conn->prepare(implode(' UNION ALL ', $queries) . ' LIMIT 1');
    $stmt->execute($parameters);
    $match = $stmt->get_result()->fetch_row();
    $stmt->close();
    return (bool) $match;
}

$request = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
$prefix = appBasePath() . 'uploads/';
$name = is_string($request) && str_starts_with($request, $prefix) ? substr($request, strlen($prefix)) : '';
if (!preg_match('/\A[a-z0-9_-]+\.(jpg|jpeg|png|gif|webp|pdf)\z/i', $name)) {
    documentNotFound();
}

startAppSession();
if (($_SESSION['account_authenticated'] ?? false) !== true) {
    documentNotFound();
}

try {
    require_once __DIR__ . '/../models/dbconn.php';
    $admin = currentAdmin($conn);
    $rider = $admin ? null : currentRider($conn);
    if ((!$admin && !$rider) || !canReadDocument($conn, 'uploads/' . $name, $admin, $rider)) {
        documentNotFound();
    }
} catch (Throwable $error) {
    error_log('Unable to authorize upload download: ' . $error->getMessage());
    documentNotFound();
}
session_write_close();

$directory = realpath(__DIR__ . '/../uploads');
$file = $directory ? realpath($directory . DIRECTORY_SEPARATOR . $name) : false;
if (!$file || dirname($file) !== $directory || basename($file) !== $name || !is_file($file)) {
    documentNotFound();
}

$stream = @fopen($file, 'rb');
if ($stream === false) {
    documentNotFound();
}
$initialBytes = fread($stream, 8192);
$mime = $initialBytes === false ? false : (new finfo(FILEINFO_MIME_TYPE))->buffer($initialBytes);
if (!in_array($mime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf'], true)) {
    fclose($stream);
    documentNotFound();
}

header('Content-Type: ' . $mime);
header('X-Content-Type-Options: nosniff');
header('Cross-Origin-Resource-Policy: same-origin');
header("Content-Security-Policy: default-src 'none'; frame-ancestors 'self'");
header('Content-Disposition: inline; filename="' . $name . '"');
$stat = fstat($stream);
if ($stat) {
    header('Content-Length: ' . $stat['size']);
}
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    rewind($stream);
    fpassthru($stream);
}
fclose($stream);
