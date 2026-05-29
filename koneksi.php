<?php
// =============================================
// FILE: koneksi.php
// =============================================

// Matikan exception mode mysqli agar query ke tabel
// yang belum ada tidak menyebabkan Fatal Error
mysqli_report(MYSQLI_REPORT_OFF);

$host     = "localhost";
$user     = "root";    // ganti jika username MySQL kamu berbeda
$password = "";        // ganti jika MySQL kamu pakai password
$database = "mini_kasir";  // database yang sudah kamu buat

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("
        <div style='font-family:sans-serif;background:#0f0f0f;color:#f87171;
        display:flex;align-items:center;justify-content:center;height:100vh;
        flex-direction:column;gap:12px;'>
            <div style='font-size:40px'>⚠️</div>
            <div style='font-size:18px;font-weight:bold'>Koneksi Database Gagal</div>
            <div style='font-size:13px;color:#6a6050'>" . mysqli_connect_error() . "</div>
        </div>
    ");
}

mysqli_set_charset($koneksi, "utf8mb4");
?>