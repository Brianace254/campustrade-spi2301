<?php
// config.php - Production TiDB Cloud MySQLi SSL Configuration
$servername = "gateway01.eu-central-1.prod.aws.tidbcloud.com"; // Replace with your exact TiDB Host
$username   = "2WE2aKDW6QSCiqq.root";                              // Replace with your exact TiDB User
$password   = "EbP5DSqerD3Tg0gg";                            // Replace with your generated TiDB Password
$dbname     = "campustrade_db";
$port       = 4000;

$conn = mysqli_init();
$conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);

// Configure system CA bundle for TiDB Cloud TLS/SSL requirement
$ca_cert = "/etc/ssl/certs/ca-certificates.crt";
if (file_exists($ca_cert)) {
    $conn->ssl_set(NULL, NULL, $ca_cert, NULL, NULL);
}

// Establish encrypted connection on port 4000
if (!$conn->real_connect($servername, $username, $password, $dbname, $port, NULL, MYSQLI_CLIENT_SSL)) {
    die("Database Connection Failed (" . $conn->connect_errno . "): " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>