<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<?php

// mencegah direct access file PHP agar file PHP tidak bisa diakses langsung
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    header('location: 404.html');
    exit;
}

// Mulai session hanya jika belum dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function indoDate($date) {
    if ($date == "-" || empty($date)) return "-";

    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    $parts = explode("-", $date);

    $tahun  = $parts[0];
    $bulan_angka = (int)$parts[1];
    $hari   = $parts[2];

    return $hari . " " . $bulan[$bulan_angka] . " " . $tahun;
}
?>

<div class="panel-header bg-secondary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="page-title text-white">
                <i class="fas fa-home mr-2"></i> Dashboard
            </h4>
        </div>
    </div>
</div>

<div class="page-inner mt--5">
    <div class="row row-card-no-pd mt--2">
        <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-success bubble-shadow-small">
                                <i class="flaticon-box"></i>
                            </div>
                        </div>
                        <div class="col-7 col-stats">
                            <div class="numbers">
                                <p class="card-category">
                                    <a href="?module=laporan_barang_masuk" class="text-secondary font-weight-bold" style="text-decoration:none;">
                                        Pembelian Hari Ini
                                    </a>
                                </p>
                                <?php
                                $query = mysqli_query($mysqli, "SELECT SUM(grand_total) as total_grand_total 
                                                               FROM gudang.anandam_purchase 
                                                               WHERE doc_date = CURDATE();")
                                    or die('Ada kesalahan pada query total penjualan : ' . mysqli_error($mysqli));
                                $data = mysqli_fetch_assoc($query);
                                $total_penjualan = $data['total_grand_total'] ?? 0;
                                ?>
                                <h4 class="card-title"><?php echo number_format($total_penjualan, 0, '', '.'); ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-success bubble-shadow-small">
                                <i class="flaticon-box-2 text-secondary"></i>
                            </div>
                        </div>
                        <div class="col-7 col-stats">
                            <div class="numbers">
                                <p class="card-category">
                                    <a href="?module=laporan_barang_keluar" class="text-secondary font-weight-bold" style="text-decoration:none;">
                                        Penjualan Hari Ini
                                    </a>
                                </p>
                                <?php
                                $query = mysqli_query($mysqli, "SELECT SUM(grand_total) as total_grand_total 
                                                               FROM gudang.anandam_sales 
                                                               WHERE doc_date = CURDATE();")
                                    or die('Ada kesalahan pada query total penjualan : ' . mysqli_error($mysqli));
                                $data = mysqli_fetch_assoc($query);
                                $total_penjualan = $data['total_grand_total'] ?? 0;
                                ?>
                                <h4 class="card-title"><?php echo number_format($total_penjualan, 0, '', '.'); ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-success bubble-shadow-small">
                                <i class="flaticon-box-2 text-secondary"></i>
                            </div>
                        </div>
                        <div class="col col-stats ml-3 ml-sm-0">
                            <div class="numbers">
                                <p class="card-category">
                                    <a href="?module=laporan_stok" class="text-secondary font-weight-bold" style="text-decoration:none;">
                                        Nilai Total Stok (HPP)
                                    </a>
                                </p>
                                <?php
                                $query = mysqli_query($mysqli, "SELECT SUM(grand_total) AS total_sum FROM gudang.anandam_stok_gudang")
                                    or die('Ada kesalahan pada query total stok : ' . mysqli_error($mysqli));
                                $data = mysqli_fetch_assoc($query);
                                $total_sum = $data['total_sum'] ?? 0;
                                ?>
                                <h4 class="card-title"><?php echo number_format($total_sum, 0, '', '.'); ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr class="mt-1 pb-2">

    <!-- SEARCH FILTER -->
    <div class="card mb-3 p-3">
        <div class="row">
            <div class="col-md-6">
                <input 
                    type="text" 
                    id="searchInput" 
                    class="form-control" 
                    placeholder="Cari item berdasarkan nama..."
                >
            </div>

            <div class="col-md-6 mt-2 mt-md-0">
                <input 
                    type="text" 
                    id="dateRange"
                    class="form-control"
                    placeholder="Pilih rentang tanggal..."
                >
            </div>

        </div>
    </div>

    <?php
    $query_dash = mysqli_query($mysqli, "
        SELECT *
        FROM dashboard_items
        ORDER BY created_at DESC
    ") or die(mysqli_error($mysqli));
    ?>

    <div class="row">

    <?php while ($d = mysqli_fetch_assoc($query_dash)) : ?>

        <div class="col-12 dashboard-item" 
            data-lastbuy="<?= $d['last_purchase_date'] ?>">
            <div class="card shadow-sm mb-2 dashboard-item-card">
                <div class="card-body p-2">

                    <div class="d-flex justify-content-between">

                        <!-- KIRI -->
                        <div class="left">
                            <h4 class="mb-1 dashboard-item-title">
                                <?= htmlspecialchars($d['item_name']) ?>
                            </h4>

                            <div class="dashboard-item-text">
                                Modal : Rp <?= number_format($d['modal_final'],0,',','.') ?><br>
                                PL : Rp <?= number_format($d['pl_harga'], 0, ',', '.') ?>
                            </div>
                        </div>

                        <!-- KANAN -->
                        <div class="right text-right">
                            <div class="dashboard-item-text text-right">
                                Total Stok : <?= number_format($d['final_stock'],0,'','.') ?><br>
                                Last Buy : 
                                <?php 
                                    echo $d['last_purchase_date'] 
                                        ? indoDate($d['last_purchase_date']) 
                                        : "-"; 
                                ?>
                            </div>
                        </div>

                    </div>

                    <hr class="dashboard-divider">

                    <div class="d-flex justify-content-between align-items-center">

                        <?php if ($_SESSION['hak_akses'] == "admin") : ?>
                            <a href="javascript:void(0)" 
                            onclick="deleteDashboardItem(<?= $d['id'] ?>)"
                            class="text-danger"
                            style="font-size:18px;"
                            title="Hapus item">
                                <i class="fas fa-trash trash-icon"></i>
                            </a>
                        <?php else: ?>
                            <div></div>
                        <?php endif; ?>

                        <small class="dashboard-pushed-by">
                            Pushed by: <?= htmlspecialchars($d['pushed_by']) ?>
                        </small>

                    </div>
                </div>
            </div>
        </div>

    <?php endwhile; ?>

    </div>

    <?php if (mysqli_num_rows($query_dash) == 0): ?>
        <div class="col-12 text-center text-muted py-5">
            <h5>Belum ada item yang ditambahkan ke dashboard.</h5>
            <p>Silakan push item dari halaman Laporan Stok.</p>
        </div>
    <?php endif; ?>

<style>
    /* Ukuran card lebih kecil */
    .dashboard-item-card {
        padding: 10px 14px !important;
        border-radius: 10px;
    }

    /* Judul item */
    .dashboard-item-title {
        font-size: 13px !important;
        color: #000 !important;
        font-weight: 600;
    }

    /* Teks deskripsi kiri & kanan */
    .dashboard-item-text {
        font-size: 12px !important;
        color: #000 !important;
    }

    /* Garis */
    .dashboard-divider {
        margin: 6px 0 !important;
    }

    /* Pushed by */
    .dashboard-pushed-by {
        font-size: 11px !important;
        color: #000 !important;
    }

    /* Icon trash diperkecil */
    .trash-icon {
        font-size: 15px !important;
    }
</style>

<script>
    // Search Item & Date
    document.getElementById("searchInput").addEventListener("input", filterCards);

    function filterCards() {
        let text = document.getElementById("searchInput").value.toLowerCase();

        let range = document.getElementById("dateRange").value;
        let start = null;
        let end = null;

        if (range.includes(" to ")) {
            const parts = range.split(" to ");
            start = parts[0];
            end   = parts[1];
        }

        let cards = document.querySelectorAll(".dashboard-item");

        cards.forEach(card => {
            let name = card.querySelector(".dashboard-item-title").textContent.toLowerCase();
            let rawDate = card.getAttribute("data-lastbuy");

            let matchName = name.includes(text);
            let matchDate = true;

            if ((start || end) && rawDate) {
                if (start && rawDate < start) matchDate = false;
                if (end && rawDate > end) matchDate = false;
            }

            card.style.display = (matchName && matchDate) ? "" : "none";
        });
    }

    flatpickr("#dateRange", {
        mode: "range",
        dateFormat: "Y-m-d",
        onChange: function() {
            filterCards();
        }
    });

    // delete Dashboard
    function deleteDashboardItem(id) {
        if (!confirm("Yakin ingin menghapus item ini dari dashboard?")) return;

        fetch('modules/dashboard/hapus_item.php', {
            method: 'POST',
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "id=" + id
        })
        .then(res => res.text())
        .then(res => {
            if (res === "OK") {
                location.reload();
            } else {
                alert("Gagal menghapus: " + res);
            }
        });
    }
</script>

