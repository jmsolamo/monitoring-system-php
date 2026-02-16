<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Detect environment
if ($_SERVER['HTTP_HOST'] == 'localhost' || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false) {
    // Local development
    $host = 'localhost';
    $dbname = 'monitoring_system';
    $username = 'root';
    $password = '';
} else {
    // InfinityFree hosting
    $host = 'sql303.infinityfree.com';
    $dbname = 'if0_41136816_monitoring_system';
    $username = 'if0_41136816';
    $password = 'AJqjVLWHCxUVZA';
}

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
