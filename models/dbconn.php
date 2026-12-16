<?php
$configFile = __DIR__ . '/../.notification_config.php';
if (file_exists($configFile)) {
    require_once $configFile;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = (static function (): mysqli {
        $localConfigFile = __DIR__ . '/../.database_config.php';
        $databaseConfig = is_file($localConfigFile) ? require $localConfigFile : [];
        if (!is_array($databaseConfig)) {
            throw new RuntimeException('Invalid local database configuration');
        }
        $databaseSetting = static function (string $name) use ($databaseConfig): ?string {
            $value = getenv($name);
            return $value === false ? ($databaseConfig[$name] ?? null) : $value;
        };

        $host = $databaseSetting('DB_HOST') ?: 'gateway01.ap-northeast-1.prod.aws.tidbcloud.com';
        $isLoopback = in_array($host, ['127.0.0.1', '::1', 'localhost'], true);
        $port = filter_var($databaseSetting('DB_PORT') ?? ($isLoopback ? 3306 : 4000),
            FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
        if ($port === false) {
            throw new RuntimeException('Invalid DB_PORT');
        }

        $user = $databaseSetting('DB_USER') ?: ($isLoopback ? '' : '2BsfQMyrVHEEVBQ.root');
        if ($user === '') {
            throw new RuntimeException('Missing DB_USER');
        }
        $password = $databaseSetting('DB_PASSWORD');
        if ($password === null || (!$isLoopback && $password === '')) {
            throw new RuntimeException('Missing DB_PASSWORD');
        }

        $conn = mysqli_init();
        $flags = 0;
        if (!$isLoopback) {
            $caFile = $databaseSetting('DB_SSL_CA') ?: __DIR__ . '/isrg-root-x1.pem';
            if (!is_readable($caFile)) {
                throw new RuntimeException('Missing database CA bundle');
            }
            mysqli_ssl_set($conn, null, null, $caFile, null, null);
            mysqli_options($conn, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);
            $flags = MYSQLI_CLIENT_SSL;
        }
        $database = $databaseSetting('DB_NAME') ?: 'tricycle_franchise_system';
        mysqli_real_connect($conn, $host, $user, $password, $database, $port, null, $flags);
        mysqli_set_charset($conn, 'utf8');
        return $conn;
    })();
} catch (Throwable $error) {
    $reason = $error instanceof mysqli_sql_exception ? 'MySQL error ' . $error->getCode()
        : ($error instanceof RuntimeException ? $error->getMessage() : get_class($error));
    error_log('Database setup failed: ' . $reason);
    http_response_code(503);
    exit('Database unavailable.');
}
date_default_timezone_set('Asia/Manila');
