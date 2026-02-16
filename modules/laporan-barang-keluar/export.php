<?php
session_start();

// Cek login
if (empty($_SESSION['username']) && empty($_SESSION['password'])) {
    header('location: ../../login.php?pesan=2');
    exit;
}

require_once "../../config/database.php";
require_once "../../helper/fungsi_tanggal_indo.php";

// Ambil GET
$tanggal_awal  = $_GET['tanggal_awal'];
$tanggal_akhir = $_GET['tanggal_akhir'];
$employe       = isset($_GET['employe']) ? $_GET['employe'] : "";

// Header Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan Data Barang Keluar.xls");

?>

<center>
    <h4>
        LAPORAN DATA BARANG KELUAR<br>
        Tanggal <?= $tanggal_awal ?> s.d <?= $tanggal_akhir ?>
        <?php if ($employe != "") echo "<br>Pegawai: $employe"; ?>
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
            <th>Pegawai</th>
        </tr>
    </thead>
    <tbody>

<?php
// Ubah ke format SQL
$tgl_awal_sql  = date('Y-m-d', strtotime($tanggal_awal));
$tgl_akhir_sql = date('Y-m-d', strtotime($tanggal_akhir));

$no = 1;

// Ambil hak akses + info employee login
$employee_name = $_SESSION['employee_name'];
$team_id     = $_SESSION['team_id'];
$hak_akses   = $_SESSION['hak_akses'];

// Query
$sql = "
    SELECT 
        s.doc_date,
        s.doc_no,
        s.par_name,
        s.item_name,
        s.qty_def,
        s.price,
        s.emp_code,
        e.team_id
    FROM gudang.anandam_sales s
    LEFT JOIN gudang.anandam_employe e
        ON s.emp_code = e.employe
    WHERE s.doc_date BETWEEN '$tgl_awal_sql' AND '$tgl_akhir_sql'
";

// NON ADMIN otomatis hanya data 1 tim
if ($hak_akses != 'admin') {
    $sql .= " AND e.team_id = '$team_id' ";
}

// Filter employe
if (!empty($employe)) {

    // Jika berisi list CSV
    if (strpos($employe, ",") !== false) {

        $emp_list = explode(",", $employe);
        $emp_list = array_map(function($x) use ($mysqli) {
            return "'" . mysqli_real_escape_string($mysqli, trim($x)) . "'";
        }, $emp_list);

        $sql .= " AND s.emp_code IN (" . implode(",", $emp_list) . ") ";

    } else {

        // Single employe
        $sql .= " AND s.emp_code = '" . mysqli_real_escape_string($mysqli, trim($employe)) . "' ";
    }
}

$sql .= " ORDER BY s.doc_date ASC";

$query = mysqli_query($mysqli, $sql);

// Loop data
while ($row = mysqli_fetch_assoc($query)) {

    // Format angka → TIDAK dipotong Excel
    // Trik: tambahkan non-breaking space (CHR 160) agar Excel baca sebagai teks tetapi tampil normal
    $harga = "Rp " . number_format($row['price'], 0, ',', '.');
?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= date('d-m-Y', strtotime($row['doc_date'])) ?></td>
        <td><?= $row['doc_no'] ?></td>
        <td><?= $row['par_name'] ?></td>
        <td><?= $row['item_name'] ?></td>
        <td align="right"><?= number_format($row['qty_def'], 0, ',', '.') ?></td>
        <td align="right"><?= $harga ?></td>
        <td><?= $row['emp_code'] ?></td>
    </tr>
<?php } ?>

    </tbody>
</table>

<br>
<div style="text-align:right">
    ............, <?= tanggal_indo(date('Y-m-d')) ?>
</div>
