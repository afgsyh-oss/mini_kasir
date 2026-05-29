<?php
// =============================================
// FILE: hapus_barang.php
// =============================================
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require "koneksi.php";

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    $_SESSION['error'] = "ID barang tidak valid.";
    header("Location: barang.php");
    exit;
}

// Ambil nama barang dulu untuk pesan sukses
$nama_barang = '';
$r = mysqli_query($koneksi, "SELECT nama_barang FROM barang WHERE id = $id");
if ($r) {
    $row = mysqli_fetch_assoc($r);
    $nama_barang = $row['nama_barang'] ?? '';
}

// Hapus barang
$stmt = mysqli_prepare($koneksi, "DELETE FROM barang WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['sukses'] = "Barang \"$nama_barang\" berhasil dihapus!";
} else {
    $_SESSION['error'] = "Gagal menghapus barang. Coba lagi.";
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);

header("Location: barang.php");
exit;
?>