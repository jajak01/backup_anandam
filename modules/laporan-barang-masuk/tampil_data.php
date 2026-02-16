<?php
// Prevent direct access
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
  header('location: 404.html');
  exit;
}

?>

<style>
.btn-action {
    flex: 1;
    padding: 10px 12px;
    border: none;
    border-radius: 8px;
    background: #1e88e5;
    color: white !important;
    font-size: 14px;
    font-weight: 600;
    text-align: center;
    cursor: pointer;
    transition: 0.15s ease;
    min-width: 120px; 
}

.btn-action:hover {
    background: #166fbd;
    text-decoration: none;
}
</style>

<div class="panel-header bg-secondary-gradient">
  <div class="page-inner py-4">
    <div class="page-header text-white">
      <h4 class="page-title text-white">
        <i class="fas fa-file-import mr-2"></i> Laporan Barang Masuk
      </h4>  
    </div>
  </div>
</div>

<?php
// Check if filter form is submitted
if (!isset($_POST['tampil'])) {
?>
    <!-- ===========================
        FILTER FORM (initial view)
    ============================ -->
    <div class="page-inner mt--5">
        <div class="card">
            <div class="card-header">
            <div class="card-title">Filter Data Barang Masuk</div>
            </div>

            <div class="card-body">
            <form action="?module=laporan_barang_masuk" method="post" class="needs-validation" novalidate>

                <div class="filter-bar full-bar">

                <div class="range-wrapper">
                    <input 
                    type="text"
                    name="tanggal_range"
                    id="tanggal_range"
                    class="form-control"
                    placeholder="Pilih rentang tanggal"
                    autocomplete="off"
                    required
                    >
                </div>

                <div class="left-tools">
                    <button type="submit" name="tampil" class="icon-btn" title="Tampilkan">
                    <i class="fa fa-eye"></i>
                    </button>
                </div>

                </div> <!-- END filter-bar -->

            </form>
            </div>

        </div>
    </div>


<?php
} else {
  // Get POST data
  $range = $_POST['tanggal_range'];
  list($tanggal_awal, $tanggal_akhir) = explode(" - ", $range);

  // =====================
    // KONFIG TANGGAL DATABASE
    // =====================
    $tanggal_awal_db  = date('Y-m-d', strtotime($tanggal_awal));
    $tanggal_akhir_db = date('Y-m-d', strtotime($tanggal_akhir));
?>

  <!-- ===========================
       FILTER FORM (after submit)
  ============================ -->
<div class="page-inner mt--5">
    <div class="card">
      <div class="card-header">
        <div class="card-title">Filter Data Barang Masuk</div>
      </div>
      <div class="card-body">
        <form action="?module=laporan_barang_masuk" method="post">

            <div class="filter-bar">
                <div class="range-wrapper">
                    <input 
                        type="text"
                        name="tanggal_range"
                        id="tanggal_range"
                        class="form-control"
                        value="<?= $_POST['tanggal_range'] ?? '' ?>"
                        placeholder="Rentang tanggal"
                        required
                    >
                </div>

                <div class="left-tools">
                    <button type="submit" name="tampil" class="icon-btn"><i class="fa fa-eye"></i></button>
                    <a href="?module=laporan_barang_masuk" class="icon-btn"><i class="fa fa-sync"></i></a>
                </div>

                <div class="right-tools">
                    <button type="submit" form="exportForm" class="icon-btn"><i class="fa fa-file-excel"></i></button>
                </div>
            </div>
        </form>

        <!-- FORM EXPORT -->
        <form id="exportForm" method="post" action="modules/laporan-barang-masuk/export.php">
            <input type="hidden" name="tanggal_range" value="<?= $_POST['tanggal_range'] ?>">
        </form>
    </div>
</div>

    <!-- ===========================
        DATA TABLE SECTION
    =========================== -->
    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="card-title mb-0">
                <i class="fas fa-file-alt mr-2"></i>
                Laporan Data Barang Masuk Tanggal
                <strong><?php echo $tanggal_awal; ?></strong> s.d.
                <strong><?php echo $tanggal_akhir; ?></strong>
            </div>
        </div>

        <div class="card-body">

            <input type="text" id="searchMasuk" placeholder="Cari tanggal, supplier, item atau bl..." class="form-control mb-3">

            <?php
                // Initialize total
                $total_grand = 0;

                // Query
                $query = mysqli_query(
                    $mysqli,
                    "SELECT *
                    FROM gudang.anandam_purchase
                    WHERE doc_date BETWEEN '$tanggal_awal_db' AND '$tanggal_akhir_db'
                    ORDER BY item_name ASC"
                );

                $rows = [];
                while ($data = mysqli_fetch_assoc($query)) {
                    $rows[] = $data;
                    $total_grand += $data['grand_total'];
                }

                // GROUPING DARI $rows
                $grouped = [];
                foreach ($rows as $row) {
                    $kat = date('d-m-Y', strtotime($row['doc_date']));
                    $grouped[$kat][] = $row;
                }
                krsort($grouped);
            ?>

            <div class="card-header bg-light mb-3">
                <div class="card-title">
                    <i class="fas fa-coins mr-2 text-success"></i>
                    Total Grand Total:
                    <strong class="text-success">
                        Rp <?= number_format($total_grand, 0, '.', ','); ?>
                    </strong>
                </div>
            </div>

            
            <!-- CARD LIST -->
            <div id="cardMasukContainer" class="card-container">

                <?php foreach ($grouped as $kategori => $items) { ?>
                    <div class="kategori-title"><?= strtoupper($kategori) ?></div>

                    <?php foreach ($items as $data) { ?>
                        <div 
                            class="masuk-card"
                            data-item="<?= strtolower($data['item_name']) ?>"
                            data-supp="<?= strtolower($data['par_name']) ?>"
                            data-date="<?= date('d-m-Y', strtotime($data['doc_date'])) ?>"
                            data-doc="<?= strtolower($data['doc_no']) ?>"
                        >

                            <!-- BARIS 1: Tanggal + Unit -->
                            <div class="masuk-title">
                                <?= date('d-m-Y', strtotime($data['doc_date'])) ?> 
                                | 
                                <?= $data['doc_no'] ?>
                                <span class="right-text"><?= number_format($data['qty_def']) ?> Unit</span>
                            </div>

                            <!-- BARIS 2: Supplier + Modal -->
                            <div class="masuk-sub">
                                <?= $data['par_name'] ?>
                                <span class="right-text">@<?= number_format($data['price'], 0, ',', '.') ?></span>
                            </div>

                            <!-- BARIS 3: Item -->
                            <div class="masuk-sub" style="font-weight:700;">
                                <?= $data['item_name'] ?>
                            </div>
                        </div>
                    <?php } ?>

                <?php } ?>

            </div> <!-- END cardMasukContainer -->

        </div> <!-- END container -->
    </div> <!-- END card-body -->

</div> <!-- END card -->

<?php } ?>

<!-- ===========================
      CSS
============================= -->
<style>
.item-bold {
    font-weight: 700 !important;
    color: #000;
}


.full-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.left-tools {
    display: flex;
    align-items: center;
    gap: 10px;
}

.right-tools {
    display: flex;
    align-items: center;
}

@media (max-width: 768px) {
    .full-bar {
        gap: 6px;
    }

    .right-tools .export-btn span { display:none; }
}

.page-title {
    margin-left: 20px !important;
}

.daterangepicker .calendar-table {
    border-radius: 12px !important;
}

.daterangepicker .ranges li:hover {
    background: #1e88e5 !important;
    color: #fff !important;
}

/* Highlight hari ini */
.daterangepicker td.today {
    background: #1e88e5 !important;
    color: #fff !important;
    border-radius: 50% !important;
}

/* ============================
   FILTER BAR (Desktop)
============================ */
.filter-bar {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
}

.range-wrapper {
    flex: 1 !important;  /* biar input FULL WIDTH */
}

.left-tools,
.right-tools {
    flex-shrink: 0 !important; /* tombol tidak menekan input */
}

/* Input tanggal */
#tanggal_range {
    height: 42px;
    border-radius: 8px;
    min-width: 230px;
}

/* Tombol icon */
.btn-icon {
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 80px;
}

.card-container {
    display: flex;
    flex-direction: column;
}

.masuk-card {
    background: #fff;
    padding: 12px 16px;
    border-bottom: 1px solid #e9e9e9;
    cursor: pointer;
    transition: 0.12s ease;
}

.masuk-card:hover {
    background: #fff !important;
}

.masuk-title {
    font-size: 12px;
    font-weight: 700;
    color: #222;
    margin-bottom: 6px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.masuk-sub {
    font-size: 12px;
    color: #555;
    margin-bottom: 6px;
    line-height: 1.2;
}

.right-text {
    float: right;
    font-weight: 600;
    color: #000;
}

.kategori-title {
    font-size: 15px;
    font-weight: 800;
    color: #444;
    background: #f7f7f7;
    padding: 8px 10px;
    margin-top: 12px;
    border-left: 4px solid #007bff;
}
.action-bar {
    display: flex;
    gap: 10px;
    width: 100%;
}

.btn-action {
    flex: 1;
    padding: 10px 12px;
    border: none;
    border-radius: 8px;
    background: #1e88e5;
    color: white !important;
    font-size: 14px;
    font-weight: 600;
    text-align: center;
    cursor: pointer;
    transition: 0.15s ease;
}

.btn-action:hover {
    background: #166fbd;
    text-decoration: none;
}

.action-bar {
    display: flex;
    gap: 10px;
    width: 100%;
}

/* ================
   MOBILE 2×2 ICON GRID
   ================ */
@media (max-width: 768px) {

    .filter-bar {
        display: flex !important;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        width: 100%;
    }

    #tanggal_range {
        flex: 1;
        width: 100% !important;
    }

    .icon-btn {
        padding: 10px;
        font-size: 18px;
        margin: 0;
    }
}

/* Mobile: hide text, icon only */
@media (max-width: 768px) {
    .export-btn span {
        display: none;
    }

    .export-btn {
        padding: 10px 12px;
        border-radius: 8px;
        min-width: 45px;
        justify-content: center;
    }
}

/* ICON ONLY BUTTON – FLAT / CLEAN */
.icon-btn {
    border: none;
    background: transparent;
    padding: 8px;
    cursor: pointer;
    font-size: 18px;
    color: #555;           /* soft dark grey */
    transition: 0.2s ease;
}

.icon-btn:hover {
    color: #1e88e5;        /* biru soft */
    background: #f3f7ff;
    border-radius: 6px;
}

.icon-btn i {
    pointer-events: none;
}

.export-btn {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    background: transparent;    /* NO BACKGROUND */
    border: 1px solid #1e88e5;
    border-radius: 8px;
    color: #1e88e5;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.15s ease;
}

.export-btn:hover {
    background: #e8f3ff;        /* biru muda soft */
    border-color: #166fbd;
    color: #166fbd;
}

.disable-anim .masuk-card,
.disable-anim .masuk-card * {
    transition: none !important;
}

/* Hilangin animasi waktu baru load */
.disable-anim * {
    transition: none !important;
}

</style>

<script>
document.getElementById("searchMasuk").addEventListener("keyup", function () {
    let keyword = this.value.toLowerCase();
    let cards = document.querySelectorAll(".masuk-card");

    cards.forEach(card => {
        let item = card.getAttribute("data-item");
        let supp = card.getAttribute("data-supp");
        let date = card.getAttribute("data-date").toLowerCase();
        let doc  = card.getAttribute("data-doc").toLowerCase();

        let match =
            item.includes(keyword) ||
            supp.includes(keyword) ||
            date.includes(keyword) ||
            doc.includes(keyword);

        card.style.display = match ? "" : "none";
    });
});
</script>