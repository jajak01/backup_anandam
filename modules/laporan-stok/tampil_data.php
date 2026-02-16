<?php $search = $_POST['search'] ?? ''; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- <link rel="stylesheet" href="modules/tkdn/css_tkdn.css"> -->

</head>
<body>

        <div class="page-inner mt--5">

            <div class="card mt-4">
                <div id="mainPage">

        <div id="searchSticky">
            <div class="search-inner">
                <div class="input-group mt-3">
                    <input
                        type="text"
                        id="searchBox"
                        class="form-control"
                        placeholder="Cari item..."
                    >
                    <button
                        class="btn btn-primary"
                        id="searchBtn"
                        type="button"
                    >
                        🔍︎
                    </button>
                </div>
            </div>
        </div>

        <div id="searchSpacer"></div>

            <div id="cardContainer" class="card-container"></div>
        </div>

        <div id="detailPage" style="display:none; padding: 20px;">

            <button onclick="backToMain()" class="back-btn">← Kembali</button>

            <h2 id="d_title" class="detail-title"></h2>
            <div id="d_subtitle" class="detail-subtitle"></div>

            <hr class="divider">

            <div class="info-row"><b>Modal Awal</b><span id="d_modal_awal"></span></div>
            <div class="info-row"><b>Modal Baru</b><span id="d_modal_final"></span></div>

            <div class="info-row"><b>PL Harga</b><span id="d_plharga"></span></div>

            <hr class="divider">

            <h4 class="section-title">Stok</h4>
            <div class="info-row"><b>Total Stok</b><span id="d_stock"></span></div>

            <div class="info-row">
                <b>Tanggal Pembelian Terakhir</b>
                <span id="d_lastbuy"></span>
            </div>

            <div class="info-column">
                <b>Warehouse</b>
                <div id="d_warehouse"></div>
            </div>

            <?php if (!empty($_SESSION['hak_akses']) && $_SESSION['hak_akses'] === 'admin') { ?>
            <button id="pushMobile" type="button" class="action-btn btn-push">
                Push to Dashboard
            </button>
            <?php } ?>
        </div>

        <div id="panelOverlay" class="panel-overlay" onclick="closePanel()"></div>

        <div id="detailPanel" class="detail-panel">
            <button onclick="closePanel()" class="back-btn">← Close</button>

            <h2 id="p_title" class="detail-title"></h2>
            <div id="p_subtitle" class="detail-subtitle"></div>

            <hr class="divider">

            <div class="info-row"><b>Modal Awal</b><span id="p_modal_awal"></span></div>
            <div class="info-row"><b>Modal Baru</b><span id="p_modal_final"></span></div>

            <div class="info-row"><b>PL Harga</b><span id="p_plharga"></span></div>

            <hr class="divider">

            <h4 class="section-title">Stok</h4>
            <div class="info-row"><b>Total</b><span id="p_stock"></span></div>

            <div class="info-row">
                <b>Tanggal Pembelian Terakhir</b>
                <span id="p_lastbuy"></span>
            </div>

            <h4 class="section-title">Warehouse</h4>
            <div id="p_warehouse" class="info-row"></div>

            <?php if (!empty($_SESSION['hak_akses']) && $_SESSION['hak_akses'] === 'admin') { ?>
            <button id="pushDesktop" type="button" class="action-btn btn-push">
                Push to Dashboard
            </button>
            <?php } ?>

        </div>

        </div>
    </div>


  <!-- CSS MIRIP APPSHEET -->
    <style>
            action-btn.btn-primary {
            background: #007bff;
            border: none;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 13px;
        }
        .btn-primary:hover {
            background: #0069d9;
        }

        /* ========== ELEMENT DASAR LIST STOCK ========== */
        .back-btn {
            background: none;
            border: none;
            font-size: 14px;
            color: #555;
            padding: 6px 4px;
            cursor: pointer;
        }
        .back-btn:hover {
            color: #222;
        }

        .stock-card {
            background: #fff;
            padding: 12px 16px;
            border-bottom: 1px solid #e9e9e9;
            cursor: pointer;
            transition: 0.12s ease;
        }

        .card-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
        }

        .card-left {
            flex: 1;
            min-width: 0;
        }

        .stock-title {
            font-size: 12px;
            font-weight: 700;
            color: #222;
            margin-bottom: 6px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .stock-sub {
            font-size: 12px;
            color: #555;
            margin-bottom: 6px;
            line-height: 1.2;
        }

        .card-right {
            width: 100px;
            text-align: right;
            font-size: 11px;
            color: #333;
            font-weight: 600;
        }

        .wh-row {
            margin-bottom: 4px;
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

        /* ========== STYLE DETAIL (KEDUA PANEL) ========== */

        .detail-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 4px;
            color: #222;
        }

        .detail-subtitle,
        .detail-sub,
        #p_subtitle {
            font-size: 11px;
            color: #666;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        /* SECTION */
        .section-title {
            font-size: 13px;
            margin-top: 16px;
            margin-bottom: 6px;
            font-weight: 700;
            color: #444;
        }

        /* LABEL & VALUE */
        .info-row {
            display: flex;
            flex-direction: column;
            padding: 6px 0;
            font-size: 12px;
            color: #333;
        }

        .info-row b {
            font-weight: 700;
            margin-bottom: 2px;
        }

        .info-row span {
            font-weight: 500;
            color: #333;
        }

        .info-column {
            margin-top: 4px;
            font-size: 12px;
        }

        .divider {
            margin: 12px 0 14px 0;
            border: 0;
            border-top: 1px solid #e0e0e0;
        }

        /* Warehouse detail */
        .warehouse-item {
            font-size: 12px;
            color: #444;
            margin-bottom: 4px;
        }

        /* ========== PANEL KANAN (DESKTOP) ========== */

        .detail-panel {
            position: fixed;
            top: 0;
            right: -360px;
            width: 320px;
            height: 100vh;
            background: #ffffff;
            box-shadow: -4px 0 18px rgba(0,0,0,0.12);
            padding: 22px;
            z-index: 9999;
            overflow-y: auto;
            transition: right .25s ease;
            border-left: 1px solid #e6e6e6;
            font-family: 'Inter','Segoe UI',sans-serif;
        }

        .detail-panel.open {
            right: 0;
        }

        /* TITLE PADA PANEL KANAN */
        .detail-panel h2 {
            font-size: 16px;
            font-weight: 700;
            color: #222;
            margin-bottom: 4px;
        }

        /* OVERLAY */
        .panel-overlay {
            position: fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background: rgba(0,0,0,0.35);
            z-index: 9998;
            visibility: hidden;
            opacity: 0;
            transition: .25s ease;
        }

        .panel-overlay.open {
            visibility: visible;
            opacity: 1;
        }

        /* BUTTON */
        .close-btn {
            background: #f05454;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            margin-top: 20px;
            width: 100%;
            cursor: pointer;
            font-size: 13px;
        }
        .close-btn:hover {
            background: #d94747;
        }

        /* NON-AKTIF DI MOBILE */
        @media (max-width: 991px) {
            .detail-panel, .panel-overlay {
                display: none !important;
            }
        }


        /* ============================
        MODERN ACTION BUTTONS
        ============================ */
        .action-btn {
            width: 70%;
            max-width: 260px;
            padding: 10px 14px;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s ease;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            display: block;
            margin: 10px auto;  
        }

        /* Push to Dashboard */
        .btn-push {
            background: linear-gradient(135deg, #4D9EFF, #2F80ED);
            color: white;
        }
        .btn-push:hover {
            background: linear-gradient(135deg, #3A8AF0, #256fdb);
            box-shadow: 0 3px 10px rgba(33, 115, 220, 0.25);
        }

        /* Tutup */
        .btn-close-modern {
            background: #F96C6C;
            color: white;
        }
        .btn-close-modern:hover {
            background: #e35757;
            box-shadow: 0 3px 10px rgba(250, 95, 95, 0.25);
        }

        #searchBox,
        #searchBtn {
            height: 44px;
            background: #f1f1f1ff
        }

        #searchBtn {
            padding: 0 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #searchSticky {
            position: fixed;
            top: 50px;
            left: 0;
            right: 0;
            background: #ffffff; 
            z-index: 100;
            border-bottom: 1px solid #e0e0e0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            padding: 10px 0;

            padding-left: 100px;
            padding-right: 100px;
            padding-bottom: 10px;
        }

        .search-inner {
            max-width: auto; /*untuk lebarin ukuran card / dibuat none*/
            margin: 0 auto;
            padding: 0 20px;
        }

        /* sidebar minimize */
        .sidebar_minimize #searchSticky {
            left: 0px;         
        }

        #searchSpacer {
            height: 60px; 
        }

    </style>

</div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="modules/laporan-stok/script.js"></script>

</body>
</html>