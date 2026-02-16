<?php
session_start();

// Cek login
if (empty($_SESSION['username']) && empty($_SESSION['password'])) {
    header('location: ../../login.php?pesan=2');
    exit;
}

require_once "../../config/database.php";
require_once "../../helper/fungsi_tanggal_indo.php";

// Ambil POST dari form export
if (!isset($_POST['tanggal_range'])) {
    die("Parameter tanggal tidak ditemukan.");
}

$range = $_POST['tanggal_range'];

// Pisahkan tanggal awal & akhir
list($tanggal_awal, $tanggal_akhir) = explode(" - ", $range);

// Convert ke format Y-m-d
$tanggal_awal_db  = date('Y-m-d', strtotime($tanggal_awal));
$tanggal_akhir_db = date('Y-m-d', strtotime($tanggal_akhir));

// Header Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan Barang Masuk.xls");

?>

<center>
    <h4>
        LAPORAN DATA BARANG MASUK<br>
        Tanggal <?= $tanggal_awal ?> s.d <?= $tanggal_akhir ?>
    </h4>
</center>

<table border="1">
    <thead>
        <tr style="background-color:#6861ce;color:#fff">
            <th>No.</th>
            <th>Tanggal</th>
            <th>No Dokumen</th>
            <th>Supplier</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Harga</th>
        </tr>
    </thead>
    <tbody>

<?php
$no = 1;

$q = mysqli_query(
    $mysqli,
    "SELECT 
        doc_date,
        doc_no,
        par_name,
        item_name,
        qty_def,
        price
     FROM gudang.anandam_purchase
     WHERE doc_date BETWEEN '$tanggal_awal_db' AND '$tanggal_akhir_db'
     ORDER BY doc_date DESC"
);

while ($row = mysqli_fetch_assoc($q)) {
?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= date('d-m-Y', strtotime($row['doc_date'])) ?></td>
        <td><?= $row['doc_no'] ?></td>
        <td><?= $row['par_name'] ?></td>
        <td><?= $row['item_name'] ?></td>
        <td align="right"><?= number_format($row['qty_def'], 0, ',', '.') ?></td>
        <td align="right"><?= "Rp&nbsp;" . number_format($row['price'], 0, ',', '.') ?></td>
    </tr>
<?php } ?>

    </tbody>
</table>

<br>
<div style="text-align:right">
    ............, <?= tanggal_indo(date('Y-m-d')) ?>
</div>
