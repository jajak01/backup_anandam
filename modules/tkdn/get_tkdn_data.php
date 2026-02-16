<?php
if (isset($_SERVER['HTTP_ACCEPT_ENCODING']) && strpos($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip') !== false) {
    ob_start("ob_gzhandler");
}

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
header('Content-Type: application/json');

$conn = new mysqli("127.0.0.1", "root", "", "gudang", 3307);
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed"]));
}

// Abaikan search, karena filtering dilakukan di frontend
$sql = "SELECT id, kategori, modal, dealer, principle, tayang, sertifikat_tkdn, 
               persentase, no_merek, nama_lengkap, spesifikasi_lengkap, distri, 
               processor, ram, ssd, hdd, vga, layar, os, garansi
        FROM anandam_tkdn
        ORDER BY nama_lengkap ASC";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode(["error" => $conn->error]);
    $conn->close();
    exit;
}

$data = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode(["data" => $data]);
$conn->close();
if (ob_get_length()) ob_end_flush();
?>
