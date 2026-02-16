<?php
session_start();
require_once "../../config/database.php";

// CEK ADMIN
if (!isset($_SESSION['hak_akses']) || $_SESSION['hak_akses'] != "admin") {
    http_response_code(403);
    echo "FORBIDDEN";
    exit;
}

$id = $_POST['id'] ?? 0;

if ($id > 0) {
    mysqli_query($mysqli, "DELETE FROM dashboard_items WHERE id = '$id'");
    echo "OK";
} else {
    echo "INVALID";
}
