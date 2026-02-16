<?php
session_start();

// If user not logged in, always redirect to login
if (empty($_SESSION['username']) || empty($_SESSION['password'])) {
    header('Location: login.php');
    exit;
}

// If already logged in, go to main.php (dashboard)
header('Location: main.php?module=laporan-stok');
exit;
?>
