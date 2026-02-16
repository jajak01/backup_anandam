<?php $stok = $_POST['stok'] ?? ''; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tampil Data TKDN</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="modules/tkdn/css_tkdn.css">
</head>
<body>

<div class="page-inner mt--5">

    <div class="card mt-4">
        <div id="mobileDetail" class="mobile-detail" style="display:none;">
            <button onclick="closeMobileDetail()" class="back-btn">← Kembali</button>

            <h3 id="m_title"></h3>
            <p id="m_sub"></p>

            <hr>

            <div class="section-label">Harga</div>
            <div class="detail-row"><div class="label">Modal</div><div class="value" id="m_modal"></div></div>
            <div class="detail-row"><div class="label">Dealer</div><div class="value" id="m_dealer"></div></div>
            <div class="detail-row"><div class="label">Prinsiple</div><div class="value" id="m_principle"></div></div>
            <div class="detail-row"><div class="label">Tayang</div><div class="value" id="m_tayang"></div></div>

            <hr>

            <div class="section-label">Spesifikasi</div>
            <div class="value" id="m_spesifikasi"></div>
        </div>

        <div id="detailPanel" class="detail-panel">

            <h3 id="d_title"></h3>
            <p id="d_sub"></p>

            <hr>

            <div class="section-label">Harga</div>
            <div class="detail-row"><div class="value">Modal</div><div class="label" id="d_modal"></div></div>
            <div class="detail-row"><div class="value">Dealer</div><div class="label" id="d_dealer"></div></div>
            <div class="detail-row"><div class="value">Prinsiple</div><div class="label" id="d_principle"></div></div>
            <div class="detail-row"><div class="value">Tayang</div><div class="label" id="d_tayang"></div></div>

            <hr>

            <div class="section-label">Informasi Produk</div>
            <div class="detail-row"><div class="value">Kategori</div><div class="label" id="d_kategori"></div></div>
            <div class="detail-row"><div class="value">Nama</div><div class="label" id="d_nama"></div></div>
            <div class="detail-row"><div class="value">Processor</div><div class="label" id="d_processor"></div></div>
            <div class="detail-row"><div class="value">RAM</div><div class="label" id="d_ram"></div></div>
            <div class="detail-row"><div class="value">SSD</div><div class="label" id="d_ssd"></div></div>
            <div class="detail-row"><div class="value">HDD</div><div class="label" id="d_hdd"></div></div>

            <hr>

            <div class="section-label">TKDN</div>
            <div class="detail-row"><div class="value">Sertifikat</div><div class="label" id="d_sertif"></div></div>
            <div class="detail-row"><div class="value">Persentase</div><div class="label" id="d_persen"></div></div>

            <hr>

            <div class="section-label">Informasi Tambahan</div>
            <div class="detail-row"><div class="value">No Merek</div><div class="label" id="d_merek"></div></div>
            <div class="detail-row"><div class="value">Distributor</div><div class="label" id="d_distri"></div></div>

            <hr>
    
            <div class="section-label">Spesifikasi Lengkap</div>
            <div id="d_spesifikasi" class="value"></div>

            <button onclick="closePanel()" class="btn btn-danger mt-3">Tutup</button>
        </div>

        <div id="panelBackdrop" class="panel-backdrop"></div>

        <div id="filterPanel" class="filter-panel">
            <div class="filter-inner">

                <h4 style="margin-bottom:12px;">Filter</h4>

                <div class="filter-item" onclick="toggleKategoriList()">
                    <span>Kategori</span>
                    <i class="fa fa-chevron-right"></i>
                </div>

                <div class="filter-item" onclick="openProcessorPanel()">
                    <span>Processor</span>
                    <i class="fa fa-chevron-right"></i>
                </div>

                <div class="filter-item" onclick="openRamPanel()">
                    <span>RAM</span>
                    <i class="fa fa-chevron-right"></i>
                </div>

                <div class="filter-item" onclick="openSSDPanel()">
                    <span>SSD</span>
                    <i class="fa fa-chevron-right"></i>
                </div>

                <div class="filter-item" onclick="openHDDPanel()">
                    <span>HDD</span>
                    <i class="fa fa-chevron-right"></i>
                </div>

                <div class="filter-item" onclick="openVGAPanel()">
                    <span>VGA</span>
                    <i class="fa fa-chevron-right"></i>
                </div>

                <div class="filter-item" onclick="openLayarPanel()">
                    <span>LAYAR</span>
                    <i class="fa fa-chevron-right"></i>
                </div>

                <div class="filter-item" onclick="openOSPanel()">
                    <span>OS</span>
                    <i class="fa fa-chevron-right"></i>
                </div>

                <div class="filter-item" onclick="openGaransiPanel()">
                    <span>GARANSI</span>
                    <i class="fa fa-chevron-right"></i>
                </div>

                <!--
                <div class="filter-item" onclick="openSertifikatPanel()">
                    <span>SERTIFIKAT TKDN(blm)</span>
                    <i class="fa fa-chevron-right"></i>
                </div>

                <div class="filter-item" onclick="openNoMerekPanel()">
                    <span>NO MEREK(blm)</span>
                    <i class="fa fa-chevron-right"></i>
                </div>

                <div class="filter-item" onclick="openNamaLengkapPanel()">
                    <span>NAMA LENGKAP(blm)</span>
                    <i class="fa fa-chevron-right"></i>
                </div>

                <div class="filter-item" onclick="openSpesifikasiPanel()">
                    <span>SPESIFIKASI LENGKAP(blm)</span>
                    <i class="fa fa-chevron-right"></i>
                </div>

                <div class="filter-item" onclick="openDistriPanel()">
                    <span>DISTRI (blm)</span>
                    <i class="fa fa-chevron-right"></i>
                </div>

                -->

                <div id="kategoriList" class="filter-sublist"></div>

                <div class="filter-footer two-buttons">
                    <button onclick="clearFilter()" class="btn-clear">Clear</button>
                    <button onclick="applyFilter()" class="btn-apply">Apply</button>
                </div>



                <!-- PROCESSOR PANEL -->
                <div id="processorPanel" class="filter-panel">
                    <div class="filter-inner">
                        <h4 style="margin-bottom:15px;">
                            <i class="fa fa-chevron-left" onclick="backToMainFilter()"
                            style="cursor:pointer; margin-right:8px;"></i>
                            Processor
                        </h4>

                        <input type="text" id="processorSearch" class="form-control" placeholder="Cari processor...">

                        <div id="processorList" style="margin-top:15px;"></div>
                    </div>

                    <div class="filter-footer two-buttons">
                        <button onclick="clearProcessor()" class="btn-clear">Clear</button>
                        <button onclick="applyProcessor()" class="btn-apply">Apply</button>
                    </div>
                </div>

                <!-- KATEGORI PANEL -->
                <div id="kategoriPanel" class="filter-panel">
                    <div class="filter-inner">
                        <h4 style="margin-bottom:15px;">
                            <i class="fa fa-chevron-left" onclick="backToMainFilter()"
                            style="cursor:pointer; margin-right:8px;"></i>
                            Kategori
                        </h4>

                        <!-- SEARCH BAR (TAMBAHAN) -->
                        <input type="text" id="kategoriSearch" class="form-control" placeholder="Cari kategori..." style="margin-bottom:10px;">

                        <!-- LIST KATEGORI (tetap checkbox) -->
                        <div id="kategoriPanelList"></div>


                    </div>

                    <div class="filter-footer two-buttons">
                        <button onclick="clearFilter()" class="btn-clear">Clear</button>
                        <button onclick="applyFilter()" class="btn-apply">Apply</button>
                    </div>
                </div>
                <!-- RAM PANEL -->
                <div id="ramPanel" class="filter-panel">
                    <div class="filter-inner">

                        <h4 style="margin-bottom:15px;">
                            <i class="fa fa-chevron-left" onclick="backToMainFilter()"
                            style="cursor:pointer; margin-right:8px;"></i>
                            RAM
                        </h4>

                        <input type="text" id="ramSearch" class="form-control" placeholder="Cari RAM...">

                        <div id="ramList" style="margin-top:15px;"></div>

                    </div>

                    <div class="filter-footer two-buttons">
                        <button onclick="clearRam()" class="btn-clear">Clear</button>
                        <button onclick="applyRam()" class="btn-apply">Apply</button>
                    </div>
                </div>
                
                <!-- SSD PANEL -->
                <div id="ssdPanel" class="filter-panel">
                    <div class="filter-inner">
                        <h4 style="margin-bottom:15px;">
                            <i class="fa fa-chevron-left" onclick="backToMainFilter()"
                            style="cursor:pointer; margin-right:8px;"></i>
                            SSD
                        </h4>

                        <input type="text" id="ssdSearch" class="form-control" placeholder="Cari SSD...">

                        <div id="ssdPanelList"></div>
                    </div>

                    <div class="filter-footer two-buttons">
                        <button onclick="clearSSD()" class="btn-clear">Clear</button>
                        <button onclick="applySSD()" class="btn-apply">Apply</button>
                    </div>
                </div>

                <!-- HDD PANEL -->
                <div id="hddPanel" class="filter-panel">
                    <div class="filter-inner">
                        <h4 style="margin-bottom:15px;">
                            <i class="fa fa-chevron-left" onclick="backToMainFilter()"
                            style="cursor:pointer; margin-right:8px;"></i>
                            HDD
                        </h4>

                        <input type="text" id="hddSearch" class="form-control" placeholder="Cari HDD...">

                        <div id="hddPanelList"></div>

                    </div>

                    <div class="filter-footer two-buttons">
                        <button onclick="clearHDD()" class="btn-clear">Clear</button>
                        <button onclick="applyHDD()" class="btn-apply">Apply</button>
                    </div>
                </div>

                <!-- VGA PANEL -->
                <div id="vgaPanel" class="filter-panel">
                    <div class="filter-inner">
                        <h4 style="margin-bottom:15px;">
                            <i class="fa fa-chevron-left" onclick="backToMainFilter()"
                            style="cursor:pointer; margin-right:8px;"></i>
                            VGA
                        </h4>

                        <input type="text" id="vgaSearch" class="form-control" placeholder="Cari VGA...">

                        <div id="vgaPanelList"></div>

                    </div>

                    <div class="filter-footer two-buttons">
                        <button onclick="clearVGA()" class="btn-clear">Clear</button>
                        <button onclick="applyVGA()" class="btn-apply">Apply</button>
                    </div>
                </div>
                
                <!-- LAYAR PANEL -->
                <div id="layarPanel" class="filter-panel">
                    <div class="filter-inner">
                        <h4 style="margin-bottom:15px;">
                            <i class="fa fa-chevron-left" onclick="backToMainFilter()"
                            style="cursor:pointer; margin-right:8px;"></i>
                            Layar
                        </h4>

                        <input type="text" id="layarSearch" class="form-control" placeholder="Cari Layar...">

                        <div id="LayarPanelList"></div>

                    </div>

                    <div class="filter-footer two-buttons">
                        <button onclick="clearLayar()" class="btn-clear">Clear</button>
                        <button onclick="applyLayar()" class="btn-apply">Apply</button>
                    </div>
                </div>

                <!-- OS PANEL -->
                <div id="osPanel" class="filter-panel">
                    <div class="filter-inner">
                        <h4 style="margin-bottom:15px;">
                            <i class="fa fa-chevron-left" onclick="backToMainFilter()"
                            style="cursor:pointer; margin-right:8px;"></i>
                            OS
                        </h4>

                        <input type="text" id="osSearch" class="form-control" placeholder="Cari OS...">

                        <div id="osPanelList"></div>

                    </div>

                    <div class="filter-footer two-buttons">
                        <button onclick="clearOS()" class="btn-clear">Clear</button>
                        <button onclick="applyOS()" class="btn-apply">Apply</button>
                    </div>
                </div>

                <!-- GARANSI PANEL -->
                <div id="garansiPanel" class="filter-panel">
                    <div class="filter-inner">
                        <h4 style="margin-bottom:15px;">
                            <i class="fa fa-chevron-left" onclick="backToMainFilter()"
                            style="cursor:pointer; margin-right:8px;"></i>
                            Garansi
                        </h4>

                        <input type="text" id="garansiSearch" class="form-control" placeholder="Cari Garansi...">

                        <div id="garansiPanelList"></div>

                    </div>

                    <div class="filter-footer two-buttons">
                        <button onclick="clearGaransi()" class="btn-clear">Clear</button>
                        <button onclick="applyGaransi()" class="btn-apply">Apply</button>
                    </div>
                </div>

                
                <!-- SERTIFIKAT_TKDN PANEL 
                <div id="sertifikatPanel" class="filter-panel">
                    <div class="filter-inner">
                        <h4 style="margin-bottom:15px;">
                            <i class="fa fa-chevron-left" onclick="backToMainFilter()"
                            style="cursor:pointer; margin-right:8px;"></i>
                            Sertifikat TKDN
                        </h4>

                        <div id="sertifikatPanelList"></div>

                    </div>

                    <div class="filter-footer two-buttons">
                        <button onclick="clearSertifikat()" class="btn-clear">Clear</button>
                        <button onclick="applySertifikat()" class="btn-apply">Apply</button>
                    </div>
                </div>

                -->

                <!-- NO_MEREK PANEL 
                <div id="nomerekPanel" class="filter-panel">
                    <div class="filter-inner">
                        <h4 style="margin-bottom:15px;">
                            <i class="fa fa-chevron-left" onclick="backToMainFilter()"
                            style="cursor:pointer; margin-right:8px;"></i>
                            No Merek
                        </h4>

                        <div id="nomerekPanelList"></div>

                    </div>

                    <div class="filter-footer two-buttons">
                        <button onclick="clearNoMerek()" class="btn-clear">Clear</button>
                        <button onclick="applyNoMerek()" class="btn-apply">Apply</button>
                    </div>
                </div>

                -->

                <!-- NAMA_LENGKAP PANEL 
                <div id="namalengkapPanel" class="filter-panel">
                    <div class="filter-inner">
                        <h4 style="margin-bottom:15px;">
                            <i class="fa fa-chevron-left" onclick="backToMainFilter()"
                            style="cursor:pointer; margin-right:8px;"></i>
                            Nama Item
                        </h4>

                        <div id="namalengkapPanelList"></div>

                    </div>

                    <div class="filter-footer two-buttons">
                        <button onclick="clearNamaLengkap()" class="btn-clear">Clear</button>
                        <button onclick="applyNamaLengkap()" class="btn-apply">Apply</button>
                    </div>
                </div>

                -->

                <!-- SPESIFIKASI_LENGKAP PANEL 
                <div id="spesifikasiPanel" class="filter-panel">
                    <div class="filter-inner">
                        <h4 style="margin-bottom:15px;">
                            <i class="fa fa-chevron-left" onclick="backToMainFilter()"
                            style="cursor:pointer; margin-right:8px;"></i>
                            Spesifikasi Lengkap
                        </h4>

                        <div id="spesifikasiPanelList"></div>

                    </div>

                    <div class="filter-footer two-buttons">
                        <button onclick="clearSpesifikasi()" class="btn-clear">Clear</button>
                        <button onclick="applySpesifikasi()" class="btn-apply">Apply</button>
                    </div>
                </div>

                -->

                <!-- DISTRI PANEL 
                <div id="distriPanel" class="filter-panel">
                    <div class="filter-inner">
                        <h4 style="margin-bottom:15px;">
                            <i class="fa fa-chevron-left" onclick="backToMainFilter()"
                            style="cursor:pointer; margin-right:8px;"></i>
                            Distri
                        </h4>

                        <div id="distriPanelList"></div>

                    </div>

                    <div class="filter-footer two-buttons">
                        <button onclick="clearDistri()" class="btn-clear">Clear</button>
                        <button onclick="applyDistri()" class="btn-apply">Apply</button>
                    </div>
                </div>

                -->

            </div>
        </div>

        <div class="w-100 px-2 mt-4">

            <div class="tkdn-toggle">
                <div id="toggleSwitch" class="toggle-switch">
                    <div class="toggle-circle"></div>
                </div>
                <span id="toggleLabel" class="toggle-label">TKDN</span>
            </div>

            <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                <input type="text" id="searchBox" placeholder="Cari item..." class="form-control">
                <button id="openFilter" class="btn btn-light" style="border:1px solid #ddd; padding:6px 10px; border-radius:6px;">
                    <i class="fa fa-filter"></i>
                </button>
            </div>

            <div id="activeFilters" style="
                margin-bottom:10px;
                display:flex;
                flex-wrap:wrap;
                gap:6px;
            "></div>

            <div id="cardContainer" class="card-container"></div>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="modules/tkdn/js_tkdn.js"></script>

</div>
</body>
</html>