<?php
// Cegah akses langsung
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    header('location: 404.html');
    exit;
}

require_once "config/database.php";

// Ambil module
$module = $_GET['module'] ?? '';

$not_kepala_gudang = ($_SESSION['hak_akses'] != 'Kepala Gudang');

// =============================================
// MODULE PUBLIC (boleh untuk semua role)
// =============================================
$routes_public = [

    'laporan_stok'           => "modules/laporan-stok/tampil_data.php",
    'laporan_barang_masuk'   => "modules/laporan-barang-masuk/tampil_data.php",
    'laporan_barang_keluar'  => "modules/laporan-barang-keluar/tampil_data.php",
    'form_ubah_password'     => "modules/password/form_ubah.php",
    'tkdn'                   => "modules/tkdn/tampil_data.php",
    'rakitan'                => "modules/rakitan/index.php",
    'canvas'                 => "modules/canvas/index.php",
];

// =============================================
// MODULE YANG DILARANG UNTUK Kepala Gudang
// =============================================
$routes_non_kepala = [
    'barang'                     => "modules/barang/tampil_data.php",
    'form_entri_barang'          => "modules/barang/form_entri.php",
    'form_ubah_barang'           => "modules/barang/form_ubah.php",
    'tampil_detail_barang'       => "modules/barang/tampil_detail.php",

    'jenis'                      => "modules/jenis/tampil_data.php",
    'form_entri_jenis'           => "modules/jenis/form_entri.php",
    'form_ubah_jenis'            => "modules/jenis/form_ubah.php",

    'satuan'                     => "modules/satuan/tampil_data.php",
    'form_entri_satuan'          => "modules/satuan/form_entri.php",
    'form_ubah_satuan'           => "modules/satuan/form_ubah.php",

    'barang_masuk'               => "modules/barang-masuk/tampil_data.php",
    'form_entri_barang_masuk'    => "modules/barang-masuk/form_entri.php",

    'barang_keluar'              => "modules/barang-keluar/tampil_data.php",
    'form_entri_barang_keluar'   => "modules/barang-keluar/form_entri.php",
];

// =============================================
// MODULE USER – hanya admin
// =============================================
$routes_admin = [
    'user'          => "modules/user/tampil_user.php",
    'form_user'     => "modules/user/form_user.php",
    'proses_user'   => "modules/user/proses_user.php",
    'dashboard'     => "modules/dashboard/tampil_data.php",
];

// =============================================
// EKSEKUSI ROUTING
// =============================================

// Admin module
if (isset($routes_admin[$module])) {
    if ($_SESSION['hak_akses'] == 'admin') {
        include $routes_admin[$module];
    } else {
        include "404.html";
    }
}

// Non-kepala-gudang module
elseif (isset($routes_non_kepala[$module])) {
    if ($not_kepala_gudang) {
        include $routes_non_kepala[$module];
    } else {
        include "404.html";
    }
}

// Public module
elseif (isset($routes_public[$module])) {
    include $routes_public[$module];
}

// Tidak ada module → tampilkan 404
else {
    include "404.html";
}
?>
