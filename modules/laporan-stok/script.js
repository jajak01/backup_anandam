$(document).ready(function () {
    loadCards();

$("#searchBox").on("keypress", function (e) {
        if (e.which === 13) { // Enter
            e.preventDefault();
            loadCards($(this).val().trim());
        }
    });

    // Button click
    $("#searchBtn").on("click", function () {
        loadCards($("#searchBox").val().trim());
    });
    });

    function loadCards(search = "") {
        $.ajax({
            url: 'modules/laporan-stok/get_stok_data.php',
            type: 'POST',
            data: { search: search },
            dataType: 'json',
            success: function (response) {

                // build merged items (gabungkan duplicate name+hpp)
                let merged = {};

                response.data.forEach(row => {

                    // fallback aman
                    let safeName = (row.item_name && row.item_name.trim() !== "")
                                         ? row.item_name.trim()
                                         : (row.item_code || "UNKNOWN");

                    let safeCode = (row.item_code && row.item_code.trim() !== "")
                                         ? row.item_code.trim()
                                         : "NO-CODE";

                    let key = safeName + "|" + safeCode;

                    let kategori = safeCode.split("-")[0].trim().toUpperCase();

                    if (!merged[key]) {
                        merged[key] = {
                            item_name: safeName,
                            hpp: row.hpp,
                            kategori: kategori,
                            warehouses: {},
                            all_rows: [],
                            last_purchase_date: row.last_purchase_date
                        };
                    }


                    if (!merged[key].warehouses[row.warehouse])
                        merged[key].warehouses[row.warehouse] = 0;

                    merged[key].warehouses[row.warehouse] += Number(row.final_stock || 0);

                    merged[key].all_rows.push(row);
                });

                // group by kategori
                let grouped = {};
                Object.values(merged).forEach(item => {
                    if (!grouped[item.kategori]) grouped[item.kategori] = [];
                    grouped[item.kategori].push(item);
                });

                // optional: sort kategori alphabetically
                let kategoriKeys = Object.keys(grouped).sort();

                // render HTML
                let html = "";
                kategoriKeys.forEach(kat => {

                    html += `<div class="kategori-title">${kat}</div>`;

                    grouped[kat].forEach(item => {

                        // ===== Hitung harga PL =====
                        let first = getRowForPrice(item.all_rows);
                        let resolvedPL = 0;

                        if (num(first.pl_sesudah) > 0) {
                            resolvedPL = num(first.pl_sesudah);
                        } else if (num(first.pk_harga) > 0) {
                            resolvedPL = num(first.pk_harga);
                        } else {
                            resolvedPL = num(first.hpp);
                        }

                        item._resolved_pl = resolvedPL;

                        let plHarga = "Rp " + formatRupiah(item._resolved_pl);

                        // payload aman
                        let safe = encodeSafe(item);

                        // total stok
                        let total = 0;
                        Object.values(item.warehouses).forEach(s => total += Number(s || 0));

                        // logika tampilan modal
                        let firstRow = getRowForPrice(item.all_rows);
                        let modalTampil = Number(firstRow.display_modal || firstRow.hpp || 0);

                        // Pakai modal final HANYA jika:
                        // - modal final ada
                        // - modal final ≠ modal awal
                        // - modal final > 0

                        // card HTML
                        html += `
                        <div class="stock-card" onclick='showDetail(decodeSafe("${safe}"))'>

                            <div class="card-row">

                                <div class="card-left">
                                    <div class="stock-title">
                                        ${escapeHtml(item.item_name || item.all_rows[0].item_code || "UNKNOWN")}
                                    </div>

                                    <div class="stock-sub">
                                        Modal : Rp ${formatRupiah(modalTampil)}<br>
                                        PL : ${plHarga}
                                    </div>

                                </div>

                                <div class="card-right">
                                    <div class="wh-row">Total Stok : ${total}</div>
                                    <div class="wh-row">${formatTanggal(item.last_purchase_date)}</div>
                                </div>

                            </div>

                        </div>
                        `;
                    });

                });

                $("#cardContainer").html(html);
            },
            error: function(xhr, status, err) {
                console.error("AJAX error:", status, err);
            }
        });
    }

    // helper — format angka ke rupiah (dengan titik ribuan)
    function formatRupiah(angka) {
        let n = toNumber(angka);
        if (isNaN(n) || !isFinite(n)) n = 0;

        let s = String(Math.round(n));
        return s.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function num(v) {
        return toNumber(v);;
    }

    function getRowForPrice(rows) {
        if (!Array.isArray(rows)) return {};

        // 1️⃣ PRIORITAS: PL SESUDAH
        let r = rows.find(x => num(x.pl_sesudah) > 0);
        if (r) return r;

        // 2️⃣ PRIORITAS: PK HARGA
        r = rows.find(x => num(x.pk_harga) > 0);
        if (r) return r;

        // 3️⃣ TERAKHIR: HPP
        r = rows.find(x => num(x.hpp) > 0);
        if (r) return r;

        return {};
    }

    // helper untuk escape HTML content (mencegah pemutusan HTML bila ada karakter aneh)
    function escapeHtml(text) {
        if (text === null || text === undefined) return "";
        return String(text)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function encodeSafe(obj) {
        return btoa(unescape(encodeURIComponent(JSON.stringify(obj))));
    }

    function decodeSafe(str) {
        return JSON.parse(decodeURIComponent(escape(atob(str))));
    }

    function showDetail(item) {

        console.log("RAW ROWS:", item.all_rows);

        const first = getRowForPrice(item.all_rows);

        console.log("SELECTED ROW:", first);
        console.log("PRICE FIELDS:", {
            pl_sesudah: first.pl_sesudah,
            pk_harga: first.pk_harga,
            hpp: first.hpp,
            type_pl: typeof first.pl_sesudah,
            type_pk: typeof first.pk_harga
        });
        let modalAwal  = Number(first.hpp || 0);         
        let modalFinal = Number(first.display_modal || modalAwal); 


        let isDesktop = window.innerWidth >= 992;
        window.selectedItem = item;

        // INI YANG DIPAKAI DI CARD
        let modalTampil = modalFinal > 0 ? modalFinal : modalAwal;

        if (isDesktop) {
            // ====== MODE DESKTOP → PANEL KANAN ======

            let detailName = first.pl_nama && first.pl_nama.trim() !== ""
                ? first.pl_nama
                : item.item_name;

            $("#p_title").text(detailName);
            
            let subtitle = [];
            if (first.pk_spek) subtitle.push(first.pk_spek);
            if (first.pl_spek && first.pl_spek !== first.pk_spek)
                subtitle.push(first.pl_spek);

            $("#p_subtitle").text(subtitle.join(" | "));

            $("#p_modal_awal").text("Rp " + formatRupiah(modalAwal));
            $("#p_modal_final").text("Rp " + formatRupiah(modalFinal));

            $("#p_plharga").text("Rp " + formatRupiah(item._resolved_pl));

            let total = 0;
            Object.values(item.warehouses).forEach(s => total += Number(s || 0));
            $("#p_stock").text(total);
            let tgl = formatTanggal(item.last_purchase_date);
            $("#p_lastbuy").text(tgl);

            let wh = "";
            Object.keys(item.warehouses).forEach(w => {
                wh += `<div>${escapeHtml(w)} : ${item.warehouses[w]}</div>`;
            });
            $("#p_warehouse").html(wh);

            // buka panel
            $("#panelOverlay").addClass("open");
            $("#detailPanel").addClass("open");

        } else {
            // ====== MODE HP / TABLET → FULL PAGE ======
            lastScrollY = window.scrollY || window.pageYOffset;

            $("#mainPage").hide();
            $("#detailPage").show();

            // scroll ke atas biar detail mulai dari atas
            window.scrollTo(0, 0);


            $("#mainPage").hide();
            $("#detailPage").show();

            let detailName = first.pl_nama && first.pl_nama.trim() !== ""
                ? first.pl_nama
                : item.item_name;

            $("#d_title").text(detailName);

            let subtitle = [];
            if (first.pk_spek) subtitle.push(first.pk_spek);
            if (first.pl_spek && first.pl_spek !== first.pk_spek)
                subtitle.push(first.pl_spek);

            $("#d_subtitle").text(subtitle.join(" | "));

            $("#d_modal_awal").text("Rp " + formatRupiah(modalAwal));
            $("#d_modal_final").text("Rp " + formatRupiah(modalFinal));

            $("#d_plharga").text("Rp " + formatRupiah(item._resolved_pl));

            let total = 0;
            Object.values(item.warehouses).forEach(s => total += Number(s || 0));
            $("#d_stock").text(total);
            $("#d_lastbuy").text(formatTanggal(item.last_purchase_date));

            let wh = "";
            Object.keys(item.warehouses).forEach(w => {
                wh += `<div>${escapeHtml(w)} : ${item.warehouses[w]}</div>`;
            });
            $("#d_warehouse").html(wh);
        }
    }

    function closePanel() {
        $("#panelOverlay").removeClass("open");
        $("#detailPanel").removeClass("open");
    }

    function backToMain() {
        $("#detailPage").hide();
        $("#mainPage").show();

        // restore scroll setelah DOM tampil
        setTimeout(() => {
            window.scrollTo(0, lastScrollY);
        }, 0);
    }

    function toNumber(val) {
        if (val === null || val === undefined) return 0;
        if (typeof val === "number") return val;

        // hapus titik ribuan & spasi
        let clean = String(val).replace(/\./g, "").replace(/,/g, "").trim();
        let n = Number(clean);

        return isNaN(n) ? 0 : n;
    }

    function formatTanggal(tgl) {
        if (!tgl) return "-";

        const bulan = [
            "Januari","Februari","Maret","April","Mei","Juni",
            "Juli","Agustus","September","Oktober","November","Desember"
        ];

        let d = new Date(tgl);
        let hari = d.getDate();
        let bulanNama = bulan[d.getMonth()];
        let tahun = d.getFullYear();

        return `${hari} ${bulanNama} ${tahun}`;
    }

    let lastScrollY = 0;
    
    
    $(document).on("click", "#pushDesktop, #pushMobile", function () {
    
        if (!window.selectedItem) return;
    
        const item = window.selectedItem;
        const row = getRowForPrice(item.all_rows);
    
        let modalAwal   = Number(row.hpp || 0);
        let modalTampil = Number(row.display_modal || modalAwal);

        let payload = {
            // stok utama
            id: row.id,
            item_code: row.item_code,
            item_name: row.item_name,
            hpp: row.hpp,
            final_stock: row.final_stock,
            warehouse: row.warehouse_name,
    
            // pricelist utama
            pl_spek: row.pl_spek ?? "",
            pl_sebelum: row.pl_sebelum ?? 0,
            pl_sesudah: row.pl_sesudah ?? 0,
            pl_modal_awal: row.pl_modal_awal ?? 0,
            pl_modal_baru: row.pl_modal_baru ?? 0,
            pl_harga: item._resolved_pl,
    
            // pricelist komponen
            pk_spek: row.pk_spek ?? "",
            pk_nama: row.pk_nama ?? "",
            pk_harga: row.pk_harga ?? 0,
            pk_code: row.pk_code ?? "",
    
            // modal final
            modal_awal: modalTampil,
            modal_final: modalTampil,
    
            last_purchase_date: row.last_purchase_date ?? ""
        };
    
        $.ajax({
            url: "modules/dashboard/push_to_dashboard.php",
            type: "POST",
            data: { payload: JSON.stringify(payload) },
            success: function(res){
                res = res.trim();
                console.log("RESP DARI SERVER:", res);
    
                if(res === "EXIST") {
                    alert("Item sudah ada di dashboard!");
                } else if(res === "OK") {
                    alert("Berhasil ditambahkan ke dashboard!");
                } else {
                    alert("Respon tidak dikenali: " + res);
                }
            },
            error: function(xhr, status, err){
                alert("AJAX ERROR: " + err);
            }
        });
    
    });

$(function () {

    const candidates = [
        ".main-panel",
        ".content",
        ".page-inner",
        "body",
        window
    ];

    candidates.forEach(sel => {
        $(sel).on("scroll", function () {
            console.log("SCROLL:", sel);
        });
    });

});
