<?php
session_start();

// ==== FIX 1: Path 100% aman
require_once __DIR__ . "/../../config/database.php";

// ==== FIX 2: Validasi role
if (empty($_SESSION['hak_akses']) || $_SESSION['hak_akses'] !== 'admin') {
    echo "NOAUTH";
    exit;
}

$data = json_decode($_POST['payload'], true);
if (!$data) {
    echo "NOPAYLOAD";
    exit;
}

// ==== FIX 3: Ambil data
$item_code   = mysqli_real_escape_string($mysqli, $data['item_code']);
$item_name   = mysqli_real_escape_string($mysqli, $data['item_name']);
$harga_hpp   = intval($data['hpp']);
$final_stock = intval($data['final_stock']);
$warehouse = mysqli_real_escape_string(
    $mysqli,
    $data['warehouse'] ?? ''
);

$pl_spek     = mysqli_real_escape_string($mysqli, $data['pl_spek']);
$pl_sebelum  = intval($data['pl_sebelum']);
$pl_sesudah  = intval($data['pl_sesudah']);
$pl_modal    = isset($data['pl_modal_baru']) && $data['pl_modal_baru'] != 0
               ? intval($data['pl_modal_baru'])
               : intval($data['pl_modal_awal']);

$pl_harga = intval($data['pl_harga']);

$pk_spek     = mysqli_real_escape_string($mysqli, $data['pk_spek']);
$pk_nama     = mysqli_real_escape_string($mysqli, $data['pk_nama']);
$pk_harga    = intval($data['pk_harga']);
$pk_code     = mysqli_real_escape_string($mysqli, $data['pk_code']);

$modal_awal  = intval($data['modal_awal']);
$modal_final = intval($data['modal_final']);

$last_buy    = mysqli_real_escape_string($mysqli, $data['last_purchase_date']);
$stok_id     = intval($data['id']);

$pushed_by   = mysqli_real_escape_string($mysqli, $_SESSION['username']);

// ==== FIX 4: CEK apakah item sudah ada sebelumnya
$cek = mysqli_query($mysqli, "SELECT id FROM dashboard_items WHERE item_code='$item_code' LIMIT 1");
if (mysqli_num_rows($cek) > 0) {
    echo "EXIST";
    exit;
}

// ==== FIX 5: INSERT aman dan rapi
$q = mysqli_query($mysqli, "
    INSERT INTO dashboard_items
    (
        stok_id, item_code, item_name, harga_hpp, final_stock, warehouse_name,
        pl_spek, pl_sebelum, pl_sesudah, pl_modal, pl_harga,
        pk_spek, pk_nama, pk_harga, pk_code,
        modal_awal, modal_final,
        last_purchase_date,
        pushed_by, created_at
    )
    VALUES
    (
        '$stok_id', '$item_code', '$item_name', '$harga_hpp', '$final_stock', '$warehouse',
        '$pl_spek', '$pl_sebelum', '$pl_sesudah', '$pl_modal', '$pl_harga',
        '$pk_spek', '$pk_nama', '$pk_harga', '$pk_code',
        '$modal_awal', '$modal_final',
        '$last_buy',
        '$pushed_by', NOW()
    )
");

// ==== FIX 6: Response final
echo $q ? "OK" : "ERR";
?>
