<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
header('Content-Type: application/json');

$conn = new mysqli("127.0.0.1", "root", "", "gudang", 3307);

$q = "
SELECT
    r.kode,
    r.item_code,
    r.item_name,
    r.stok,

    -- HPP ASLI
    r.harga_hpp,

    -- MODAL FINAL
    mf.modal_final,

    -- PRICELIST
    pl.modal_2026,
    pl.modal_baru,
    LOWER(pl.kategori) AS pl_kategori,

    CASE
        WHEN LOWER(pl.kategori) = 'lt2' THEN
            CASE
                WHEN pl.modal_2026 > 0 THEN pl.modal_2026
                WHEN pl.modal_baru > 0 THEN pl.modal_baru
                ELSE r.harga_hpp
            END
        ELSE
            CASE
                WHEN mf.modal_final > 0 THEN mf.modal_final
                ELSE r.harga_hpp
            END
    END AS display_modal,

    r.harga_pricelist

FROM rakit r
LEFT JOIN anandam_pricelist pl
    ON pl.mybiz = r.item_name
LEFT JOIN anandam_modal_final mf
    ON mf.item_name = r.item_name

ORDER BY r.item_name
";

$res = $conn->query($q);

$data = [];

while ($row = $res->fetch_assoc()) {
    $data[] = [
        "kode"            => $row["kode"],
        "item_code"       => $row["item_code"],
        "item_name"       => $row["item_name"],
        "stok"            => (int)$row["stok"],
        "harga_pricelist" => (float)$row["harga_pricelist"],
        "hpp"             => (float)$row["harga_hpp"],
        "display_modal"   => (float)$row["display_modal"]
    ];
}

echo json_encode($data);
exit;
