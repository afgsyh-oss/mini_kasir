<?php
// =============================================
// FILE: simpan_barang.php
// =============================================
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require "koneksi.php";

$nama_barang = trim($_POST['nama_barang'] ?? '');
$harga       = floatval($_POST['harga']   ?? 0);
$stok        = intval($_POST['stok']      ?? 0);

// Validasi
if (empty($nama_barang)) {
    $_SESSION['error'] = "Nama barang tidak boleh kosong.";
    header("Location: barang.php");
    exit;
}
if ($harga <= 0) {
    $_SESSION['error'] = "Harga harus lebih dari 0.";
    header("Location: barang.php");
    exit;
}
if ($stok < 0) {
    $_SESSION['error'] = "Stok tidak boleh negatif.";
    header("Location: barang.php");
    exit;
}

// Simpan ke database
$stmt = mysqli_prepare($koneksi, "INSERT INTO barang (nama_barang, harga, stok) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sdi", $nama_barang, $harga, $stok);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['sukses'] = "Barang \"$nama_barang\" berhasil ditambahkan!";
} else {
    $_SESSION['error'] = "Gagal menyimpan barang. Coba lagi.";
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);

header("Location: barang.php");
exit;
?>