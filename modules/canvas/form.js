let instansiData = [];

// load instansi (nama + kab + kec)
fetch("modules/canvas/get_instansi.php")
    .then(r => r.json())
    .then(data => {
        instansiData = data;
        renderInstansi(data);
    });

function renderInstansi(data) {
    let box = document.getElementById("instansi_options");
    box.innerHTML = "";

    data.forEach(i => {
        let div = document.createElement("div");
        div.className = "dd-item";
        div.textContent = i.nama_instansi;
        div.onclick = () => selectInstansi(i);
        box.appendChild(div);
    });
}

// ⬇️ SEKARANG KIRIM OBJECT, BUKAN STRING
function selectInstansi(instansi) {
    document.getElementById("nama_instansi").value = instansi.nama_instansi;
    document.getElementById("instansi_label").innerText = instansi.nama_instansi;
    document.getElementById("instansi_panel").classList.remove("show");

    // ===== TAMPILKAN WILAYAH =====
    document.getElementById("provinsiText").innerText =
        instansi.provinsi || "-";

    document.getElementById("kabupatenText").innerText =
        instansi.kabupaten || "-";

    document.getElementById("wilayahBox").style.display = "grid";
}

function filterInstansi(keyword) {
    keyword = keyword.toLowerCase();
    renderInstansi(
        instansiData.filter(i =>
            i.nama_instansi.toLowerCase().includes(keyword)
        )
    );
}

function toggleInstansiDD() {
    document.getElementById("instansi_panel").classList.toggle("show");

    setTimeout(() => {
        document.querySelector(".dd-search").focus();
    }, 20);
}

// submit
function submitForm() {

    // validasi ringan
    if (!document.getElementById("nama_instansi").value) {
        alert("Pilih nama instansi dulu");
        return;
    }

    if (!document.getElementById("cv").value) {
        alert("Pilih Canvas / Visit");
        return;
    }

    let payload = {
        tanggal: document.getElementById("tanggal").value,
        nama_instansi: document.getElementById("nama_instansi").value,
        provinsi: document.getElementById("provinsiText").innerText,
        kabupaten: document.getElementById("kabupatenText").innerText,
        cv: document.getElementById("cv").value,
        keterangan: document.getElementById("keterangan").value,
        catatan: document.getElementById("catatan").value
    };

    fetch("https://script.google.com/macros/s/AKfycbxKEnVagus-ZyA6foN6rAKjRUiDaWo1CymwyqF8XIv5H6FIX6v2LG4kRmdksM1ZOFzf/exec", {
        method: "POST",
        headers: {
            "Content-Type": "text/plain;charset=utf-8"
        },
        body: JSON.stringify(payload)
    })

    .then(res => res.json())
    .then(res => {
        if (res.status === "ok") {
            alert("✅ Data berhasil disimpan");

            // OPTIONAL: reset form
            document.getElementById("keterangan").value = "";
            document.getElementById("catatan").value = "";
            document.getElementById("cv").value = "";
        } else {
            alert("❌ Gagal: " + res.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert("❌ Error kirim data");
    });
}

// klik luar nutup dropdown
document.addEventListener("click", function(e) {
    let dd = document.querySelector(".instansi-dd");
    if (!dd.contains(e.target)) {
        document.getElementById("instansi_panel").classList.remove("show");
    }
});

function openDatePicker() {
    const input = document.getElementById("tanggal");
    input.focus();
    if (input.showPicker) input.showPicker();
}

// set default tanggal = hari ini
(function setTodayDate() {
    const input = document.getElementById("tanggal");
    if (!input) return;

    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, "0");
    const dd = String(today.getDate()).padStart(2, "0");

    input.value = `${yyyy}-${mm}-${dd}`;
})();