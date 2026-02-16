  <?php
  // Prevent direct access
  if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    header('location: 404.html');
    exit;
  } else { ?>

    <div class="panel-header bg-secondary-gradient">
      <div class="page-inner py-4">
        <div class="page-header text-white">
          <h4 class="page-title text-white"><i class="fas fa-file-export mr-2"></i> Laporan Barang Keluar</h4>
        </div>
      </div>
    </div>

    <?php
    // jika tombol tampil belum diklik
    if (!isset($_POST['tampil'])) { ?>
      <div class="page-inner mt--5">
        <div class="card">
          <div class="card-header">
            <div class="card-title">Filter Data Barang Keluar</div>
          </div>
          <div class="card-body">
            <form action="?module=laporan_barang_keluar" method="post" class="needs-validation" novalidate>
              <div class="row">

                <!-- Rentang Tanggal (Full kiri–kanan 6 kolom) -->
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Rentang Tanggal <span class="text-danger">*</span></label>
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
                </div>

                <!-- Pegawai (Full kiri–kanan 6 kolom) -->
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Pegawai</label>
                    <select name="employe" class="form-control">
                      <option value="">-- Semua Pegawai --</option>
                      <?php
                      // Biar gak undefined
                      $employe = isset($employe) ? $employe : (isset($_POST['employe']) ? $_POST['employe'] : '');

                      // Ambil data employee
                      $employee_id = $_SESSION['employee_id'];
                      $team_id     = $_SESSION['team_id'];
                      $hak_akses   = $_SESSION['hak_akses'];

                      if ($hak_akses == 'admin') {
                          $query_emp = mysqli_query($mysqli, "
                              SELECT id, employe 
                              FROM gudang.anandam_employe
                              ORDER BY employe ASC
                          ");
                      } else {
                          $query_emp = mysqli_query($mysqli, "
                              SELECT id, employe 
                              FROM gudang.anandam_employe
                              WHERE team_id = '$team_id'
                                OR id = '$employee_id'
                              ORDER BY employe ASC
                          ");
                      }

                      while ($emp = mysqli_fetch_assoc($query_emp)) {
                          // PENTING: option value = employe (nama), bukan id
                          $val = $emp['employe'];
                          $selected = ($employe == $val) ? "selected" : "";
                          echo "<option value='$val' $selected>$val</option>";
                      }
                      ?>
                  </select>
                  </div>
                </div>

                <!-- Row untuk icon tampilkan + export -->
                <div class="col-lg-12 d-flex justify-content-end align-items-center mt-2">

                    <!-- Tombol tampil -->
                    <button type="submit" name="tampil"
                            title="Tampilkan"
                            style="border:none;background:none;cursor:pointer;font-size:22px;color:#000;margin-right:12px;">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

    <?php
    }
    // jika tombol tampil diklik
    else {
      $tanggal_range = $_POST['tanggal_range'];

      list($awal, $akhir) = explode(' - ', $tanggal_range);

      $tanggal_awal  = date('Y-m-d', strtotime(str_replace('/', '-', $awal)));
      $tanggal_akhir = date('Y-m-d', strtotime(str_replace('/', '-', $akhir)));
      $employe       = $_POST['employe']; // nilai pegawai dari dropdown
    ?>

      <div class="page-inner mt--5">
        <div class="card">
          <div class="card-header">
            <div class="card-title">Filter Data Barang Keluar</div>
          </div>

          <div class="card-body">
            <form action="?module=laporan_barang_keluar" method="post" class="needs-validation" novalidate>
              <div class="row">

                <!-- Rentang Tanggal -->
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Rentang Tanggal <span class="text-danger">*</span></label>
                    <input 
                      type="text" 
                      name="tanggal_range" 
                      id="tanggal_range" 
                      class="form-control"
                      value="<?= $_POST['tanggal_range'] ?>"
                      autocomplete="off"
                      required
                    >
                  </div>
                </div>

                <!-- Pegawai -->
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Pegawai</label>
                    <select name="employe" class="form-control">
                      <option value="">-- Semua Pegawai --</option>
                      <?php
                      // Biar gak undefined
                      $employe = isset($employe) ? $employe : (isset($_POST['employe']) ? $_POST['employe'] : '');

                      // Ambil data employee
                      $employee_id = $_SESSION['employee_id'];
                      $team_id     = $_SESSION['team_id'];
                      $hak_akses   = $_SESSION['hak_akses'];

                      if ($hak_akses == 'admin') {
                          $query_emp = mysqli_query($mysqli, "
                              SELECT id, employe 
                              FROM gudang.anandam_employe
                              ORDER BY employe ASC
                          ");
                      } else {
                          $query_emp = mysqli_query($mysqli, "
                              SELECT id, employe 
                              FROM gudang.anandam_employe
                              WHERE team_id = '$team_id'
                                OR id = '$employee_id'
                              ORDER BY employe ASC
                          ");
                      }

                      while ($emp = mysqli_fetch_assoc($query_emp)) {
                          // PENTING: option value = employe (nama), bukan id
                          $val = $emp['employe'];
                          $selected = ($employe == $val) ? "selected" : "";
                          echo "<option value='$val' $selected>$val</option>";
                      }
                      ?>
                  </select>
                  </div>
                </div>

                <!-- Row untuk icon tampilkan + export -->
                <div class="col-lg-12 d-flex justify-content-end align-items-center mt-2">

                  <!-- Tombol Reset -->
                  <a href="?module=laporan_barang_keluar"
                    title="Reset Filter"
                    style="border:none;background:none;cursor:pointer;font-size:22px;color:#000;margin-right:12px;">
                    <i class="fa fa-sync"></i>
                  </a>

                  <!-- Tombol tampil -->
                  <button type="submit" name="tampil"
                    title="Tampilkan"
                    style="border:none;background:none;cursor:pointer;font-size:22px;color:#000;margin-right:12px;">
                    <i class="fa fa-eye"></i>
                  </button>

                  <?php
                  // ================================
                  // LOGIKA BARU EXPORT
                  // ================================
                  if (empty($employe)) {

                      if ($hak_akses == 'admin') {
                          // Admin: export semua pegawai
                          $employe = ""; 
                      } else {
                          // Non admin: export semua pegawai dalam tim
                          $team_id = $_SESSION['team_id'];

                          // ambil semua pegawai dalam tim → bentuk CSV ID / Nama
                          $list = [];
                          $q = mysqli_query($mysqli, "
                              SELECT employe FROM gudang.anandam_employe
                              WHERE team_id = '$team_id'
                              ORDER BY employe ASC
                          ");

                          while ($r = mysqli_fetch_assoc($q)) {
                              $list[] = $r['employe'];
                          }

                          // kirim sebagai string ke export.php
                          $employe = implode(",", $list);
                      }
                  }

                  ?>

                  <!-- Icon Export -->
                  <a href="modules/laporan-barang-keluar/export.php?tanggal_awal=<?= $tanggal_awal ?>&tanggal_akhir=<?= $tanggal_akhir ?>&employe=<?= $employe ?>" 
                    target="_blank"
                    title="Export Excel"
                    style="border:none;background:none;cursor:pointer;font-size:22px;color:#000;">
                    <i class="fa fa-file-excel"></i>
                  </a>

                </div> <!-- END col-lg-12 -->

              </div> <!-- END row -->
            </form>
          </div> <!-- END card-body -->
          
            </div> <!-- END card -->
          </div> <!-- END page-inner -->

          <div class="page-inner mt--4">
            <div class="card">

              <div class="card-header">
                <div class="card-title">
                  <i class="fas fa-file-alt mr-2"></i> 
                  Laporan Data Barang Keluar Tanggal 
                  <strong><?php echo $tanggal_awal; ?></strong> s.d. 
                  <strong><?php echo $tanggal_akhir; ?></strong>
                  <?php if ($employe != '') echo " | Pegawai: <strong>$employe</strong>"; ?>
                </div>
              </div>

        <?php
        // Initialize total
        $total_grand = 0;

        // Convert tanggal ke format database
        $tanggal_awal_db  = date('Y-m-d', strtotime($tanggal_awal));
        $tanggal_akhir_db = date('Y-m-d', strtotime($tanggal_akhir));

        // Query
        $sql = "SELECT * FROM gudang.anandam_sales WHERE doc_date BETWEEN '$tanggal_awal_db' AND '$tanggal_akhir_db'";
        if (!empty($employe)) {

            // kalau employe berisi list (dari export)
            if (strpos($employe, ",") !== false) {
                $emp_list = explode(",", $employe);
                $emp_list = array_map(function($x) use ($mysqli) {
                    return "'" . mysqli_real_escape_string($mysqli, $x) . "'";
                }, $emp_list);

                $sql .= " AND emp_code IN (" . implode(",", $emp_list) . ")";
            } else {
                // single pegawai
                $sql .= " AND emp_code = '$employe'";
            }
        }

        $sql .= " ORDER BY doc_date ASC";

        $query = mysqli_query($mysqli, $sql) or die('Query error: ' . mysqli_error($mysqli));

        $rows = [];
        while ($data = mysqli_fetch_assoc($query)) {
          $rows[] = $data;
          $total_grand += $data['grand_total'];
        }

        // =====================
        // GROUPING BY DATE
        // =====================
        $grouped = [];

        foreach ($rows as $r) {
            $tgl = date('d/m/Y', strtotime($r['doc_date']));
            $grouped[$tgl][] = $r;
        }
        krsort($grouped);

        ?>

        <script>
        const DATA = <?php echo json_encode($rows); ?>;
        </script>

        <!-- SEARCH BOX -->
        <div style="padding: 12px 15px;">
          <input 
              type="text" 
              id="searchBox" 
              class="form-control" 
              placeholder="Cari item atau nama..."
              autocomplete="off"
          >
        </div>

        <!-- Total Card -->
        <div class="card-header bg-light">
          <div class="card-title">
            <i class="fas fa-coins mr-2 text-success"></i> 
            Total Grand Total: 
            <strong class="text-success">Rp <?php echo number_format($total_grand, 0, '.', ','); ?></strong>
          </div>
        </div>

        <?php foreach ($grouped as $tanggal => $items) { ?>

    <!-- HEADER TANGGAL -->
    <div style="
        background:#eaf2ff;
        padding:10px 12px;
        font-weight:700;
        border-left:4px solid #4f7cff;
        margin:15px 0 8px 0;
        font-size:14px;
    ">
        <?= $tanggal ?>
    </div>

    <?php foreach ($items as $d) { ?>
            <div 
                class="search-item" 
                data-item="<?= strtolower($d['item_name']) ?>"
                data-supplier="<?= strtolower($d['par_name']) ?>"
                data-doc="<?= strtolower($d['doc_no']) ?>"
                style="padding:12px 12px;border-bottom:1px solid #eee;"
            >

                <!-- Baris 1 -->
                <div style="font-size:13px;font-weight:700;display:flex;justify-content:space-between;">
                    <span><?= $tanggal . ' | ' . $d['doc_no'] ?></span>
                    <span><?= number_format($d['qty_def'], 0, ',', '.') ?> Unit</span>
                </div>

                <!-- Baris 2 -->
                <div style="font-size:13px;display:flex;justify-content:space-between;">
                    <span><?= $d['par_name'] ?></span>
                    <span>@<?= number_format($d['price'], 0, ',', '.') ?></span>
                </div>

                <!-- Baris 3 -->
                <div style="font-size:13px;font-weight:700;display:flex;justify-content:space-between;">
                    <span><?= $d['item_name'] ?></span>
                    <span><?= $d['emp_code'] ?></span>
                </div>

            </div>
        <?php } ?>

    <?php } ?>


    <?php
    }
  }
  ?>

  <style>
    .disable-anim .search-item,
    .disable-anim .search-item * {
        transition: none !important;
        animation: none !important;
    }

    .today-highlight {
      background: #ffdf70 !important;
      color: #000 !important;
      border-radius: 50% !important;
    }

    td.today-highlight {
        background: #ffdf70 !important;
        color: #000 !important;
        border-radius: 50%;
    }
    $('#tanggal_range').daterangepicker({
        autoApply: true,
        locale: {
            format: "DD/MM/YYYY"
        },
        isCustomDate: function(date) {
            const today = moment().format("YYYY-MM-DD");
            // Jika tanggal yang dirender == hari ini → beri class
            if (date.format("YYYY-MM-DD") === today) {
                return 'today-highlight';
            }
            return '';
        }
    });

  </style>

  <script>
  $('#tanggal_range').daterangepicker({
      autoApply: true,
      locale: { format: "DD/MM/YYYY" },
      isCustomDate: function(date) {
          const today = moment().format("YYYY-MM-DD");
          return (date.format("YYYY-MM-DD") === today) ? "today-highlight" : "";
      }
  });
  </script>

  <script>
  document.getElementById("searchBox").addEventListener("keyup", function () {
      let q = this.value.toLowerCase();

      document.querySelectorAll(".search-item").forEach(item => {
          let itemName  = item.dataset.item;
          let supplier  = item.dataset.supplier;
          let docno     = item.dataset.doc;

          let match =
              itemName.includes(q) ||
              supplier.includes(q) ||
              docno.includes(q);

          item.style.display = match ? "block" : "none";
      });
  });
  </script>


