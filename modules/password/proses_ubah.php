<?php
session_start();

// cek login (sekarang pakai session user_id dari login baru)
if (empty($_SESSION['user_id'])) {
    header('location: ../../login.php?pesan=2');
    exit;
}

require_once "../../config/database.php";

if (isset($_POST['simpan'])) {

    // ambil input form
    $password_lama       = mysqli_real_escape_string($mysqli, $_POST['password_lama']);
    $password_baru       = mysqli_real_escape_string($mysqli, $_POST['password_baru']);
    $konfirmasi_password = mysqli_real_escape_string($mysqli, $_POST['konfirmasi_password']);

    // ambil ID user dari session (sesuai login sekarang)
    $id_user = $_SESSION['user_id'];

    // ================================
    // AMBIL PASSWORD USER DARI anandam_employe
    // ================================
    $query = mysqli_query(
        $mysqli,
        "SELECT password 
         FROM anandam_employe 
         WHERE id='$id_user'"
    ) or die('Query error: ' . mysqli_error($mysqli));

    $data = mysqli_fetch_assoc($query);
    $password_lama_hash = $data['password'];

    // cek password lama
    if (!password_verify($password_lama, $password_lama_hash)) {
        header('location: ../../main.php?module=form_ubah_password&pesan=1');
        exit;
    }

    // cek password baru = konfirmasi
    if ($password_baru !== $konfirmasi_password) {
        header('location: ../../main.php?module=form_ubah_password&pesan=2');
        exit;
    }

    // hash password baru
    $password_baru_hash = password_hash($password_baru, PASSWORD_DEFAULT);

    // ================================
    // UPDATE ke tabel anandam_employe
    // ================================
    $update = mysqli_query(
        $mysqli,
        "UPDATE anandam_employe 
         SET password='$password_baru_hash'
         WHERE id='$id_user'"
    ) or die('Update error: ' . mysqli_error($mysqli));

    if ($update) {
        header('location: ../../main.php?module=dashboard&pesan=3');
        exit;
    }
}
?>
