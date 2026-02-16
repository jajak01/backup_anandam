<?php
session_start();      // mengaktifkan session

require_once "config/database.php";


if (isset($_SESSION['username'])) {
    $sid = session_id();
    mysqli_query($mysqli, "
        UPDATE user_sessions
        SET last_activity = NOW()
        WHERE session_id = '$sid'
          AND is_active = 1
    ");
}

// pengecekan session login user 
// jika user belum login
if (empty($_SESSION['username']) && empty($_SESSION['password'])) {
  // alihkan ke halaman login dan tampilkan pesan peringatan login
  header('location: login.php?pesan=2');
}
// jika user sudah login, tampilkan halaman konten
else { ?>
  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Aplikasi Stok Anandam.ID" />
    <meta name="author" content="Code Null" />

    <!-- Title -->
    <title>Anandam Id</title>

    <!-- Favicon icon -->
    <link rel="icon" href="assets/img/favicon.png" type="image/x-icon" />

	<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
	
    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        custom: {
          families: ["Flaticon", "simple-line-icons"],
          urls: ['assets/css/fonts.min.css']
        }
      });
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Chosen CSS -->
    <link rel="stylesheet" href="assets/js/plugin/chosen/css/chosen.css">

    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/atlantis.min.css">

    <!-- jQuery Core -->
    <script src="assets/js/core/jquery.3.2.1.min.js"></script>
  </head>

  <body class="sidebar_minimize">

    <div class="wrapper">
      <div class="main-header">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="blue">
          <!-- Logo Brand -->
          <a href="?module=dashboard" class="logo">
            <div class="navbar-brand">
              <span class="text-white">ANANDAM.ID</span>
            </div>
          </a>
          <!-- Navbar Toggler -->
          <button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon">
              <i class="icon-menu"></i>
            </span>
          </button>
          <button class="topbar-toggler more"><i class="icon-options-vertical"></i></button>
          <div class="nav-toggle">
            <button class="btn btn-toggle toggle-sidebar">
              <i class="icon-menu"></i>
            </button>
          </div>
        </div>
        <!-- End Logo Header -->

        <!-- Navbar Header -->
        <nav class="navbar navbar-header navbar-expand-lg" data-background-color="blue">
          <div class="container-fluid">
            <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
              <!-- Tombol Sync di Navbar -->
              <li class="nav-item mr-3 d-flex align-items-center">
    
                  <!-- LAST SYNC -->
                  <span id="lastSyncText" class="last-sync-text mr-3">
                      Last Sync: -
                  </span>

                  <!-- BUTTON -->
                  <button id="btnSync" class="btn btn-sm btn-sync-clean">
                      <i id="syncIcon" class="fas fa-sync"></i> 
                      <span id="syncText">Sync</span>
                  </button>

              </li>

              <!-- data user login -->
              <li class="nav-item dropdown hidden-caret">
                <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="javascript:void(0)" aria-expanded="false">
                  <div class="avatar-sm-top mt-1">
                    <img src="assets/img/avatar-1.png" alt="image profile" class="avatar-img rounded-circle">
                    <i class="fas fa-angle-down avatar-title"></i>
                  </div>
                </a>
                <ul class="dropdown-menu dropdown-user animated fadeIn">
                  <li>
                    <div class="user-box">
                      <div class="avatar-lg"><img src="assets/img/avatar-2.png" alt="image profile" class="avatar-img rounded"></div>
                      <div class="u-text pt-1">
                        <h4><?php echo $_SESSION['employee_name']; ?></h4>
                        <p class="text-muted">
                            Username: <?php echo $_SESSION['username']; ?><br>
                            Tim: <?php echo $_SESSION['team_id'] ?? 'Admin'; ?>

                        </p>

                      </div>
                    </div>
                  </li>
                  <!-- menu user -->
                  <li>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="?module=form_ubah_password">
                      <i class="fas fa-user-lock mr-1"></i> Ubah Password
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#modalLogout">
                      <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </a>
                  </li>
                </ul>
              </li>
            </ul>
          </div>
        </nav>
        <!-- End Navbar -->
      </div>

      <!-- Sidebar -->
      <div class="sidebar sidebar-style-2">
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <!-- data user login -->
            <div class="user">
              <div class="avatar-sm float-left mr-2">
                <img src="assets/img/avatar-2.png" alt="image profile" class="avatar-img rounded-circle">
              </div>
              <div class="info">
                <a>
                  <span>
                    <?php echo $_SESSION['employee_name']; ?>
                    <span class="user-level">
                        <?php echo ucfirst($_SESSION['team_id'] ?? 'Admin'); ?>
                    </span>

                  </span>
                </a>
              </div>
            </div>
            <!-- Sidebar Menu -->
            <ul class="nav nav-secondary">

              <!-- panggil file "sidebar_menu.php" untuk menampilkan menu -->
              <?php include "sidebar_menu.php"; ?>

            </ul>
          </div>
        </div>
      </div>
      <!-- End Sidebar -->

      <div class="main-panel">
        <!-- Main Content -->
        <div class="content">

          <!-- panggil file "content.php" untuk menampilkan halaman konten -->
          <?php include "content.php"; ?>

        </div>
        <!-- End Main Content -->

        <!-- Footer -->
        <!-- <footer class="footer">
          <div class="container-fluid">
            <div class="copyright ml-auto">
              Anandam Store <a href="#" class="text-secondary"></a>
            </div>
          </div>
        </footer> -->
        <!-- End Footer -->
      </div>
    </div>

    <!-- Modal Logout -->
    <div class="modal fade" id="modalLogout" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-sign-out-alt mr-2"></i>Logout</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">Apakah Anda yakin ingin logout?</div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-round" data-dismiss="modal">Batal</button>
            <a href="logout.php" class="btn btn-danger btn-round">Ya, Logout</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Core JS Files -->
    <script src="assets/js/core/popper.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery UI -->
    <script src="assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
    <script src="assets/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
    <!-- Datatables -->
    <script src="assets/js/plugin/datatables/datatables.min.js"></script>
    <!-- Chosen JS -->
    <script src="assets/js/plugin/chosen/js/chosen.jquery.js"></script>

    <!-- Atlantis JS -->
    <script src="assets/js/atlantis.min.js"></script>

    <!-- Custom Scripts -->
    <script src="assets/js/plugin.js"></script>
    <script src="assets/js/form-validation.js"></script>

    <!-- MomentJS (WAJIB) -->
    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

    <!-- Daterangepicker JS -->
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <!-- Daterangepicker CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <script>
    $(function () {
        $('#tanggal_range').daterangepicker({
            locale: { format: 'DD-MM-YYYY' },
            autoUpdateInput: true,
        });
    });
    </script>

    <script>
    document.body.classList.add("disable-anim");

    window.addEventListener("load", function() {
        setTimeout(() => {
            document.body.classList.remove("disable-anim");
        }, 50);
    });
    </script>

    <style>
    .last-sync-text {
        color: rgba(255,255,255,0.55);
        font-size: 12px;
        font-weight: 400;
    }
    </style>

    <style>
        /* Biar navbar biru full width kanan-kiri */
        .navbar-header .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }     
    </style>

    <style>
        .spin {
            animation: spinAnim 1s linear infinite;
        }
        @keyframes spinAnim {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }

        /* Tombol Sync tanpa background */
        .btn-sync-clean {
            background: transparent !important;
            border: none !important;
            color: white !important;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 5px 8px;
            cursor: pointer;
        }

        /* Saat disabled tetap tanpa background */
        .btn-sync-clean:disabled {
            opacity: 0.6;
            background: transparent !important;
            color: #ddd !important;
        }

        /* Icon tetap putih */
        #syncIcon {
            font-size: 14px;
        }

    </style>
    
    <style>
      body {
        font-family: "Inter", sans-serif !important;
        font-optical-sizing: auto;
        font-weight: 400;
      }
    </style>

    <script>
    $("#btnSync").on("click", function () {

        let btn = $(this);
        let icon = $("#syncIcon");
        let text = $("#syncText");

        // Ubah tampilan ke mode loading
        text.text("Syncing...");
        icon.addClass("spin");
        btn.prop("disabled", true);

        $.ajax({
            url: "sync.php",
            method: "GET",
            success: function(res) {
                console.log("Sync selesai:", res);

                // Update last sync ke waktu sekarang
                let now = moment().format("DD-MM-YYYY HH:mm:ss");
                $("#lastSyncText").text("Last Sync: " + now);

                // Simpan ke localStorage biar tetap muncul saat reload
                localStorage.setItem("lastSyncTime", now);
            },

            error: function() {
                console.log("Sync gagal! Pastikan Flask hidup.");
            },
            complete: function() {
                text.text("Sync");
                icon.removeClass("spin");
                btn.prop("disabled", false);

                // Auto refresh setelah 800ms
                setTimeout(() => {
                    location.reload();
                }, 800);
            }
        });
    });
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        let last = localStorage.getItem("lastSyncTime");
        if (last) {
            document.getElementById("lastSyncText").textContent = "Last Sync: " + last;
        }
    });
    </script>

  </body>
  </html>
<?php } ?>
