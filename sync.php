<?php
// ===============================
// KONFIGURASI
// ===============================
$python = "C:\\Users\\Microsoft user\\AppData\\Local\\Programs\\Python\\Python312\\python.exe";
$script = "C:\\Users\\Microsoft user\\Downloads\\WEBSITE ANANDAM.ID\\SCRIPT PYTHON\\run_all_etl.py";

// ===============================
// JALANKAN SCRIPT PYTHON
// ===============================
$cmd = "\"$python\" \"$script\" 2>&1";
$output = shell_exec($cmd);

// ===============================
// OUTPUT KE BROWSER
// ===============================
header("Content-Type: text/plain; charset=utf-8");
echo $output ?: "Script dijalankan, tapi tidak ada output.";
