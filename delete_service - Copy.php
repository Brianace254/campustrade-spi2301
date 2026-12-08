<?php
session_start();
require_once 'config.php';

// Check if user is logged in and is a provider
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'provider') {
    header("Location: index.php");
    exit();
}

$service_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$provider_id = $_SESSION['user_id'];

// Ensure they can only delete their own service
if ($service_id > 0) {
    $sql = "DELETE FROM Services WHERE id = $service_id AND provider_id = $provider_id";
    $conn->query($sql);
}

// Send them back to the dashboard immediately
header("Location: dashboard.php");
exit();
?>