<?php
// mengaktifkan session
session_start();
require_once "config/database.php";

$sessionId = session_id();

// nonaktifkan device (bukan delete)
mysqli_query($mysqli, "
    UPDATE user_sessions
    SET is_active = 0
    WHERE session_id = '$sessionId'
");

session_destroy();

header('location: login.php?pesan=3');
exit;
