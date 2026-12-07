<?php

if (!headers_sent()) {
    header('Content-Type: application/json; charset=utf-8');
}

$responderHealth = static function (int $statusCode, string $status, string $databaseStatus): void {
    if (!headers_sent()) {
        http_response_code($statusCode);
    }

    echo json_encode([
        'status' => $status,
        'database' => $databaseStatus,
        'service' => 'Sistema HBL - PNLD',
        'timestamp' => date('c'),
    ], JSON_UNESCAPED_SLASHES);
};

$host = getenv('DB_HOST');
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$database = getenv('DB_NAME');

if (!$host || !$user || !$database || !$password) {
    $responderHealth(503, 'unhealthy', 'not_configured');
    return;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_init();
    $conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 20);

    $flags = 0;
    $useTls = !in_array($host, ['localhost', '127.0.0.1', 'db'], true);

    if ($useTls) {
        $conn->ssl_set(null, null, null, null, null);
        $flags = MYSQLI_CLIENT_SSL | MYSQLI_CLIENT_SSL_VERIFY_SERVER_CERT;
    }

    $conn->real_connect(
        $host,
        $user,
        $password,
        $database,
        3306,
        null,
        $flags
    );

    $conn->close();

    $responderHealth(200, 'healthy', 'connected');
} catch (\Throwable $e) {
    $responderHealth(503, 'unhealthy', 'disconnected');
}
