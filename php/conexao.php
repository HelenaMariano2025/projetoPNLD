<?php

mysqli_report(MYSQLI_REPORT_OFF);

$servername = getenv("DB_HOST") ?: "localhost";
$username = getenv("DB_USER") ?: "pnld";
$password = getenv("DB_PASSWORD") ?: "123456";
$dbname = getenv("DB_NAME") ?: "SistemaHBL";

$conn = mysqli_init();
$conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 20);

$flags = 0;

// Conexões externas utilizam TLS.
// Conexões locais do Docker Compose permanecem sem TLS.
$useTls = !in_array($servername, ["localhost", "127.0.0.1", "db"], true);

if ($useTls) {
    $conn->ssl_set(null, null, null, null, null);
    $flags = MYSQLI_CLIENT_SSL | MYSQLI_CLIENT_SSL_VERIFY_SERVER_CERT;
}

$connected = @$conn->real_connect(
    $servername,
    $username,
    $password,
    $dbname,
    3306,
    null,
    $flags
);

if (!$connected) {
    die("Conexão falhou: " . $conn->connect_error);
}
