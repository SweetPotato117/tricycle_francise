<?php
require_once __DIR__ . '/../models/admin_access.php';

appLogout();
header('Location: ' . appBasePath(), true, 303);
exit;
