<?php
// =============================================
// FILE: proses_login.php
// =============================================
session_start();
require "koneksi.php";

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($username) || empty($password)) {
    $_SESSION['error'] = "Username dan password tidak boleh kosong.";
    header("Location: login.php");
    exit;
}

// Prepared statement — aman dari SQL Injection
$stmt = mysqli_prepare($koneksi, "SELECT id, nama, username, password, role FROM users WHERE username = ? AND status = 'aktif'");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    if (password_verify($password, $row['password'])) {
        // Login berhasil
        $_SESSION['admin_id']   = $row['id'];
        $_SESSION['admin_nama'] = $row['nama'];
        $_SESSION['admin_role'] = $row['role'];
        header("Location: admin.php");
        exit;
    }
}

// Login gagal
$_SESSION['error'] = "Username atau password salah.";
header("Location: login.php");
exit;
?>