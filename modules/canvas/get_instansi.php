<?php
header('Content-Type: application/json');

$conn = new mysqli("127.0.0.1", "root", "", "gudang", 3307);
if ($conn->connect_error) {
    die(json_encode([]));
}

$sql = "
    SELECT DISTINCT
        nama_instansi,
        kabupaten,
        kecamatan,
        provinsi
    FROM anandam_canvas
    WHERE nama_instansi <> ''
    ORDER BY nama_instansi ASC
";

$res = $conn->query($sql);

$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
