let semuaRakit = [];

// Ambil data
fetch("modules/rakitan/get_items.php")
    .then(r => r.json())
    .then(data => {
        semuaRakit = groupData(data);
        renderForm();
    });

function groupData(data) {
    let map = {};

    data.forEach(i => {
        let key = i.item_name;

        if (!map[key]) {
            map[key] = {
                ...i,
                stok: Number(i.stok),
                codes: [i.item_code]
            };
        } else {
            map[key].stok += Number(i.stok);
            map[key].codes.push(i.item_code);
        }
    });

    return Object.values(map);
}

const komponenList = [

    "PROC", "MB", "VGA", "RAM", "SSD", "HDIN3",
    "PSU", "CS", "CLR", "FAN", "KB", "LCD",
    "LAIN", "LAIN2"
    
];

const lainLainKode = [
    "LCD","NWK","PJT","ADP","CCTV","SP","VGA","HPTB","GMC","MB",
    "PROC","BAT","PRINT","ACS","BRKT","CARTD","CS","KAS","CLR","RAM",
    "FAN","DRW","MM","HDEX2","HDIN2","HDIN3","KBL","SOFT","KBM","KB",
    "SCR","MJ","TPOD","MC","MDM","MS","NB","AL","ATK","TP","2ND",
    "PCBU","PCAIO","PCMN","PP","PSU","SCAN","TINTA","HEL","SSD",
    "SSDEX","UFD","UPS"
];

function renderForm() {
    let box = document.getElementById("formContainer");

    komponenList.forEach(kode => {
        box.innerHTML += `

        <div class="form-row">

            <div class="custom-dd" id="dd_${kode}">
                <div class="dd-selected" onclick="toggleDD('${kode}')">
                    <span id="dd_label_${kode}">${komponenLabel[kode] || kode}</span>
                    <button type="button" class="dd-clear" onclick="clearSelect('${kode}')">×</button>
                </div>

                <div class="dd-panel" id="panel_${kode}">
                    <input type="text" class="dd-search" 
                        placeholder="Cari ${kode}..."
                        onkeyup="filterOptions('${kode}')">

                    <div class="dd-options" id="opt_${kode}"></div>
                </div>

                <input type="hidden" id="sel_${kode}" data-kode="${kode}">
            </div>

            <div class="qty-potongan-wrapper">
                <input type="number" id="qty_${kode}" min="1" placeholder="1">
                <input type="text" id="disc_${kode}" placeholder="Potongan">
            </div>

            <div id="harga_${kode}" class="harga-box">Rp 0</div>
        </div>
        `;

        isiDropdown(kode);
    });
}

function isiDropdown(kode) {

    let dataKomponen;

    if (kode === "LAIN" || kode === "LAIN2") {
        dataKomponen = semuaRakit.filter(i =>
            lainLainKode.includes(i.kode)
        );
    } else {
        dataKomponen = semuaRakit.filter(i =>
            i.kode === kode ||
            (kode === "CLR2" && i.kode === "CLR")
        );
    }

    let box = document.getElementById("opt_" + kode);
    if (!box) return;

    box.innerHTML = "";

    dataKomponen.forEach(item => {
        let hargaPL = item.harga_pricelist ?? 0;
        let hargaHPP = Number(item.display_modal ?? item.hpp ?? 0);

        box.innerHTML += `
            <div class="dd-item"
                data-value="${item.codes[0]}"
                data-harga="${hargaPL}"
                data-hpp="${hargaHPP}"
                data-stok="${item.stok}"
                data-label="${item.item_name} | Stok ${item.stok} | ${formatRibuan(hargaHPP)}"
                onclick="selectItem('${kode}', this)">
                ${item.item_name} | x${item.stok} | @${formatRibuan(hargaHPP)}
            </div>
        `;
    });
}

function selectItem(kode, el) {
    let hidden = document.getElementById("sel_" + kode);
    let label = document.getElementById("dd_label_" + kode);

    hidden.value = el.dataset.value;
    hidden.dataset.harga = el.dataset.harga;
    hidden.dataset.label = el.dataset.label;

    // tampilkan format lengkap
    label.innerText = el.dataset.label;

    document.getElementById("panel_" + kode).classList.remove("show");

    updateHarga();
}

function updateHarga() {
    komponenList.forEach(kode => {

        let hidden = document.getElementById(`sel_${kode}`);
        let qty = Number(document.getElementById(`qty_${kode}`).value || 1);
        let discText = document.getElementById(`disc_${kode}`).value.trim();
        let hargaBox = document.getElementById(`harga_${kode}`);

        // belum pilih item
        if (!hidden.value) {
            hargaBox.innerHTML = "Rp 0";
            return;
        }

        // harga pricelist — kalau kosong, anggap 0
        let harga = Number(hidden.dataset.harga);
        if (!harga || isNaN(harga)) harga = 0;

        // diskon = nominal potongan
        let discNominal = Number(discText.replace(/\D/g, "")) || 0;

        // diskon per item
        let hargaSetelahDisc = harga - discNominal;
        if (hargaSetelahDisc < 0) hargaSetelahDisc = 0;

        // total
        let total = hargaSetelahDisc * qty;

        hargaBox.innerHTML = "Rp " + formatRibuan(total);
    });

    updateDetail();
}

function updateDetail() {
    let box = document.getElementById("detailList");
    let totalBox = document.getElementById("totalHargaBox");

    box.innerHTML = "";
    let grandTotal = 0;

    komponenList.forEach(kode => {

        let hidden = document.getElementById(`sel_${kode}`);
        if (!hidden.value) return;

        let qty = Number(document.getElementById(`qty_${kode}`).value || 1);
        let harga = Number(hidden.dataset.harga) || 0;
        let discNominal = Number(document.getElementById(`disc_${kode}`).value.replace(/\D/g, "")) || 0;

        // DISKON PER ITEM
        let hargaSetelahDisc = harga - discNominal;
        if (hargaSetelahDisc < 0) hargaSetelahDisc = 0;

        // TOTAL
        let total = hargaSetelahDisc * qty;
        grandTotal += total;

        // HARGA PER ITEM SETELAH DISKON
        let hargaSatuan = hargaSetelahDisc;

        let namaItem = hidden.dataset.label.split("|")[0].trim();
        let hargaText = "Rp " + formatRibuan(hargaSatuan);

        // WA format (tanpa x qty)
        let waFormat = `- ${namaItem} (*${hargaText}*)`;

        // Buat elemen <li>
        let li = document.createElement("li");

        // Tampilan HTML (bold)
        li.innerHTML = `- ${namaItem} (<strong>${hargaText}</strong>)`;

        // Text real yang dicopy → WA Bold
        li.textContent = waFormat;

        box.appendChild(li);
    });

    totalBox.innerHTML = "Total Harga Jual: Rp " + formatRibuan(grandTotal);
}

function filterOptions(kode) {
    let input = document.querySelector(`#panel_${kode} .dd-search`).value.toLowerCase();
    let items = document.querySelectorAll(`#opt_${kode} .dd-item`);

    items.forEach(item => {
        item.style.display = item.innerText.toLowerCase().includes(input)
            ? ""
            : "none";
    });
}

function toggleDD(kode) {
    let panel = document.getElementById("panel_" + kode);
    panel.classList.toggle("show");

    if (panel.classList.contains("show")) {
        // Fokus otomatis → kasih delay sedikit biar panel kebuka dulu
        setTimeout(() => {
            let search = panel.querySelector(".dd-search");
            if (search) search.focus();
        }, 20);
    }
}

function formatRibuan(x) {
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function parseDiskon(input) {
    if (!input) return 0;

    input = input.toString().trim();

    // format "10%" → ambil angka sebelum %
    if (input.includes("%")) {
        let v = Number(input.replace("%", "").trim());
        return isNaN(v) ? 0 : v / 100;
    }

    // format "10" → berarti 10%
    let v = Number(input);
    return isNaN(v) ? 0 : v / 100;
}

// Tutup dropdown saat klik di luar
document.addEventListener("click", function(e) {
    document.querySelectorAll(".dd-panel").forEach(panel => {
        let opener = panel.previousElementSibling;

        if (!panel.contains(e.target) && !opener.contains(e.target)) {
            panel.classList.remove("show");
        }
    });
});

document.addEventListener("input", function(e) {

    if (e.target.id.startsWith("qty_") ||
        e.target.id.startsWith("disc_")) {
        updateHarga();
    }

});

const komponenLabel = {
    PROC: "Processor",
    SSD: "SSD",
    LCD: "LCD",
    MB: "Motherboard",
    VGA: "VGA",
    RAM: "RAM",
    HDIN3: "Harddisk",
    PSU: "Power Supply",
    CS: "Casing",
    CLR: "FAN",
    FAN: "FAN 2",
    KB: "Keyboard",
    LAIN: "Lain-lain",
    LAIN2: "Lain-lain 2"
};

function clearSelect(kode) {
    let hidden = document.getElementById("sel_" + kode);
    let label = document.getElementById("dd_label_" + kode);

    hidden.value = "";
    hidden.dataset.harga = 0;
    hidden.dataset.label = "";

    // reset label ke nama komponen
    label.innerText = komponenLabel[kode];

    // reset qty + potongan + harga Rp 0
    document.getElementById(`qty_${kode}`).value = "";
    document.getElementById(`disc_${kode}`).value = "";
    document.getElementById(`harga_${kode}`).innerHTML = "Rp 0";

    updateDetail();
}