<?php
require_once __DIR__ . "/../../config/database.php";

// Ambil action
$act = $_GET['act'] ?? '';

if ($act == 'add') {

    $employe  = strtoupper($_POST['employe']);
    $team_id  = $_POST['team_id'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($mysqli, "INSERT INTO gudang.anandam_employe (employe, team_id, username, password)
                           VALUES ('$employe', '$team_id', '$username', '$password')");

    header("location: ../../main.php?module=user");
    exit;
}

elseif ($act == 'edit') {

    $id       = $_POST['id'];
    $employe  = strtoupper($_POST['employe']);
    $team_id  = $_POST['team_id'];
    $username = $_POST['username'];

    $sql = "UPDATE gudang.anandam_employe 
            SET employe='$employe', team_id='$team_id', username='$username'";

    // Jika password diisi
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql .= ", password='$password'";
    }

    $sql .= " WHERE id='$id'";

    mysqli_query($mysqli, $sql);

    header("location: ../../main.php?module=user");
    exit;
}

elseif ($act == 'delete') {

    $id = $_GET['id'];
    mysqli_query($mysqli, "DELETE FROM gudang.anandam_employe WHERE id='$id'");

    header("location: ../../main.php?module=user");
    exit;
}
