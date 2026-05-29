<?php
// =============================================
// FILE: barang.php
// =============================================
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require "koneksi.php";

// Buat tabel barang jika belum ada
mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS barang (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang  VARCHAR(150) NOT NULL,
    harga        DECIMAL(15,2) NOT NULL,
    stok         INT NOT NULL DEFAULT 0,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Pesan sukses/error dari session
$sukses = $_SESSION['sukses'] ?? ''; unset($_SESSION['sukses']);
$error  = $_SESSION['error']  ?? ''; unset($_SESSION['error']);

// Ambil semua barang
$barang_list = [];
$r = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id DESC");
if ($r) {
    while ($row = mysqli_fetch_assoc($r)) {
        $barang_list[] = $row;
    }
}

function rp($n) { return 'Rp ' . number_format($n, 0, ',', '.'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kelola Barang — LUXORA</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <style>
    :root {
      --gold:#C9A84C;--gold-light:#E8C96B;--gold-dim:#5a4a1e;
      --black:#080808;--dark:#0f0f0f;--dark2:#161616;--dark3:#1e1e1e;--dark4:#252525;
      --text:#e8e0d0;--text-muted:#6a6050;--text-soft:#a09070;
      --green:#4ade80;--red:#f87171;--sidebar-w:260px;
    }
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    body{background:var(--black);color:var(--text);font-family:'Montserrat',sans-serif;min-height:100vh;display:flex}

    /* SIDEBAR */
    .sidebar{width:var(--sidebar-w);background:var(--dark);border-right:1px solid rgba(201,168,76,0.12);display:flex;flex-direction:column;position:fixed;top:0;left:0;bottom:0;z-index:100}
    .sidebar-brand{padding:32px 28px 24px;border-bottom:1px solid rgba(201,168,76,0.1)}
    .sidebar-crown{font-size:20px;margin-bottom:4px;filter:drop-shadow(0 0 6px rgba(201,168,76,0.5))}
    .sidebar-logo{font-family:'Cormorant Garamond',serif;font-size:32px;font-weight:700;color:var(--gold);letter-spacing:4px;text-transform:uppercase}
    .sidebar-sub{font-size:9px;letter-spacing:3px;text-transform:uppercase;color:var(--text-muted);margin-top:2px}
    .sidebar-nav{flex:1;padding:20px 0;overflow-y:auto}
    .nav-section-label{font-size:9px;letter-spacing:3px;text-transform:uppercase;color:var(--text-muted);padding:16px 28px 8px}
    .nav-item{display:flex;align-items:center;gap:12px;padding:12px 28px;font-size:12px;font-weight:500;letter-spacing:0.5px;color:var(--text-soft);cursor:pointer;transition:all 0.25s;position:relative;text-decoration:none}
    .nav-item:hover{color:var(--text);background:rgba(201,168,76,0.06)}
    .nav-item.active{color:var(--gold);background:rgba(201,168,76,0.08)}
    .nav-item.active::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:linear-gradient(to bottom,var(--gold),var(--gold-dim))}
    .nav-icon{font-size:16px;width:20px;text-align:center}
    .sidebar-footer{padding:20px 28px;border-top:1px solid rgba(201,168,76,0.1)}
    .admin-card{display:flex;align-items:center;gap:12px}
    .admin-avatar{width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-dim));display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:18px;font-weight:700;color:var(--black);border:1px solid rgba(201,168,76,0.3);flex-shrink:0}
    .admin-name{font-size:12px;font-weight:600;color:var(--text)}
    .admin-role{font-size:10px;color:var(--gold);letter-spacing:1px;text-transform:capitalize}
    .logout-btn{margin-left:auto;background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:16px;transition:color 0.2s;padding:4px;text-decoration:none}
    .logout-btn:hover{color:var(--red)}

    /* MAIN */
    .main{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;min-height:100vh}
    .topbar{height:70px;background:rgba(15,15,15,0.95);border-bottom:1px solid rgba(201,168,76,0.1);display:flex;align-items:center;padding:0 36px;position:sticky;top:0;z-index:50;backdrop-filter:blur(12px)}
    .topbar-title{font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:600;color:var(--text)}
    .topbar-breadcrumb{font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-top:2px}
    .topbar-right{margin-left:auto;font-size:11px;color:var(--text-muted)}

    .content{padding:36px;flex:1}

    /* LAYOUT */
    .page-grid{display:grid;grid-template-columns:340px 1fr;gap:24px}

    /* PANEL */
    .panel{background:var(--dark2);border:1px solid rgba(201,168,76,0.1)}
    .panel-head{display:flex;align-items:center;justify-content:space-between;padding:20px 24px;border-bottom:1px solid rgba(201,168,76,0.1)}
    .panel-title{font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:600;color:var(--text)}
    .panel-sub{font-size:10px;letter-spacing:1px;color:var(--text-muted);margin-top:2px}
    .panel-body{padding:24px}

    /* ALERT */
    .alert{padding:12px 16px;margin-bottom:20px;font-size:12px;display:flex;align-items:center;gap:10px}
    .alert-success{background:rgba(74,222,128,0.08);border:1px solid rgba(74,222,128,0.3);color:var(--green)}
    .alert-error{background:rgba(248,113,113,0.08);border:1px solid rgba(248,113,113,0.3);color:var(--red)}

    /* FORM */
    .field{margin-bottom:18px}
    .field-label{font-size:10px;letter-spacing:3px;text-transform:uppercase;color:var(--text-muted);margin-bottom:8px;display:block}
    .field input{width:100%;background:var(--dark3);border:1px solid rgba(201,168,76,0.15);color:var(--text);font-family:'Montserrat',sans-serif;font-size:13px;padding:13px 16px;outline:none;transition:border-color 0.3s,box-shadow 0.3s}
    .field input::placeholder{color:rgba(122,112,96,0.6)}
    .field input:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(201,168,76,0.08)}

    .btn-gold{width:100%;background:linear-gradient(135deg,var(--gold),#a87d2a);border:none;color:var(--black);font-family:'Montserrat',sans-serif;font-size:11px;font-weight:700;letter-spacing:3px;text-transform:uppercase;padding:14px;cursor:pointer;transition:box-shadow 0.2s,transform 0.2s}
    .btn-gold:hover{box-shadow:0 6px 24px rgba(201,168,76,0.4);transform:translateY(-1px)}

    /* TABLE */
    table{width:100%;border-collapse:collapse}
    thead th{font-size:9px;letter-spacing:3px;text-transform:uppercase;color:var(--text-muted);padding:12px 20px;text-align:left;border-bottom:1px solid rgba(201,168,76,0.1);font-weight:500}
    tbody tr{border-bottom:1px solid rgba(201,168,76,0.05);transition:background 0.2s}
    tbody tr:hover{background:rgba(201,168,76,0.04)}
    tbody tr:last-child{border-bottom:none}
    td{padding:14px 20px;font-size:12px;color:var(--text-soft);vertical-align:middle}
    td.td-bold{color:var(--text);font-weight:500}

    .badge{display:inline-block;font-size:9px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;padding:3px 10px}
    .badge-green{background:rgba(74,222,128,0.1);color:var(--green);border:1px solid rgba(74,222,128,0.2)}
    .badge-gold{background:rgba(201,168,76,0.1);color:var(--gold);border:1px solid rgba(201,168,76,0.2)}
    .badge-red{background:rgba(248,113,113,0.1);color:var(--red);border:1px solid rgba(248,113,113,0.2)}

    /* HAPUS BUTTON */
    .btn-hapus{background:rgba(248,113,113,0.1);border:1px solid rgba(248,113,113,0.2);color:var(--red);font-family:'Montserrat',sans-serif;font-size:10px;font-weight:600;letter-spacing:1px;text-transform:uppercase;padding:6px 14px;cursor:pointer;transition:all 0.2s}
    .btn-hapus:hover{background:rgba(248,113,113,0.2);border-color:rgba(248,113,113,0.5)}

    /* EMPTY */
    .empty-state{display:flex;flex-direction:column;align-items:center;justify-content:center;padding:60px 24px;gap:10px;text-align:center}
    .empty-icon{font-size:44px;opacity:0.25}
    .empty-title{font-family:'Cormorant Garamond',serif;font-size:20px;color:var(--text-muted)}
    .empty-desc{font-size:11px;color:var(--text-muted);line-height:1.7}

    /* STAT MINI */
    .stat-row{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:24px}
    .stat-mini{background:var(--dark2);border:1px solid rgba(201,168,76,0.1);padding:16px;text-align:center}
    .stat-mini-val{font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:700;color:var(--gold)}
    .stat-mini-label{font-size:9px;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-top:4px}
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
    <a href="admin.php" class="nav-item"><span class="nav-icon">⬡</span> Dashboard</a>
    <a href="kasir.php" class="nav-item"><span class="nav-icon">🖥</span> Kasir</a>
    <a href="barang.php" class="nav-item active"><span class="nav-icon">◈</span> Kelola Barang</a>
    <a href="#" class="nav-item"><span class="nav-icon">◎</span> Riwayat Transaksi</a>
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
      <div class="topbar-title">Kelola Barang</div>
      <div class="topbar-breadcrumb">Admin / Barang</div>
    </div>
    <div class="topbar-right" id="clock"></div>
  </header>

  <div class="content">

    <!-- STAT MINI -->
    <?php
      $total_barang = count($barang_list);
      $stok_habis   = count(array_filter($barang_list, fn($b) => $b['stok'] == 0));
      $stok_tipis   = count(array_filter($barang_list, fn($b) => $b['stok'] > 0 && $b['stok'] <= 5));
    ?>
    <div class="stat-row">
      <div class="stat-mini">
        <div class="stat-mini-val"><?= $total_barang ?></div>
        <div class="stat-mini-label">Total Barang</div>
      </div>
      <div class="stat-mini">
        <div class="stat-mini-val" style="color:var(--gold)"><?= $stok_tipis ?></div>
        <div class="stat-mini-label">Stok Tipis</div>
      </div>
      <div class="stat-mini">
        <div class="stat-mini-val" style="color:var(--red)"><?= $stok_habis ?></div>
        <div class="stat-mini-label">Stok Habis</div>
      </div>
    </div>

    <div class="page-grid">

      <!-- FORM TAMBAH BARANG -->
      <div class="panel" style="align-self:start">
        <div class="panel-head">
          <div>
            <div class="panel-title">Tambah Barang</div>
            <div class="panel-sub">Input produk baru</div>
          </div>
        </div>
        <div class="panel-body">
          <?php if ($sukses): ?>
          <div class="alert alert-success">✅ <?= htmlspecialchars($sukses) ?></div>
          <?php endif; ?>
          <?php if ($error): ?>
          <div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div>
          <?php endif; ?>

          <form method="POST" action="simpan_barang.php">
            <div class="field">
              <label class="field-label">Nama Barang</label>
              <input type="text" name="nama_barang" placeholder="Contoh: Tas Kulit Premium" required/>
            </div>
            <div class="field">
              <label class="field-label">Harga (Rp)</label>
              <input type="number" name="harga" placeholder="Contoh: 250000" min="0" required/>
            </div>
            <div class="field">
              <label class="field-label">Stok</label>
              <input type="number" name="stok" placeholder="Contoh: 10" min="0" required/>
            </div>
            <button type="submit" class="btn-gold">+ Simpan Barang</button>
          </form>
        </div>
      </div>

      <!-- DAFTAR BARANG -->
      <div class="panel">
        <div class="panel-head">
          <div>
            <div class="panel-title">Daftar Barang</div>
            <div class="panel-sub"><?= $total_barang ?> barang terdaftar</div>
          </div>
        </div>

        <?php if (empty($barang_list)): ?>
        <div class="empty-state">
          <div class="empty-icon">📦</div>
          <div class="empty-title">Belum Ada Barang</div>
          <div class="empty-desc">Tambahkan barang pertama menggunakan form di samping.</div>
        </div>
        <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Nama Barang</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($barang_list as $i => $b): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td class="td-bold"><?= htmlspecialchars($b['nama_barang']) ?></td>
              <td style="color:var(--gold)"><?= rp($b['harga']) ?></td>
              <td class="td-bold"><?= $b['stok'] ?></td>
              <td>
                <?php
                  if ($b['stok'] == 0)     echo '<span class="badge badge-red">Habis</span>';
                  elseif ($b['stok'] <= 5) echo '<span class="badge badge-gold">Tipis</span>';
                  else                     echo '<span class="badge badge-green">Tersedia</span>';
                ?>
              </td>
              <td>
                <form method="POST" action="hapus_barang.php"
                  onsubmit="return confirm('Hapus barang \'<?= htmlspecialchars($b['nama_barang']) ?>\'?')">
                  <input type="hidden" name="id" value="<?= $b['id'] ?>"/>
                  <button type="submit" class="btn-hapus">🗑 Hapus</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </div>

    </div>
  </div>
</main>

<script>
  function updateClock() {
    document.getElementById('clock').textContent =
      new Date().toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit',second:'2-digit'});
  }
  updateClock(); setInterval(updateClock, 1000);
</script>
</body>
</html>