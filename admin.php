<?php
// =============================================
// FILE: admin.php
// =============================================
session_start();

// Proteksi halaman — harus login dulu
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require "koneksi.php";

// ── AMBIL DATA STATISTIK ──────────────────────
// query_safe: tidak error meski tabel belum ada
mysqli_report(MYSQLI_REPORT_OFF);

function query_safe($koneksi, $sql) {
    $r = mysqli_query($koneksi, $sql);
    return $r;
}

$total_produk = 0;
$r = query_safe($koneksi, "SELECT COUNT(*) AS total FROM barang");
if ($r) $total_produk = mysqli_fetch_assoc($r)['total'] ?? 0;

$total_pesanan = 0;
$r = query_safe($koneksi, "SELECT COUNT(*) AS total FROM pesanan");
if ($r) $total_pesanan = mysqli_fetch_assoc($r)['total'] ?? 0;

$total_pelanggan = 0;
$r = query_safe($koneksi, "SELECT COUNT(*) AS total FROM pelanggan");
if ($r) $total_pelanggan = mysqli_fetch_assoc($r)['total'] ?? 0;

$total_pendapatan = 0;
$r = query_safe($koneksi, "SELECT SUM(total_harga) AS total FROM pesanan");
if ($r) $total_pendapatan = mysqli_fetch_assoc($r)['total'] ?? 0;

// ── AMBIL PRODUK ──────────────────────────────
$produk_list = [];
$r = query_safe($koneksi, "SELECT * FROM barang ORDER BY id DESC LIMIT 5");
if ($r) {
    while ($row = mysqli_fetch_assoc($r)) {
        $produk_list[] = $row;
    }
}

mysqli_close($koneksi);

// Format rupiah
function rupiah($angka) {
    if ($angka >= 1000000) return "Rp " . number_format($angka/1000000, 1, ',', '.') . " jt";
    if ($angka >= 1000)    return "Rp " . number_format($angka/1000, 0, ',', '.') . " rb";
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard Admin — LUXORA</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <style>
    :root {
      --gold: #C9A84C; --gold-light: #E8C96B; --gold-dim: #5a4a1e;
      --black: #080808; --dark: #0f0f0f; --dark2: #161616;
      --dark3: #1e1e1e; --dark4: #252525;
      --text: #e8e0d0; --text-muted: #6a6050; --text-soft: #a09070;
      --green: #4ade80; --red: #f87171; --blue: #60a5fa;
      --sidebar-w: 260px;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { background: var(--black); color: var(--text); font-family: 'Montserrat', sans-serif; min-height: 100vh; display: flex; }

    /* SIDEBAR */
    .sidebar {
      width: var(--sidebar-w); background: var(--dark);
      border-right: 1px solid rgba(201,168,76,0.12);
      display: flex; flex-direction: column;
      position: fixed; top: 0; left: 0; bottom: 0; z-index: 100;
    }
    .sidebar-brand { padding: 32px 28px 24px; border-bottom: 1px solid rgba(201,168,76,0.1); }
    .sidebar-crown { font-size: 20px; margin-bottom: 4px; filter: drop-shadow(0 0 6px rgba(201,168,76,0.5)); }
    .sidebar-logo { font-family: 'Cormorant Garamond', serif; font-size: 32px; font-weight: 700; color: var(--gold); letter-spacing: 4px; text-transform: uppercase; }
    .sidebar-sub { font-size: 9px; letter-spacing: 3px; text-transform: uppercase; color: var(--text-muted); margin-top: 2px; }

    .sidebar-nav { flex: 1; padding: 20px 0; overflow-y: auto; }
    .nav-section-label { font-size: 9px; letter-spacing: 3px; text-transform: uppercase; color: var(--text-muted); padding: 16px 28px 8px; }
    .nav-item {
      display: flex; align-items: center; gap: 12px;
      padding: 12px 28px; font-size: 12px; font-weight: 500;
      letter-spacing: 0.5px; color: var(--text-soft);
      cursor: pointer; transition: all 0.25s;
      position: relative; text-decoration: none;
    }
    .nav-item:hover { color: var(--text); background: rgba(201,168,76,0.06); }
    .nav-item.active { color: var(--gold); background: rgba(201,168,76,0.08); }
    .nav-item.active::before {
      content: ''; position: absolute; left: 0; top: 0; bottom: 0;
      width: 3px; background: linear-gradient(to bottom, var(--gold), var(--gold-dim));
    }
    .nav-icon { font-size: 16px; width: 20px; text-align: center; }

    .sidebar-footer { padding: 20px 28px; border-top: 1px solid rgba(201,168,76,0.1); }
    .admin-card { display: flex; align-items: center; gap: 12px; }
    .admin-avatar {
      width: 38px; height: 38px; border-radius: 50%;
      background: linear-gradient(135deg, var(--gold), var(--gold-dim));
      display: flex; align-items: center; justify-content: center;
      font-family: 'Cormorant Garamond', serif; font-size: 18px; font-weight: 700;
      color: var(--black); border: 1px solid rgba(201,168,76,0.3); flex-shrink: 0;
    }
    .admin-name { font-size: 12px; font-weight: 600; color: var(--text); }
    .admin-role { font-size: 10px; color: var(--gold); letter-spacing: 1px; text-transform: capitalize; }
    .logout-btn { margin-left: auto; background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 16px; transition: color 0.2s; padding: 4px; text-decoration: none; }
    .logout-btn:hover { color: var(--red); }

    /* MAIN */
    .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }

    .topbar {
      height: 70px; background: rgba(15,15,15,0.95);
      border-bottom: 1px solid rgba(201,168,76,0.1);
      display: flex; align-items: center; padding: 0 36px; gap: 20px;
      position: sticky; top: 0; z-index: 50; backdrop-filter: blur(12px);
    }
    .topbar-title { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 600; color: var(--text); }
    .topbar-breadcrumb { font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: var(--text-muted); margin-top: 2px; }
    .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 16px; }
    .topbar-clock { font-size: 11px; color: var(--text-muted); letter-spacing: 1px; }

    .content { padding: 36px; flex: 1; }

    /* WELCOME */
    .welcome-banner {
      background: linear-gradient(135deg, rgba(201,168,76,0.08), rgba(201,168,76,0.03));
      border: 1px solid rgba(201,168,76,0.15);
      padding: 24px 30px; margin-bottom: 28px;
      display: flex; align-items: center; justify-content: space-between;
    }
    .welcome-text { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 600; color: var(--text); }
    .welcome-sub { font-size: 11px; color: var(--text-muted); margin-top: 4px; }
    .welcome-date { font-size: 11px; color: var(--gold); letter-spacing: 1px; text-align: right; }

    /* STATS */
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 28px; }
    .stat-card {
      background: var(--dark2); border: 1px solid rgba(201,168,76,0.1);
      padding: 24px; position: relative; overflow: hidden;
      transition: border-color 0.3s, transform 0.2s, box-shadow 0.3s;
    }
    .stat-card:hover { border-color: rgba(201,168,76,0.35); transform: translateY(-3px); box-shadow: 0 12px 40px rgba(0,0,0,0.4); }
    .stat-card::before {
      content: ''; position: absolute; top: 0; right: 0; width: 80px; height: 80px;
      background: radial-gradient(circle at top right, rgba(201,168,76,0.08), transparent 70%);
    }
    .stat-card-icon { width: 44px; height: 44px; background: rgba(201,168,76,0.1); border: 1px solid rgba(201,168,76,0.2); display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 16px; }
    .stat-card-value { font-family: 'Cormorant Garamond', serif; font-size: 36px; font-weight: 700; color: var(--text); line-height: 1; }
    .stat-card-value.empty { color: var(--text-muted); font-size: 28px; }
    .stat-card-label { font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: var(--text-muted); margin-top: 6px; }
    .stat-card-note { font-size: 10px; color: var(--text-muted); margin-top: 4px; font-style: italic; }

    /* ROW 2 */
    .row-2 { display: grid; grid-template-columns: 1fr 320px; gap: 20px; }

    .panel { background: var(--dark2); border: 1px solid rgba(201,168,76,0.1); }
    .panel-head {
      display: flex; align-items: center; justify-content: space-between;
      padding: 20px 24px; border-bottom: 1px solid rgba(201,168,76,0.1);
    }
    .panel-title { font-family: 'Cormorant Garamond', serif; font-size: 20px; font-weight: 600; color: var(--text); }
    .panel-sub { font-size: 10px; letter-spacing: 1px; color: var(--text-muted); margin-top: 2px; }

    .btn-gold {
      background: linear-gradient(135deg, var(--gold), #a87d2a); border: none;
      color: var(--black); font-family: 'Montserrat', sans-serif;
      font-size: 10px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;
      padding: 10px 20px; cursor: pointer; text-decoration: none; display: inline-block;
      transition: box-shadow 0.2s, transform 0.2s;
    }
    .btn-gold:hover { box-shadow: 0 4px 20px rgba(201,168,76,0.4); transform: translateY(-1px); }

    /* EMPTY STATE */
    .empty-state {
      display: flex; flex-direction: column; align-items: center;
      justify-content: center; padding: 60px 24px; gap: 10px; text-align: center;
    }
    .empty-icon { font-size: 44px; opacity: 0.25; }
    .empty-title { font-family: 'Cormorant Garamond', serif; font-size: 20px; color: var(--text-muted); }
    .empty-desc { font-size: 11px; color: var(--text-muted); line-height: 1.7; max-width: 220px; }

    /* TABLE */
    table { width: 100%; border-collapse: collapse; }
    thead th {
      font-size: 9px; letter-spacing: 3px; text-transform: uppercase;
      color: var(--text-muted); padding: 12px 24px; text-align: left;
      border-bottom: 1px solid rgba(201,168,76,0.1); font-weight: 500;
    }
    tbody tr { border-bottom: 1px solid rgba(201,168,76,0.05); transition: background 0.2s; }
    tbody tr:hover { background: rgba(201,168,76,0.04); }
    tbody tr:last-child { border-bottom: none; }
    td { padding: 14px 24px; font-size: 12px; color: var(--text-soft); vertical-align: middle; }
    .product-cell { display: flex; align-items: center; gap: 12px; }
    .product-img { width: 36px; height: 36px; background: var(--dark3); border: 1px solid rgba(201,168,76,0.1); display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
    .product-name { font-size: 12px; font-weight: 500; color: var(--text); }
    .product-id { font-size: 10px; color: var(--text-muted); }
    .badge { display: inline-block; font-size: 9px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; padding: 3px 10px; }
    .badge-green { background: rgba(74,222,128,0.1); color: var(--green); border: 1px solid rgba(74,222,128,0.2); }
    .badge-gold  { background: rgba(201,168,76,0.1); color: var(--gold); border: 1px solid rgba(201,168,76,0.2); }
    .badge-red   { background: rgba(248,113,113,0.1); color: var(--red); border: 1px solid rgba(248,113,113,0.2); }

    /* QUICK ACTIONS */
    .quick-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; padding: 20px; }
    .quick-btn {
      background: var(--dark3); border: 1px solid rgba(201,168,76,0.1);
      padding: 16px; display: flex; flex-direction: column; gap: 6px;
      cursor: pointer; text-decoration: none; transition: all 0.2s;
    }
    .quick-btn:hover { border-color: rgba(201,168,76,0.4); background: rgba(201,168,76,0.06); transform: translateY(-2px); }
    .quick-icon { font-size: 20px; }
    .quick-label { font-size: 11px; font-weight: 600; color: var(--text); }
    .quick-desc { font-size: 10px; color: var(--text-muted); }
  </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="sidebar-crown">♛</div>
    <div class="sidebar-logo">LUXORA</div>
    <div class="sidebar-sub">Store Management</div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section-label">Utama</div>
    <a href="admin.php" class="nav-item active"><span class="nav-icon">⬡</span> Dashboard</a>
    <a href="barang.php" class="nav-item"><span class="nav-icon">◈</span> Kelola Barang</a>
    <a href="#" class="nav-item"><span class="nav-icon">◎</span> Pesanan</a>
    <a href="#" class="nav-item"><span class="nav-icon">◇</span> Pelanggan</a>
    <div class="nav-section-label">Keuangan</div>
    <a href="#" class="nav-item"><span class="nav-icon">⬙</span> Laporan Penjualan</a>
    <a href="#" class="nav-item"><span class="nav-icon">◐</span> Keuangan</a>
    <div class="nav-section-label">Sistem</div>
    <a href="#" class="nav-item"><span class="nav-icon">◱</span> Pengaturan</a>
  </nav>
  <div class="sidebar-footer">
    <div class="admin-card">
      <div class="admin-avatar"><?= strtoupper(substr($_SESSION['admin_nama'], 0, 1)) ?></div>
      <div>
        <div class="admin-name"><?= htmlspecialchars($_SESSION['admin_nama']) ?></div>
        <div class="admin-role"><?= htmlspecialchars($_SESSION['admin_role']) ?></div>
      </div>
      <a href="logout.php" class="logout-btn" title="Logout">⏏</a>
    </div>
  </div>
</aside>

<!-- MAIN -->
<main class="main">
  <header class="topbar">
    <div>
      <div class="topbar-title">Dashboard</div>
      <div class="topbar-breadcrumb">Admin / Overview</div>
    </div>
    <div class="topbar-right">
      <div class="topbar-clock" id="clock"></div>
    </div>
  </header>

  <div class="content">

    <!-- WELCOME -->
    <div class="welcome-banner">
      <div>
        <div class="welcome-text">Selamat datang, <?= htmlspecialchars($_SESSION['admin_nama']) ?> 👋</div>
        <div class="welcome-sub">Berikut ringkasan toko Anda hari ini</div>
      </div>
      <div class="welcome-date" id="date"></div>
    </div>

    <!-- STATS -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-card-icon">💰</div>
        <div class="stat-card-value <?= $total_pendapatan == 0 ? 'empty' : '' ?>">
          <?= $total_pendapatan > 0 ? rupiah($total_pendapatan) : '—' ?>
        </div>
        <div class="stat-card-label">Total Pendapatan</div>
        <?php if ($total_pendapatan == 0): ?>
        <div class="stat-card-note">Belum ada transaksi</div>
        <?php endif; ?>
      </div>
      <div class="stat-card">
        <div class="stat-card-icon">📦</div>
        <div class="stat-card-value <?= $total_produk == 0 ? 'empty' : '' ?>">
          <?= $total_produk > 0 ? number_format($total_produk) : '—' ?>
        </div>
        <div class="stat-card-label">Total Produk</div>
        <?php if ($total_produk == 0): ?>
        <div class="stat-card-note">Belum ada produk</div>
        <?php endif; ?>
      </div>
      <div class="stat-card">
        <div class="stat-card-icon">🛒</div>
        <div class="stat-card-value <?= $total_pesanan == 0 ? 'empty' : '' ?>">
          <?= $total_pesanan > 0 ? number_format($total_pesanan) : '—' ?>
        </div>
        <div class="stat-card-label">Total Pesanan</div>
        <?php if ($total_pesanan == 0): ?>
        <div class="stat-card-note">Belum ada pesanan</div>
        <?php endif; ?>
      </div>
      <div class="stat-card">
        <div class="stat-card-icon">👥</div>
        <div class="stat-card-value <?= $total_pelanggan == 0 ? 'empty' : '' ?>">
          <?= $total_pelanggan > 0 ? number_format($total_pelanggan) : '—' ?>
        </div>
        <div class="stat-card-label">Total Pelanggan</div>
        <?php if ($total_pelanggan == 0): ?>
        <div class="stat-card-note">Belum ada pelanggan</div>
        <?php endif; ?>
      </div>
    </div>

    <!-- ROW 2 -->
    <div class="row-2">

      <!-- Daftar Produk -->
      <div class="panel">
        <div class="panel-head">
          <div>
            <div class="panel-title">Daftar Produk</div>
            <div class="panel-sub">5 produk terakhir ditambahkan</div>
          </div>
          <a href="barang.php" class="btn-gold">+ Tambah Barang</a>
        </div>

        <?php if (empty($produk_list)): ?>
        <div class="empty-state">
          <div class="empty-icon">📦</div>
          <div class="empty-title">Belum Ada Produk</div>
          <div class="empty-desc">Tambahkan produk pertama Anda melalui halaman Kelola Barang.</div>
        </div>
        <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>Produk</th>
              <th>Stok</th>
              <th>Harga</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($produk_list as $p): ?>
            <tr>
              <td>
                <div class="product-cell">
                  <div class="product-img">📦</div>
                  <div>
                    <div class="product-name"><?= htmlspecialchars($p['nama_barang'] ?? $p['nama'] ?? '-') ?></div>
                    <div class="product-id">ID #<?= $p['id'] ?></div>
                  </div>
                </div>
              </td>
              <td><?= htmlspecialchars($p['stok'] ?? '-') ?></td>
              <td style="color:var(--gold)"><?= isset($p['harga']) ? rupiah($p['harga']) : '-' ?></td>
              <td>
                <?php
                  $stok = intval($p['stok'] ?? 0);
                  if ($stok == 0) echo '<span class="badge badge-red">Habis</span>';
                  elseif ($stok <= 5) echo '<span class="badge badge-gold">Terbatas</span>';
                  else echo '<span class="badge badge-green">Tersedia</span>';
                ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </div>

      <!-- Quick Actions -->
      <div class="panel">
        <div class="panel-head">
          <div>
            <div class="panel-title">Aksi Cepat</div>
            <div class="panel-sub">Shortcut menu</div>
          </div>
        </div>
        <div class="quick-grid">
          <a href="barang.php" class="quick-btn">
            <div class="quick-icon">📦</div>
            <div class="quick-label">Kelola Barang</div>
            <div class="quick-desc">Tambah & edit produk</div>
          </a>
          <a href="#" class="quick-btn">
            <div class="quick-icon">📋</div>
            <div class="quick-label">Pesanan</div>
            <div class="quick-desc">Segera hadir</div>
          </a>
          <a href="#" class="quick-btn">
            <div class="quick-icon">📊</div>
            <div class="quick-label">Laporan</div>
            <div class="quick-desc">Segera hadir</div>
          </a>
          <a href="logout.php" class="quick-btn">
            <div class="quick-icon">⏏</div>
            <div class="quick-label">Logout</div>
            <div class="quick-desc">Keluar dengan aman</div>
          </a>
        </div>
      </div>

    </div>
  </div>
</main>

<script>
  function updateClock() {
    const now = new Date();
    document.getElementById('date').textContent =
      now.toLocaleDateString('id-ID', { weekday:'long', year:'numeric', month:'long', day:'numeric' });
    document.getElementById('clock').textContent =
      now.toLocaleTimeString('id-ID', { hour:'2-digit', minute:'2-digit', second:'2-digit' });
  }
  updateClock();
  setInterval(updateClock, 1000);
</script>
</body>
</html>