<?php
require_once "config/database.php";
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

// =======================================
// LOGIN ADMIN — PASSWORD HASHED
// =======================================
$admin_username = "admin";
$admin_hashed_password = '$2y$10$qeY5LdwXKaV2RSIFY/3aBuFRETff4nOKVne6z6QrETvEbKjy51.X6';

if ($username === $admin_username && password_verify($password, $admin_hashed_password)) {

    $_SESSION['user_id'] = 0;
    $_SESSION['employee_id'] = 0;
    $_SESSION['username'] = "admin";
    $_SESSION['employee_name'] = "Administrator";
    $_SESSION['hak_akses'] = "admin";
    $_SESSION['team_id'] = "ADMIN";

    // TAMBAHAN: catat session admin
    $sessionId = session_id();
    $ip        = $_SERVER['REMOTE_ADDR'];
    $agent     = $_SERVER['HTTP_USER_AGENT'];

    mysqli_query($mysqli, "
        INSERT INTO user_sessions
        (user_id, session_id, ip_address, user_agent, login_time, last_activity, is_active)
        VALUES
        (0, '$sessionId', '$ip', '$agent', NOW(), NOW(), 1)
    ");

    header('location: main.php?module=dashboard&pesan=1');
    exit;
}

// =======================================
// LOGIN EMPLOYEE (DATABASE)
// =======================================

// escape username only (password tidak dipakai ke SQL)
$username_safe = mysqli_real_escape_string($mysqli, $username);

$query = mysqli_query($mysqli,
    "SELECT *
     FROM anandam_employe
     WHERE username = '$username_safe'"
);

if (mysqli_num_rows($query) > 0) {

    $data = mysqli_fetch_assoc($query);

    if (password_verify($password, $data['password'])) {

        $_SESSION['user_id']       = $data['id'];
        $_SESSION['employee_id']   = $data['id'];
        $_SESSION['employee_name'] = $data['employe'];
        $_SESSION['username']      = $data['username'];
        $_SESSION['team_id']       = $data['team_id'];
        $_SESSION['hak_akses']     = "employee";

        // TAMBAHAN: catat session employee
        $sessionId = session_id();
        $userId    = $data['id'];
        $ip        = $_SERVER['REMOTE_ADDR'];
        $agent     = $_SERVER['HTTP_USER_AGENT'];

        mysqli_query($mysqli, "
            INSERT INTO user_sessions
            (user_id, session_id, ip_address, user_agent, login_time, last_activity, is_active)
            VALUES
            ('$userId', '$sessionId', '$ip', '$agent', NOW(), NOW(), 1)
        ");

        header('location: main.php?module=laporan_stok');
        exit;
    }

}

// gagal login
header('location: login.php?pesan=1');
exit;
?>