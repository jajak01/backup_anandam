<!DOCTYPE html>
<html>
<head>
    <title>Form Canvas / Visit</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="modules/canvas/style.css">
</head>

<body style="background:#f5f6f8">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h4 class="mb-4 text-center">Form Canvas / Visit</h4>

            <!-- Tanggal -->
            <div class="mb-3">
                <label class="form-label">Tanggal</label>

                <div class="date-wrapper" onclick="openDatePicker()">
                    <input type="date" class="form-control" id="tanggal">
                </div>
            </div>

            <!-- Nama Instansi -->
            <div class="mb-3">
                <label class="form-label">Nama Instansi</label>
                <div class="instansi-dd">
                    <div class="dd-selected" onclick="toggleInstansiDD()">
                        <span id="instansi_label"></span>
                    </div>

                    <div class="dd-panel" id="instansi_panel">
                        <input type="text"
                            class="dd-search"
                            placeholder="Cari instansi..."
                            onkeyup="filterInstansi(this.value)">
                        <div class="dd-options" id="instansi_options"></div>
                    </div>

                    <input type="hidden" id="nama_instansi">
                </div>
            </div>

            <div id="wilayahBox" class="wilayah-box" style="display:none;">
                <div class="wilayah-item">
                    <div class="wilayah-label">Provinsi</div>
                    <div class="wilayah-value" id="provinsiText">-</div>
                </div>

                <div class="wilayah-item">
                    <div class="wilayah-label">Kabupaten</div>
                    <div class="wilayah-value" id="kabupatenText">-</div>
                </div>
            </div>

            <!-- Canvas / Visit -->
            <div class="mb-3">
                <label class="form-label">C / V</label>
                <select class="form-select" id="cv">
                    <option value="" selected disabled hidden></option>
                    <option value="Canvas">Canvas</option>
                    <option value="Visit">Visit</option>
                </select>
            </div>


            <!-- Keterangan -->
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <input type="text" class="form-control" id="keterangan">
            </div>

            <!-- Catatan -->
            <div class="mb-3">
                <label class="form-label">Catatan</label>
                <textarea class="form-control" id="catatan" rows="3"></textarea>
            </div>

            <div class="d-grid">
                <button class="btn btn-primary" onclick="submitForm()">Simpan</button>
            </div>

        </div>
    </div>
</div>

<script src="modules/canvas/form.js"></script>
</body>
</html>