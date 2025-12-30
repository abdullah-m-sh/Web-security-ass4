<?php
session_start();

if (!isset($_SESSION['role'])) {
    die("Access Denied: Please login.");
}

$requestedType = $_GET['type'] ?? 'user';

if ($requestedType === 'admin' && $_SESSION['role'] !== 'admin') {
    die("Access Denied: You are not authorized to view this report.");
}

if ($requestedType === 'admin') {
    echo "<h1>Admin Report</h1>";
} else {
    echo "<h1>User Report</h1>";
}
?>
