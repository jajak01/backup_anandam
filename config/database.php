<?php
// deklarasi parameter koneksi database
$host      = "127.0.0.1";               // server database, default “localhost” atau “127.0.0.1”
$username  = "root";                    // username database, default “root”
$password  = "";                        // password database, default kosong
$database  = "gudang";                  // memilih database yang akan digunakan

// Tambahkan variabel PORT Anda di sini:
$port      = 3307;                      // Port MySQL/MariaDB yang baru Anda gunakan (3307)

// buat koneksi database
// Tambahkan $port sebagai argumen kelima
$mysqli = mysqli_connect($host, $username, $password, $database, $port);

// cek koneksi
// jika koneksi gagal 
if (!$mysqli) {
  // tampilkan pesan gagal koneksi
  die('Koneksi Database Gagal : ' . mysqli_connect_error());
}

?>