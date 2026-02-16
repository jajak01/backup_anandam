<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
header('Content-Type: application/json');

$conn = new mysqli("127.0.0.1", "root", "", "gudang", 3307);
if ($conn->connect_error) {
    die(json_encode(["error" => $conn->connect_error]));
}

$conn->set_charset("utf8mb4");

$search = isset($_POST['search']) ? trim($_POST['search']) : "";

$where = "";
if ($search !== "") {
    $safe = $conn->real_escape_string($search);
    $where = "WHERE sg.item_code LIKE '%$safe%' 
              OR sg.item_name LIKE '%$safe%' 
              OR sg.warehouse_name LIKE '%$safe%'";
}

$sql = "SELECT 
    sg.id,
    sg.item_code,
    sg.item_name,
    sg.harga_hpp,
    sg.final_stock,
    sg.warehouse_name,

    -- PRICELIST UTAMA
    pl.nama        AS pl_nama,
    pl.spek        AS pl_spek,
    pl.sebelum     AS pl_sebelum,
    pl.sesudah     AS pl_sesudah,
    pl.modal_awal  AS pl_modal_awal,
    pl.modal_baru  AS pl_modal_baru,
    pl.modal_2026  AS pl_modal_2026,
    LOWER(pl.kategori) AS pl_kategori,

    -- PRICELIST KOMPONEN
    pk.nama AS pk_nama,
    pk.spek AS pk_spek,
    pk.harga AS pk_harga,
    pk.code AS pk_code,

    -- MODAL FINAL
    mf.modal_awal  AS mf_modal_awal,
    mf.modal_final,

    -- LAST PURCHASE (Optimized Join)
    lp.last_purchase_date,

    -- DISPLAY MODAL
    CASE
        WHEN LOWER(pl.kategori) = 'lt2' THEN
            CASE
                WHEN pl.modal_2026 > 0 THEN pl.modal_2026
                WHEN pl.modal_baru > 0 THEN pl.modal_baru
                ELSE sg.harga_hpp
            END
        ELSE
            CASE
                WHEN mf.modal_final > 0 THEN mf.modal_final
                ELSE sg.harga_hpp
            END
    END AS display_modal

FROM anandam_stok_gudang sg
-- Calculate max dates once globally instead of per-row
LEFT JOIN (
    SELECT item_name, MAX(doc_date) AS last_purchase_date
    FROM anandam_purchase
    GROUP BY item_name
) lp ON lp.item_name = sg.item_name
LEFT JOIN anandam_pricelist pl 
    ON pl.mybiz = sg.item_name
LEFT JOIN anandam_pricelist_komponen pk
    ON pk.nama = sg.item_name
LEFT JOIN anandam_modal_final mf
    ON mf.item_name = sg.item_name

$where
ORDER BY sg.item_name ASC";

error_log("QUERY: " . $sql);

$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = [
        "id"          => $row['id'],
        "item_code"   => $row['item_code'],
        "item_name"   => $row['item_name'],
        "hpp"         => $row['harga_hpp'],
        "final_stock" => $row['final_stock'],
        "warehouse"   => $row['warehouse_name'],

        // pricelist utama
        "pl_nama"       => $row['pl_nama'],
        "pl_spek"       => $row['pl_spek'],
        "pl_sebelum"    => $row['pl_sebelum'],
        "pl_sesudah"    => $row['pl_sesudah'],
        "pl_modal_awal" => $row['pl_modal_awal'],
        "pl_modal_baru" => $row['pl_modal_baru'],
        "pl_modal_2026" => $row['pl_modal_2026'],
        "pl_kategori"   => $row['pl_kategori'],

        // pricelist komponen
        "pk_nama"   => $row['pk_nama'],
        "pk_spek"   => $row['pk_spek'],
        "pk_harga"  => $row['pk_harga'],
        "pk_code"   => $row['pk_code'],

        // modal final
        "modal_awal"   => $row['mf_modal_awal'],
        "modal_final"  => $row['modal_final'],

        "display_modal" => $row['display_modal'],

        "last_purchase_date" => $row['last_purchase_date'],
    ];
}

echo json_encode(["data" => $data]);
$conn->close();
?>
