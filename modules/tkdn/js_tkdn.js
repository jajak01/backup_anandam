let kategoriFilter = null;
let processorFilter = "";
let ramFilter = "";
let ssdFilter = "";
let hddFilter = "";
let vgaFilter = "";
let layarFilter = "";
let osFilter = "";
let garansiFilter = "";

let modeTKDN = "tkdn";

let masterData = [];

$("#btnTKDN").on("click", function() {
    modeTKDN = "tkdn";

    $("#btnTKDN").addClass("active");
    $("#btnNonTKDN").removeClass("active");

    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
});

$("#btnNonTKDN").on("click", function() {
    modeTKDN = "non";

    $("#btnNonTKDN").addClass("active");
    $("#btnTKDN").removeClass("active");

    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
});

$(document).ready(function () {
    // Daftar semua sub-panel
    $("#filterPanel, #kategoriPanel, #processorPanel, #ramPanel, #ssdPanel, #hddPanel, #vgaPanel, #layarPanel, #osPanel, #garansiPanel, #sertifikatPanel, #nomerekPanel, #namalengkapPanel, #spesifikasiPanel, #distriPanel")
    .on("click", function(e) {
        e.stopPropagation();
    });

    loadCards();

    $("#searchBox").on("keyup", function () {
        loadCards(
            $("#searchBox").val(),
            kategoriFilter,
            processorFilter,
            ramFilter,
            ssdFilter,
            hddFilter,
            vgaFilter,
            layarFilter,
            osFilter,
            garansiFilter
        );
    });

    // Click backdrop to close
    $("#panelBackdrop").on("click", function () {

        // Tutup semua panel detail & filter
        $("#detailPanel").removeClass("open");
        $(".filter-panel").removeClass("open");
        
        // Tutup sublist kategori jika ada
        $("#kategoriList").hide();

        // Sembunyikan backdrop
        $("#panelBackdrop").removeClass("show");
    });

    // Prevent clicks inside the detail panel from bubbling
    $("#detailPanel").on("click", function (e) {
        e.stopPropagation();
    });

    // Prevent clicks inside the filter panels from bubbling
    $("#filterPanel, #kategoriPanel, #processorPanel").on("click", function(e) {
        e.stopPropagation();
    });

    $("#ramPanel").on("click", function(e) {
        e.stopPropagation();
    });
    
    $("#openFilter").on("click", function () {
        $("#filterPanel").addClass("open");
        $("#panelBackdrop").addClass("show");
    });

    $("#toggleSwitch").click(function () {
        $(this).toggleClass("off");

        if ($(this).hasClass("off")) {
            modeTKDN = "non";
            $("#toggleLabel").text("NON TKDN");
        } else {
            modeTKDN = "tkdn";
            $("#toggleLabel").text("TKDN");
        }

        loadCards();
    });

    $(".filter-panel").on("click", function(e) {
        e.stopPropagation();
    });
});

// --- FUNGSI UTAMA ---

function loadCards(
    search = "",
    kategori = null,
    processor = "",
    ram = "",
    ssd = "",
    hdd = "",
    vga = "",
    layar = "",
    os = "",
    garansi = ""
) {

    $.ajax({
        url: 'modules/tkdn/get_tkdn_data.php',
        type: 'POST',
        data: { 
            search: search,
            kategori: kategori,
            processor: processor,
            ram: ram,
            ssd: ssd,
            hdd: hdd,
            vga: vga,
            layar: layar,
            os: os,
            garansi: garansi
        },

        dataType: 'json',
        success: function (response) {

            if (!response || !Array.isArray(response.data)) {
                $("#cardContainer").html('<div class="text-muted">Terjadi kesalahan: response tidak valid.</div>');
                return;
            }

            let merged = {};

            // Simpan data asli sekali aja
            masterData = response.data;

            // Lalu gunakan masterData sebagai sumber
            masterData.forEach(row => {
                let modal = row.modal;
                if (!modal || modal === "0" || modal === "0.00" || Number(modal) === 0) {
                    return;
                }

                let kategori = (row.kategori || "").toUpperCase();
                let key = row.id ?? row.no_merek ?? row.nama_lengkap;

                // Cek duplikat key dan gabungkan (jika perlu) - Sesuai logika asli
                // Jika tidak ada logika penggabungan, biarkan saja
                merged[key] = {
                    kategori: kategori,
                    nama: row.nama_lengkap,
                    modal: row.modal,
                    dealer: row.dealer,
                    principle: row.principle,
                    tayang: row.tayang,

                    processor: row.processor || "",
                    ram: row.ram || "",
                    ssd: row.ssd || "",
                    hdd: row.hdd || "",
                    vga: row.vga || "",
                    layar: row.layar || "",
                    os: row.os || "",
                    garansi: row.garansi || "",

                    distri: row.distri || "",
                    sertifikat: row.sertifikat_tkdn,
                    persen: row.persentase,
                    merek: row.no_merek,
                    spesifikasi: row.spesifikasi_lengkap
                };
            });

            // === FILTER KATEGORI ===
            if (kategori && Array.isArray(kategori) && kategori.length > 0) {
                let lowerList = kategori.map(k => k.toLowerCase());

                merged = Object.fromEntries(
                    Object.entries(merged).filter(([key, item]) => {
                        return lowerList.includes((item.kategori || "").toLowerCase());
                    })
                );
            }

            // === FILTER PROCESSOR ===
            if (processor && processor !== "") {
                merged = Object.fromEntries(
                    Object.entries(merged).filter(([key, item]) => {
                        return (item.processor || "").toLowerCase().includes(processor.toLowerCase());
                    })
                );
            }

            // === FILTER RAM ===
            if (ram && ram !== "") {
                merged = Object.fromEntries(
                    Object.entries(merged).filter(([key, item]) => {
                        return (item.ram || "").toLowerCase().includes(ram.toLowerCase());
                    })
                );
            }

            // === FILTER SSD ===
            if (ssd && ssd !== "") {
                merged = Object.fromEntries(
                    Object.entries(merged).filter(([key, item]) => {
                        return (item.ssd || "").toLowerCase().includes(ssd.toLowerCase());
                    })
                );
            }

            // === FILTER HDD ===
            if (hdd && hdd !== "") {
                merged = Object.fromEntries(
                    Object.entries(merged).filter(([key, item]) => {
                        return (item.hdd || "").toLowerCase().includes(hdd.toLowerCase());
                    })
                );
            }

            // === FILTER VGA ===
            if (vga && vga !== "") {
                merged = Object.fromEntries(
                    Object.entries(merged).filter(([key, item]) => {
                        return (item.vga || "").toLowerCase().includes(vga.toLowerCase());
                    })
                );
            }

            // === FILTER LAYAR ===
            if (layar && layar !== "") {
                merged = Object.fromEntries(
                    Object.entries(merged).filter(([key, item]) => {
                        return (item.layar || "").toLowerCase().includes(layar.toLowerCase());
                    })
                );
            }

            // === FILTER OS ===
            if (os && os !== "") {
                merged = Object.fromEntries(
                    Object.entries(merged).filter(([key, item]) => {
                        return (item.os || "").toLowerCase().includes(os.toLowerCase());
                    })
                );
            }

            // === FILTER GARANSI ===
            if (garansi && garansi !== "") {
                merged = Object.fromEntries(
                    Object.entries(merged).filter(([key, item]) => {
                        return (item.garansi || "").toLowerCase().includes(garansi.toLowerCase());
                    })
                );
            }

            // --- FILTER SEARCH TEXT ---
            let searchText = (search || "").toLowerCase().replace(/\|/g, " ").trim();

            if (searchText !== "") {
                merged = Object.fromEntries(Object.entries(merged).filter(([key, item]) => {
                    let full = ((item.nama || "") + " " + (item.spesifikasi || "") + " " + (item.processor || ""))
                        .toLowerCase()
                        .replace(/\|/g, " ")
                        .replace(/\s+/g, " ");
                    return full.includes(searchText);
                }));
            }

            // === MODE TKDN / NON-TKDN ===
            if (modeTKDN === "tkdn") {
                merged = Object.fromEntries(
                    Object.entries(merged).filter(([key, item]) => {
                        return item.sertifikat && item.sertifikat.trim() !== "";
                    })
                );
            }

            if (modeTKDN === "non") {
                merged = Object.fromEntries(
                    Object.entries(merged).filter(([key, item]) => {
                        return !item.sertifikat || item.sertifikat.trim() === "";
                    })
                );
            }

            // --- GROUPING AND RENDERING ---
            let grouped = {};
            Object.values(merged).forEach(item => {
                if (!grouped[item.kategori]) grouped[item.kategori] = [];
                grouped[item.kategori].push(item);
            });

            // === SORT HARGA TERMURAH → TERMAHAL ===
            Object.keys(grouped).forEach(kategori => {
                grouped[kategori].sort((a, b) => {
                    let hargaA = Number(a.modal) || 0;
                    let hargaB = Number(b.modal) || 0;
                    return hargaA - hargaB; // ASC (murah → mahal)
                });
            });

            if (Object.keys(grouped).length === 0) {
                $("#cardContainer").html('<div class="text-muted">Tidak ada data.</div>');
                // Tetap rebuild filter lists meskipun data kosong
            }

            let kategoriKeys = Object.keys(grouped).sort();
            let html = "";

            kategoriKeys.forEach(k => {
                html += `<div class="kategori-title">${k}</div>`;

                grouped[k].forEach(item => {
                    let jsonSafe = encodeURIComponent(JSON.stringify(item));

                    html += `
                        <div class="stock-card" data-item="${jsonSafe}">
                            <div class="card-row">
                                <div class="item-name">${escapeHtml(item.nama)}</div>
                                <div class="item-modal">Rp ${formatRupiah(item.modal)}</div>
                            </div>
                            <div class="item-spec">${escapeHtml(item.spesifikasi)}</div>
                        </div>
                    `;
                });
            });

            // --- BUILD KATEGORI LIST FOR PANEL ---
            let kategoriSet = new Set();
            Object.values(merged).forEach(item => {
                if (item.kategori && item.kategori.trim() !== "") {
                    kategoriSet.add(item.kategori);
                }
            });

            let katHtml = "";
            [...kategoriSet].sort().forEach(k => {
                katHtml += `
                    <div class="filter-option">
                        <label style="cursor:pointer;">
                            <input type="checkbox" class="kategori_checkbox" value="${k}">
                            ${k}
                        </label>
                    </div>
                `;
            });

            $("#kategoriPanelList").html(katHtml);

            // === SEARCH KATEGORI ===
            $("#kategoriSearch").off().on("keyup", function () {
                let val = $(this).val().toLowerCase();

                $("#kategoriPanelList .filter-option").each(function () {
                    $(this).toggle(
                        $(this).text().toLowerCase().includes(val)
                    );
                });
            });

            // === RESTORE CHECKED KATEGORI ITEMS ===
            if (Array.isArray(kategoriFilter) && kategoriFilter.length > 0) {
                kategoriFilter.forEach(k => {
                    $(".kategori_checkbox[value='"+k+"']").prop("checked", true);
                });
            }

            $("#cardContainer").html(html);

            // Re-bind click handler for detail view
            $(".stock-card").off("click").on("click", function (e) {
                e.stopPropagation();
                let item = JSON.parse(decodeURIComponent($(this).attr("data-item")));
                showDetail(item);
            });

            // --- BUILD PROCESSOR LIST FOR PANEL ---
            let procSet = new Set();
            Object.values(merged).forEach(item => {
                if (item.processor && item.processor.trim() !== "")
                    procSet.add(item.processor.trim());
            });

            let procHtml = "";
            [...procSet].sort().forEach(p => {
                procHtml += `
                    <div class="filter-option" onclick="selectProcessor('${p.replace(/'/g,"&#39;")}')">
                        ${p}
                    </div>
                `;
            });
            $("#processorList").html(procHtml);
            
            // Restore processor search value
            $("#processorSearch").val(processorFilter);

            let ramSet = new Set();
            Object.values(merged).forEach(item => {
                if (item.ram && item.ram.trim() !== "")
                    ramSet.add(item.ram.trim());
            });

            let ramHtml = "";
            [...ramSet].sort().forEach(v => {
                ramHtml += `
                    <div class="filter-option" onclick="$('#ramSearch').val('${v}')">
                        ${v}
                    </div>
                `;
            });
            $("#ramList").html(ramHtml);

            $("#ramSearch").val(ramFilter);

            let ssdSet = new Set();
            Object.values(merged).forEach(item => {
                if (item.ssd && item.ssd.trim() !== "")
                    ssdSet.add(item.ssd.trim());
            });

            let ssdHtml = "";
            [...ssdSet].sort().forEach(v => {
                ssdHtml += `
                    <div class="filter-option" onclick="$('#ssdSearch').val('${v}')">
                        ${v}
                    </div>
                `;
            });
            $("#ssdPanelList").html(ssdHtml);

            $("#ssdSearch").val(ssdFilter);

            let hddSet = new Set();
            Object.values(merged).forEach(item => {
                if (item.hdd && item.hdd.trim() !== "")
                    hddSet.add(item.hdd.trim());
            });

            let hddHtml = "";
            [...hddSet].sort().forEach(v => {
                hddHtml += `
                    <div class="filter-option" onclick="$('#hddSearch').val('${v}')">
                        ${v}
                    </div>
                `;
            });
            $("#hddPanelList").html(hddHtml);

            $("#hddSearch").val(hddFilter);

            let vgaSet = new Set();
            Object.values(merged).forEach(item => {
                if (item.vga && item.vga.trim() !== "")
                    vgaSet.add(item.vga.trim());
            });

            let vgaHtml = "";
            [...vgaSet].sort().forEach(v => {
                vgaHtml += `
                    <div class="filter-option" onclick="$('#vgaSearch').val('${v}')">
                        ${v}
                    </div>
                `;
            });
            $("#vgaPanelList").html(vgaHtml);

            $("#vgaSearch").val(vgaFilter);

            let layarSet = new Set();
            Object.values(merged).forEach(item => {
                if (item.layar && item.layar.trim() !== "")
                    layarSet.add(item.layar.trim());
            });

            let layarHtml = "";
            [...layarSet].sort().forEach(v => {
                layarHtml += `
                    <div class="filter-option" onclick="$('#layarSearch').val('${v}')">
                        ${v}
                    </div>
                `;
            });
            $("#LayarPanelList").html(layarHtml);

            $("#layarSearch").val(layarFilter);

            let osSet = new Set();
            Object.values(merged).forEach(item => {
                if (item.os && item.os.trim() !== "")
                    osSet.add(item.os.trim());
            });

            let osHtml = "";
            [...osSet].sort().forEach(v => {
                osHtml += `
                    <div class="filter-option" onclick="$('#osSearch').val('${v}')">
                        ${v}
                    </div>
                `;
            });
            $("#osPanelList").html(osHtml);

            $("#osSearch").val(osFilter);

            let garansiSet = new Set();
            Object.values(merged).forEach(item => {
                if (item.garansi && item.garansi.trim() !== "")
                    garansiSet.add(item.garansi.trim());
            });

            let garansiHtml = "";
            [...garansiSet].sort().forEach(v => {
                garansiHtml += `
                    <div class="filter-option" onclick="$('#garansiSearch').val('${v}')">
                        ${v}
                    </div>
                `;
            });
            $("#garansiPanelList").html(garansiHtml);

            $("#garansiSearch").val(garansiFilter);

            // Update filter tags
            updateFilterTags();

        }
    });
}

// --- FUNGSI HELPER (FORMATTING & ESCAPING) ---

function formatRupiah(angka) {
    if (!angka && angka !== 0) return "0";
    let s = String(Math.round(Number(angka) || 0));
    return s.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function escapeHtml(text) {
    if (!text) return "";
    return String(text)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}


// --- FUNGSI DETAIL PANEL ---

function showDetail(item) {
    let isDesktop = window.innerWidth >= 992;

    if (isDesktop) {
        // DESKTOP MODE → PANEL KANAN
        $("#d_title").text(item.nama || "");
        $("#d_sub").text(item.spesifikasi || "");

        $("#d_modal").text(formatRupiah(item.modal));
        $("#d_dealer").text(formatRupiah(item.dealer));
        $("#d_principle").text(formatRupiah(item.principle));
        $("#d_tayang").text(formatRupiah(item.tayang));

        $("#d_kategori").text(item.kategori || "");
        $("#d_nama").text(item.nama || "");

        $("#d_processor").text(item.processor || "");
        $("#d_ram").text(item.ram || "");
        $("#d_ssd").text(item.ssd || "");
        $("#d_hdd").text(item.hdd || "");

        $("#d_sertif").text(item.sertifikat || "");
        $("#d_persen").text(item.persen || "");

        $("#d_merek").text(item.merek || "");
        $("#d_distri").text(item.distri || "");

        $("#d_spesifikasi").html(
            escapeHtml(item.spesifikasi || "").replace(/\n/g, "<br>")
        );

        $("#detailPanel").addClass("open");
        $("#panelBackdrop").addClass("show");
    }
    else {
        // MOBILE MODE → FULLSCREEN
        $("#mobileDetail").show();

        $("#m_title").text(item.nama || "");
        $("#m_sub").text(item.spesifikasi || "");

        $("#m_modal").text(formatRupiah(item.modal));
        $("#m_dealer").text(formatRupiah(item.dealer));
        $("#m_principle").text(formatRupiah(item.principle));
        $("#m_tayang").text(formatRupiah(item.tayang));

        $("#m_spesifikasi").html(
            escapeHtml(item.spesifikasi || "").replace(/\n/g, "<br>")
        );

        // Sembunyikan list utama
        $(".w-100").hide();
    }
}

function closeMobileDetail() {
    $("#mobileDetail").hide();
    $(".w-100").show();
}

function closePanel() {
    $("#detailPanel").removeClass("open");
    // Backdrop hanya ditutup jika tidak ada filter panel yang terbuka
    if (!$("#filterPanel").hasClass("open") && !$("#kategoriPanel").hasClass("open") && !$("#processorPanel").hasClass("open")) {
        $("#panelBackdrop").removeClass("show");
    }
}


// --- FUNGSI FILTER PANEL (LEVEL 1) ---

function closeFilterPanel() {
    $("#filterPanel").removeClass("open");
    updateBackdrop();
}

function openFilter() {
    $("#filterPanel").addClass("open");
    updateBackdrop();
}

updateBackdrop();

function applyFilter() {

    // --- Ambil kategori ---
    kategoriFilter = [];
    $(".kategori_checkbox:checked").each(function () {
        kategoriFilter.push($(this).val());
    });

    // --- Ambil semua filter level 1 ---
    processorFilter = $("#processorSearch").val().trim();
    ramFilter       = $("#ramSearch").val().trim();
    ssdFilter       = $("#ssdSearch").val().trim();
    hddFilter       = $("#hddSearch").val().trim();
    vgaFilter       = $("#vgaSearch").val().trim();
    layarFilter     = $("#layarSearch").val().trim();
    osFilter        = $("#osSearch").val().trim();
    garansiFilter   = $("#garansiSearch").val().trim();

    // Tutup panel filter utama
    closeFilterPanel();

    // Terapkan filter
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );

    updateFilterTags();
}

function updateBackdrop() {
    if (
        $("#detailPanel").hasClass("open") ||
        $("#filterPanel").hasClass("open") ||
        $("#kategoriPanel").hasClass("open") ||
        $("#processorPanel").hasClass("open") ||
        $("#ramPanel").hasClass("open") ||
        $("#ssdPanel").hasClass("open") ||
        $("#hddPanel").hasClass("open") ||
        $("#vgaPanel").hasClass("open") ||
        $("#layarPanel").hasClass("open") ||
        $("#osPanel").hasClass("open") ||
        $("#garansiPanel").hasClass("open")
    ) {
        $("#panelBackdrop").addClass("show");
        $("body").addClass("no-scroll");
    } else {
        $("#panelBackdrop").removeClass("show");
        $("body").removeClass("no-scroll");
    }
}

function clearFilter() {
    kategoriFilter = [];
    processorFilter = "";
    ramFilter = "";
    ssdFilter = "";
    hddFilter = "";
    vgaFilter = "";
    layarFilter = "";
    osFilter = "";
    garansiFilter = "";

    // Reset UI input
    $(".kategori_checkbox").prop("checked", false);
    $("#processorSearch").val("");
    $("#ramSearch").val("");
    $("#ssdSearch").val("");
    $("#hddSearch").val("");
    $("#vgaSearch").val("");
    $("#layarSearch").val("");
    $("#osSearch").val("");
    $("#garansiSearch").val("");

    // 🔥 Tambahan SOLUSI B
    $("#searchBox").val("");      // RESET SEARCH
    modeTKDN = "tkdn";            // RESET MODE KE TKDN

    // Reset toggle UI
    $("#toggleSwitch").removeClass("off");
    $("#toggleLabel").text("TKDN");

    // Bersihkan tag
    $("#activeFilters").html("");

    // Tutup semua panel filter
    $(".filter-panel").removeClass("open");

    updateBackdrop();

    // 🔥 Load ulang data tanpa filter apapun
    loadCards("");
}

// --- FUNGSI KATEGORI PANEL (LEVEL 2) ---

function toggleKategoriList() {
    // Tutup filter utama, buka panel kategori
    $("#filterPanel").removeClass("open");
    $("#kategoriPanel").addClass("open");
}

function backToMainFilter() {
    // Tutup panel kategori, buka filter utama
    $(".filter-panel").removeClass("open");
    $("#filterPanel").addClass("open");
}

function closeKategoriPanel() {
     $("#kategoriPanel").removeClass("open");
}


// --- FUNGSI PROCESSOR PANEL (LEVEL 2) ---

function openProcessorPanel() {
    // Tutup filter utama, buka panel processor
    $("#filterPanel").removeClass("open");
    $("#processorPanel").addClass("open");
}

function selectProcessor(val) {
    processorFilter = val;
    $("#processorSearch").val(val);
}

$("#processorSearch").on("keyup", function() {
    let val = $(this).val().toLowerCase();
    $("#processorList .filter-option").each(function(){
        $(this).toggle($(this).text().toLowerCase().includes(val));
    });
});

$("#layarSearch").on("keyup", function() {
    let val = $(this).val().toLowerCase();
    $("#layarPanelList .filter-option").each(function(){
        $(this).toggle($(this).text().toLowerCase().includes(val));
    });
});

$("#osSearch").on("keyup", function() {
    let val = $(this).val().toLowerCase();
    $("#osPanelList .filter-option").each(function(){
        $(this).toggle($(this).text().toLowerCase().includes(val));
    });
});

$("#garansiSearch").on("keyup", function() {
    let val = $(this).val().toLowerCase();
    $("#garansiPanelList .filter-option").each(function(){
        $(this).toggle($(this).text().toLowerCase().includes(val));
    });
});

function applyProcessor() {
    processorFilter = $("#processorSearch").val().trim();
    
    // Terapkan filter lalu kembali ke filter utama
    backToMainFilter();
    
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

function clearProcessor() {
    processorFilter = "";
    $("#processorSearch").val("");
    updateFilterTags();
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
}

function closeProcessorPanel() {
    $("#processorPanel").removeClass("open");
}

function removeProcessor() {
    processorFilter = "";        // kosongkan filter
    $("#processorSearch").val("");  // kosongkan kotak input
    
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );

    updateFilterTags();  // refresh tag aktif
}


// --- FUNGSI FILTER TAGS ---

function updateFilterTags() {
    let c = $("#activeFilters");
    c.html("");

    // kategori
    if (kategoriFilter && kategoriFilter.length > 0) {
        kategoriFilter.forEach(k => {
            c.append(`
                <div style="
                    background:#eef4ff; 
                    padding:4px 8px; 
                    border-radius:6px; 
                    font-size:12px; 
                    display:flex; 
                    align-items:center;
                ">
                    ${k}
                    <span onclick="removeFilter('${k.replace(/'/g, "\\'")}')" style="
                        margin-left:6px; 
                        cursor:pointer; 
                        font-weight:bold;
                    ">&times;</span>
                </div>
            `);
        });
    }

    // processor
    if (processorFilter !== "") {
        c.append(`
            <div style="
                background:#eef4ff; 
                padding:4px 8px; 
                border-radius:6px; 
                font-size:12px; 
                display:flex; 
                align-items:center;
            ">
                Processor: ${processorFilter}
                <span onclick="removeProcessor()" style="
                    margin-left:6px; cursor:pointer; font-weight:bold;
                ">&times;</span>
            </div>
        `);
    }
    // RAM
    if (ramFilter !== "") {
        c.append(`
            <div style="
                background:#eef4ff; 
                padding:4px 8px; 
                border-radius:6px; 
                font-size:12px; 
                display:flex; 
                align-items:center;
            ">
                RAM: ${ramFilter}
                <span onclick="removeRam()" style="
                    margin-left:6px; cursor:pointer; font-weight:bold;
                ">&times;</span>
            </div>
        `);
    }
    // SSD
    if (ssdFilter !== "") {
        c.append(`
            <div style="
                background:#eef4ff; 
                padding:4px 8px; 
                border-radius:6px; 
                font-size:12px; 
                display:flex; 
                align-items:center;
            ">
                SSD: ${ssdFilter}
                <span onclick="removeSSD()" style="
                    margin-left:6px; cursor:pointer; font-weight:bold;
                ">&times;</span>
            </div>
        `);
    }
    
    // HDD
    if (hddFilter !== "") {
        c.append(`
            <div style="
                background:#eef4ff; 
                padding:4px 8px; 
                border-radius:6px; 
                font-size:12px; 
                display:flex; 
                align-items:center;
            ">
                HDD: ${hddFilter}
                <span onclick="removeHDD()" style="
                    margin-left:6px; cursor:pointer; font-weight:bold;
                ">&times;</span>
            </div>
        `);
    }

    // VGA
    if (vgaFilter !== "") {
        c.append(`
            <div style="
                background:#eef4ff; 
                padding:4px 8px; 
                border-radius:6px; 
                font-size:12px; 
                display:flex; 
                align-items:center;
            ">
                VGA: ${vgaFilter}
                <span onclick="removeVGA()" style="
                    margin-left:6px; cursor:pointer; font-weight:bold;
                ">&times;</span>
            </div>
        `);
    }

    // LAYAR
    if (layarFilter !== "") {
        c.append(`
            <div style="
                background:#eef4ff; 
                padding:4px 8px; 
                border-radius:6px; 
                font-size:12px; 
                display:flex; 
                align-items:center;
            ">
                Layar: ${layarFilter}
                <span onclick="removeLayar()" style="
                    margin-left:6px; cursor:pointer; font-weight:bold;
                ">&times;</span>
            </div>
        `);
    }

    // OS
    if (osFilter !== "") {
        c.append(`
            <div style="
                background:#eef4ff; 
                padding:4px 8px; 
                border-radius:6px; 
                font-size:12px; 
                display:flex; 
                align-items:center;
            ">
                OS: ${osFilter}
                <span onclick="removeOS()" style="
                    margin-left:6px; cursor:pointer; font-weight:bold;
                ">&times;</span>
            </div>
        `);
    }

    // GARANSI
    if (garansiFilter !== "") {
        c.append(`
            <div style="
                background:#eef4ff; 
                padding:4px 8px; 
                border-radius:6px; 
                font-size:12px; 
                display:flex; 
                align-items:center;
            ">
                Garansi: ${garansiFilter}
                <span onclick="removeGaransi()" style="
                    margin-left:6px; cursor:pointer; font-weight:bold;
                ">&times;</span>
            </div>
        `);
    }

}

function removeFilter(k) {
    kategoriFilter = kategoriFilter.filter(x => x !== k);

    $(".kategori_checkbox[value='"+k+"']").prop("checked", false);

    updateFilterTags();
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
}

//RAM

function openRamPanel() {
    $(".filter-panel").removeClass("open"); // TUTUP SEMUA PANEL
    $("#ramPanel").addClass("open");
    $("#panelBackdrop").addClass("show");
}

function clearRam() {
    ramFilter = "";
    $("#ramSearch").val("");
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

function applyRam() {
    ramFilter = $("#ramSearch").val().trim();
    backToMainFilterRam();
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

function closeRamPanel() {
    $("#ramPanel").removeClass("open");
}

function removeRam() {
    ramFilter = "";
    $("#ramSearch").val("");
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

function backToMainFilterRam() {
    $("#ramPanel").removeClass("open");
    $("#filterPanel").addClass("open");
}

function applyVGA() {
    vgaFilter = $("#vgaSearch").val().trim();
    backToMainFilter();
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

function clearVGA() {
    vgaFilter = "";
    $("#vgaSearch").val("");
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

function closeVGAPanel() {
    $("#vgaPanel").removeClass("open");
}

function removeVGA() {
    vgaFilter = "";
    $("#vgaSearch").val("");
    
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );

    updateFilterTags();
}

function openLayarPanel() {
    $("#filterPanel").removeClass("open");
    $("#layarPanel").addClass("open");
}

function applyLayar() {
    layarFilter = $("#layarSearch").val().trim();
    backToMainFilter();
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

function clearLayar() {
    layarFilter = "";
    $("#layarSearch").val("");
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

function closeLayarPanel() {
    $("#layarPanel").removeClass("open");
}

function openOSPanel() {
    $("#filterPanel").removeClass("open");
    $("#osPanel").addClass("open");
}

function applyOS() {
    osFilter = $("#osSearch").val().trim();
    backToMainFilter();
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

function clearOS() {
    osFilter = "";
    $("#osSearch").val("");
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

function closeOSPanel() {
    $("#osPanel").removeClass("open");
}

function openGaransiPanel() {
    $("#filterPanel").removeClass("open");
    $("#garansiPanel").addClass("open");
}

function applyGaransi() {
    garansiFilter = $("#garansiSearch").val().trim();
    backToMainFilter();
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

function clearGaransi() {
    garansiFilter = "";
    $("#garansiSearch").val("");
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

function closeGaransiPanel() {
    $("#garansiPanel").removeClass("open");
}

function backToMainFilter() {
    $(".filter-panel").removeClass("open");
    $("#filterPanel").addClass("open");
}

function openSSDPanel() {
    $(".filter-panel").removeClass("open");
    $("#ssdPanel").addClass("open");
    $("#panelBackdrop").addClass("show");
}

// Terapkan SSD
function applySSD() {
    ssdFilter = $("#ssdSearch").val().trim();   // AMBIL NILAI TEXT
    backToMainFilter();
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

// Bersihkan SSD
function clearSSD() {
    ssdFilter = "";
    $("#ssdSearch").val("");
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );

    updateFilterTags();
}

// Tutup panel
function closeSSDPanel() {
    $("#ssdPanel").removeClass("open");
}

function removeSSD() {
    ssdFilter = "";                 // kosongkan filter
    $("#ssdSearch").val("");        // kosongkan input HDD

    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,     // sudah kosong
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );

    updateFilterTags();             // refresh tag
}

// Terapkan HDD
function applyHDD() {
    hddFilter = $("#hddSearch").val().trim();   // AMBIL NILAI TEXT
    backToMainFilter();
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

// Bersihkan HDD
function clearHDD() {
    hddFilter = "";
    $("#hddSearch").val("");
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );

    updateFilterTags();
}

// Tutup panel
function closeHDDPanel() {
    $("#hddPanel").removeClass("open");
}

function openHDDPanel() {
    $(".filter-panel").removeClass("open"); // Tutup semua panel lain
    $("#hddPanel").addClass("open");        // Buka panel HDD
    $("#panelBackdrop").addClass("show");   // Tampilkan backdrop
}

function removeHDD() {
    hddFilter = "";                 // kosongkan filter
    $("#hddSearch").val("");        // kosongkan input HDD

    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,     // sudah kosong
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );

    updateFilterTags();             // refresh tag
}

//// VGA /////
function applyVGA() {
    vgaFilter = $("#vgaSearch").val().trim(); 
    backToMainFilter();
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

function clearVGA() {
    vgaFilter = "";
    $("#vgaSearch").val("");
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );

    updateFilterTags();
}

function closeVGAPanel() {
    $("#vgaPanel").removeClass("open");
}

function openVGAPanel() {
    $(".filter-panel").removeClass("open");
    $("#vgaPanel").addClass("open");
    $("#panelBackdrop").addClass("show");
}

function removeVGA() {
    vgaFilter = "";
    $("#vgaSearch").val("");

    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );

    updateFilterTags();
}

//// Layar /////
function applyLayar() {
    layarFilter = $("#layarSearch").val().trim(); 
    backToMainFilter();
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

function clearLayar() {
    layarFilter = "";
    $("#layarSearch").val("");
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );

    updateFilterTags();
}

function closeLayarPanel() {
    $("#layarPanel").removeClass("open");
}

function openLayarPanel() {
    $(".filter-panel").removeClass("open");
    $("#layarPanel").addClass("open");
    $("#panelBackdrop").addClass("show");
}

function removeLayar() {
    layarFilter = "";
    $("#layarSearch").val("");

    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );

    updateFilterTags();
}


//// OS /////
function applyOS() {
    osFilter = $("#osSearch").val().trim(); 
    backToMainFilter();
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );
    updateFilterTags();
}

function clearOS() {
    osFilter = "";
    $("#osSearch").val("");
    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );

    updateFilterTags();
}

function closeOSPanel() {
    $("#osPanel").removeClass("open");
}

function openOSPanel() {
    $(".filter-panel").removeClass("open");
    $("#osPanel").addClass("open");
    $("#panelBackdrop").addClass("show");
}

function removeOS() {
    osFilter = "";
    $("#osSearch").val("");

    loadCards(
        $("#searchBox").val(),
        kategoriFilter,
        processorFilter,
        ramFilter,
        ssdFilter,
        hddFilter,
        vgaFilter,
        layarFilter,
        osFilter,
        garansiFilter
    );

    updateFilterTags();
}