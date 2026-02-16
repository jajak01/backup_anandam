<?php
header('Content-Type: application/json');

$conn = new mysqli("127.0.0.1", "root", "", "gudang", 3307);

if ($conn->connect_error) {
    echo json_encode([
        "error" => $conn->connect_error
    ]);
    exit;
}

$res = $conn->query("
    SELECT status, last_sync
    FROM sync_log
    WHERE sync_name='etl_all'
    LIMIT 1
");

if (!$res) {
    echo json_encode([
        "error" => $conn->error
    ]);
    exit;
}

$row = $res->fetch_assoc();

echo json_encode($row ?: []);