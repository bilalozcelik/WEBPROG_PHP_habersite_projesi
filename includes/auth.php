<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

// Simple session-based protection
$page = basename($_SERVER['PHP_SELF']);
if (!isset($_SESSION['user']) && $page !== 'login.php') {
    header("Location: login.php");
    exit();
}