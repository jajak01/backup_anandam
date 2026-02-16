<?php
// mencegah direct access file PHP agar file PHP tidak bisa diakses secara langsung dari browser dan hanya dapat dijalankan ketika di include oleh file lain
// jika file diakses secara langsung
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
  // alihkan ke halaman error 404
  header('location: 404.html');
}
// jika file di include oleh file lain, tampilkan isi file
else {
  // pengecekan hak akses untuk menampilkan menu sesuai dengan hak akses
  // jika hak akses = Administrator, tampilkan menu
  if ($_SESSION['hak_akses'] == 'admin') {
    // pengecekan menu aktif
    // jika menu dashboard dipilih, menu dashboard aktif
    if ($_GET['module'] == 'dashboard') { ?>
      <li class="nav-item active">
        <a href="?module=dashboard">
          <i class="fas fa-home"></i>
          <p>DASHBOARD</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu dashboard tidak aktif
    else { ?>
      <li class="nav-item">
        <a href="?module=dashboard">
          <i class="fas fa-home"></i>
          <p>DASHBOARD</p>
        </a>
      </li>
    <?php
    }

    // jika menu REKAPITULASI STOK dipilih, menu REKAPITULASI STOK aktif
    if ($_GET['module'] == 'laporan_stok') { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Laporan</h4>
      </li>

      <li class="nav-item active">
        <a href="?module=laporan_stok">
          <i class="fas fa-file-signature"></i>
          <p>REKAPITULASI STOK</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu REKAPITULASI STOK tidak aktif
    else { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Laporan</h4>
      </li>

      <li class="nav-item">
        <a href="?module=laporan_stok">
          <i class="fas fa-file-signature"></i>
          <p>REKAPITULASI STOK</p>
        </a>
      </li>
    <?php
    }

    // jika menu PEMBELIAN dipilih, menu PEMBELIAN aktif
    if ($_GET['module'] == 'laporan_barang_masuk') { ?>
      <li class="nav-item active">
        <a href="?module=laporan_barang_masuk">
          <i class="fas fa-file-import"></i>
          <p>PEMBELIAN</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu PEMBELIAN tidak aktif
    else { ?>
      <li class="nav-item">
        <a href="?module=laporan_barang_masuk">
          <i class="fas fa-file-import"></i>
          <p>PEMBELIAN</p>
        </a>
      </li>
    <?php
    }

    // jika menu PENJUALAN dipilih, menu PENJUALAN aktif
    if ($_GET['module'] == 'laporan_barang_keluar') { ?>
      <li class="nav-item active">
        <a href="?module=laporan_barang_keluar">
          <i class="fas fa-file-export"></i>
          <p>PENJUALAN</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu PENJUALAN tidak aktif
    else { ?>
      <li class="nav-item">
        <a href="?module=laporan_barang_keluar">
          <i class="fas fa-file-export"></i>
          <p>PENJUALAN</p>
        </a>
      </li>
    <?php
    }

        // ===== MENU TKDN =====
    if ($_GET['module'] == 'tkdn') { ?>
      <li class="nav-item active">
        <a href="?module=tkdn">
          <i class="fas fa-landmark"></i>
          <p>TKDN</p>
        </a>
      </li>
    <?php
    } else { ?>
      <li class="nav-item">
        <a href="?module=tkdn">
          <i class="fas fa-landmark"></i>
          <p>TKDN</p>
        </a>
      </li>
    <?php
    }

            // ===== MENU RAKITAN =====
    if ($_GET['module'] == 'rakitan') { ?>
      <li class="nav-item active">
        <a href="?module=rakitan">
          <i class="fas fa-tools"></i>
          <p>RAKITAN</p>
        </a>
      </li>
    <?php
    } else { ?>
      <li class="nav-item">
        <a href="?module=rakitan">
          <i class="fas fa-tools"></i>
          <p>RAKITAN</p>
        </a>
      </li>
    <?php
    }

           // ===== MENU CANVAS =====
    if ($_GET['module'] == 'canvas') { ?>
      <li class="nav-item active">
        <a href="?module=canvas">
          <i class="fas fa-motorcycle"></i>
          <p>CANVAS</p>
        </a>
      </li>
    <?php
    } else { ?>
      <li class="nav-item">
        <a href="?module=canvas">
          <i class="fas fa-motorcycle"></i>
          <p>CANVAS</p>
        </a>
      </li>
    <?php
    }

    // jika menu manajemen user (tampil data / form entri / form ubah) dipilih, menu manajemen user aktif
    if ($_GET['module'] == 'user' || $_GET['module'] == 'form_entri_user' || $_GET['module'] == 'form_ubah_user') { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Pengaturan</h4>
      </li>

      <li class="nav-item active">
        <a href="?module=user">
          <i class="fa-solid fa-user-gear"></i>
          <p>MANAJEMEN USER</p>
        </a>
      </li>
    <?php
    }
    // jika tidak dipilih, menu manajemen user tidak aktif
    else { ?>
      <li class="nav-section">
        <span class="sidebar-mini-icon">
          <i class="fa fa-ellipsis-h"></i>
        </span>
        <h4 class="text-section">Pengaturan</h4>
      </li>

      <li class="nav-item">
        <a href="?module=user">
          <i class="fa-solid fa-user-gear"></i>
          <p>MANAJEMEN USER</p>
        </a>
      </li>
    <?php
    }
  }
  
    // jika hak akses = Employee
  elseif ($_SESSION['hak_akses'] == 'employee') {

      // --- COPY SEMUA MENU MANAGER ---

      // MASTER (Barang, Jenis, Satuan)
      if (
          $_GET['module'] == 'barang' ||
          $_GET['module'] == 'tampil_detail_barang' ||
          $_GET['module'] == 'form_entri_barang' ||
          $_GET['module'] == 'form_ubah_barang' ||
          $_GET['module'] == 'jenis' ||
          $_GET['module'] == 'form_entri_jenis' ||
          $_GET['module'] == 'form_ubah_jenis' ||
          $_GET['module'] == 'satuan' ||
          $_GET['module'] == 'form_entri_satuan' ||
          $_GET['module'] == 'form_ubah_satuan'
      ) { ?>
          <li class="nav-section">
              <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
              <h4 class="text-section">Master</h4>
          </li>

          <li class="nav-item active submenu">
              <a data-toggle="collapse" href="#barang">
                  <i class="fas fa-clone"></i>
                  <p>Barang</p>
                  <span class="caret"></span>
              </a>

              <div class="collapse show" id="barang">
                  <ul class="nav nav-collapse">
                      <li class="<?= ($_GET['module']=='barang')?'active':'' ?>">
                          <a href="?module=barang">
                              <span class="sub-item">Data Barang</span>
                          </a>
                      </li>
                      <li class="<?= ($_GET['module']=='jenis')?'active':'' ?>">
                          <a href="?module=jenis">
                              <span class="sub-item">Jenis Barang</span>
                          </a>
                      </li>
                      <li class="<?= ($_GET['module']=='satuan')?'active':'' ?>">
                          <a href="?module=satuan">
                              <span class="sub-item">Satuan</span>
                          </a>
                      </li>
                  </ul>
              </div>
          </li>
      <?php }

      // REKAPITULASI STOK
      if ($_GET['module'] == 'laporan_stok') { ?>
          <li class="nav-section">
              <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
              <h4 class="text-section">Laporan</h4>
          </li>

          <li class="nav-item active">
              <a href="?module=laporan_stok">
                  <i class="fas fa-file-signature"></i>
                  <p>REKAPITULASI STOK</p>
              </a>
          </li>
      <?php } else { ?>
          <li class="nav-section">
              <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
              <h4 class="text-section">Laporan</h4>
          </li>

          <li class="nav-item">
              <a href="?module=laporan_stok">
                  <i class="fas fa-file-signature"></i>
                  <p>REKAPITULASI STOK</p>
              </a>
          </li>
      <?php }

      // PEMBELIAN
      if ($_GET['module'] == 'laporan_barang_masuk') { ?>
          <li class="nav-item active">
              <a href="?module=laporan_barang_masuk">
                  <i class="fas fa-file-import"></i>
                  <p>PEMBELIAN</p>
              </a>
          </li>
      <?php } else { ?>
          <li class="nav-item">
              <a href="?module=laporan_barang_masuk">
                  <i class="fas fa-file-import"></i>
                  <p>PEMBELIAN</p>
              </a>
          </li>
      <?php }

      // PENJUALAN
      if ($_GET['module'] == 'laporan_barang_keluar') { ?>
          <li class="nav-item active">
              <a href="?module=laporan_barang_keluar">
                  <i class="fas fa-file-export"></i>
                  <p>PENJUALAN</p>
              </a>
          </li>
      <?php } else { ?>
          <li class="nav-item">
              <a href="?module=laporan_barang_keluar">
                  <i class="fas fa-file-export"></i>
                  <p>PENJUALAN</p>
              </a>
          </li>
      <?php }

      // TKDN
      if ($_GET['module'] == 'tkdn') { ?>
          <li class="nav-item active">
              <a href="?module=tkdn">
                  <i class="fas fa-landmark"></i>
                  <p>TKDN</p>
              </a>
          </li>
      <?php } else { ?>
          <li class="nav-item">
              <a href="?module=tkdn">
                  <i class="fas fa-landmark"></i>
                  <p>TKDN</p>
              </a>
          </li>
      <?php }

      // RAKITAN
      if ($_GET['module'] == 'rakitan') { ?>
          <li class="nav-item active">
              <a href="?module=rakitan">
                  <i class="fas fa-cogs"></i>
                  <p>RAKITAN</p>
              </a>
          </li>
      <?php } else { ?>
          <li class="nav-item">
              <a href="?module=rakitan">
                  <i class="fas fa-cogs"></i>
                  <p>RAKITAN</p>
              </a>
          </li>
      <?php }

            // ===== MENU CANVAS =====
      if ($_GET['module'] == 'canvas') { ?>
        <li class="nav-item active">
          <a href="?module=canvas">
            <i class="fas fa-motorcycle"></i>
            <p>CANVAS</p>
          </a>
        </li>
      <?php
      } else { ?>
        <li class="nav-item">
          <a href="?module=canvas">
            <i class="fas fa-motorcycle"></i>
            <p>CANVAS</p>
          </a>
        </li>
      <?php
      }

      // ❌ TIDAK ADA MENU USER UNTUK EMPLOYEE
  }

}
?>