<?php
// =============================================
// FILE: kasir.php
// =============================================
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

require "koneksi.php";

// Ambil daftar barang untuk dropdown
$barang_list = [];
$r = @mysqli_query($koneksi, "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang ASC");
if ($r) {
    while ($row = mysqli_fetch_assoc($r)) {
        $barang_list[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kasir — LUXORA</title>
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
      display: flex; align-items: center; padding: 0 36px;
      position: sticky; top: 0; z-index: 50; backdrop-filter: blur(12px);
    }
    .topbar-title { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 600; color: var(--text); }
    .topbar-breadcrumb { font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: var(--text-muted); margin-top: 2px; }
    .topbar-right { margin-left: auto; font-size: 11px; color: var(--text-muted); letter-spacing: 1px; }

    .content { padding: 36px; flex: 1; }

    /* LAYOUT */
    .kasir-grid { display: grid; grid-template-columns: 1fr 380px; gap: 24px; }

    /* PANEL */
    .panel { background: var(--dark2); border: 1px solid rgba(201,168,76,0.1); }
    .panel-head {
      display: flex; align-items: center; justify-content: space-between;
      padding: 20px 24px; border-bottom: 1px solid rgba(201,168,76,0.1);
    }
    .panel-title { font-family: 'Cormorant Garamond', serif; font-size: 20px; font-weight: 600; color: var(--text); }
    .panel-sub { font-size: 10px; letter-spacing: 1px; color: var(--text-muted); margin-top: 2px; }
    .panel-body { padding: 24px; }

    /* FORM */
    .field { margin-bottom: 20px; }
    .field-label {
      font-size: 10px; letter-spacing: 3px; text-transform: uppercase;
      color: var(--text-muted); margin-bottom: 8px; display: block;
    }
    .field select, .field input {
      width: 100%; background: var(--dark3);
      border: 1px solid rgba(201,168,76,0.15);
      color: var(--text); font-family: 'Montserrat', sans-serif; font-size: 13px;
      padding: 13px 16px; outline: none;
      transition: border-color 0.3s, box-shadow 0.3s;
      appearance: none;
    }
    .field select { cursor: pointer; }
    .field select option { background: var(--dark3); }
    .field input::placeholder { color: rgba(122,112,96,0.6); }
    .field input:focus, .field select:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(201,168,76,0.08);
    }
    .field input[readonly] {
      background: var(--dark4); color: var(--gold);
      border-color: rgba(201,168,76,0.2); cursor: not-allowed;
    }

    /* DISKON BADGE */
    .diskon-badge {
      display: inline-flex; align-items: center; gap: 6px;
      background: rgba(201,168,76,0.1); border: 1px solid rgba(201,168,76,0.25);
      color: var(--gold); font-size: 10px; font-weight: 700;
      letter-spacing: 2px; text-transform: uppercase;
      padding: 6px 14px; margin-bottom: 16px;
    }

    /* SUMMARY BOX */
    .summary-box {
      background: var(--dark3);
      border: 1px solid rgba(201,168,76,0.15);
      padding: 20px; margin-bottom: 20px;
    }
    .summary-row {
      display: flex; justify-content: space-between; align-items: center;
      padding: 8px 0; border-bottom: 1px solid rgba(201,168,76,0.07);
      font-size: 12px;
    }
    .summary-row:last-child { border-bottom: none; }
    .summary-label { color: var(--text-muted); }
    .summary-value { color: var(--text); font-weight: 500; }
    .summary-row.total { padding-top: 14px; margin-top: 4px; border-top: 1px solid rgba(201,168,76,0.2); border-bottom: none; }
    .summary-row.total .summary-label { font-size: 13px; font-weight: 600; color: var(--text); }
    .summary-row.total .summary-value { font-family: 'Cormorant Garamond', serif; font-size: 28px; font-weight: 700; color: var(--gold); }

    /* KEMBALIAN */
    .kembalian-box {
      padding: 16px 20px; margin-bottom: 20px;
      display: flex; justify-content: space-between; align-items: center;
      border: 1px solid rgba(74,222,128,0.25);
      background: rgba(74,222,128,0.06);
    }
    .kembalian-box.kurang {
      border-color: rgba(248,113,113,0.25);
      background: rgba(248,113,113,0.06);
    }
    .kembalian-label { font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: var(--text-muted); }
    .kembalian-value { font-family: 'Cormorant Garamond', serif; font-size: 26px; font-weight: 700; color: var(--green); }
    .kembalian-box.kurang .kembalian-value { color: var(--red); }

    /* ALERT */
    .alert {
      padding: 12px 16px; margin-bottom: 20px;
      font-size: 12px; display: flex; align-items: center; gap: 10px;
    }
    .alert-error { background: rgba(248,113,113,0.08); border: 1px solid rgba(248,113,113,0.3); color: var(--red); }
    .alert-success { background: rgba(74,222,128,0.08); border: 1px solid rgba(74,222,128,0.3); color: var(--green); }

    /* BUTTONS */
    .btn-gold {
      width: 100%; background: linear-gradient(135deg, var(--gold), #a87d2a);
      border: none; color: var(--black); font-family: 'Montserrat', sans-serif;
      font-size: 11px; font-weight: 700; letter-spacing: 3px; text-transform: uppercase;
      padding: 16px; cursor: pointer; transition: box-shadow 0.2s, transform 0.2s;
    }
    .btn-gold:hover { box-shadow: 0 6px 24px rgba(201,168,76,0.4); transform: translateY(-1px); }
    .btn-outline {
      width: 100%; background: transparent; border: 1px solid rgba(201,168,76,0.3);
      color: var(--gold); font-family: 'Montserrat', sans-serif;
      font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase;
      padding: 12px; cursor: pointer; transition: all 0.2s; margin-top: 10px;
    }
    .btn-outline:hover { border-color: var(--gold); background: rgba(201,168,76,0.06); }

    /* DIVIDER */
    .gold-divider { height: 1px; background: linear-gradient(to right, transparent, rgba(201,168,76,0.3), transparent); margin: 20px 0; }

    /* STRUK */
    .struk-area { display: none; }
    .struk-area.show { display: block; }
    .struk {
      background: #fff; color: #111;
      padding: 24px; font-family: 'Courier New', monospace;
      font-size: 12px; line-height: 1.8; border: 1px solid rgba(201,168,76,0.2);
    }
    .struk-title { text-align: center; font-size: 16px; font-weight: bold; margin-bottom: 4px; }
    .struk-sub { text-align: center; font-size: 11px; color: #666; margin-bottom: 12px; }
    .struk-line { border-top: 1px dashed #ccc; margin: 8px 0; }
    .struk-row { display: flex; justify-content: space-between; }
    .struk-total { font-weight: bold; font-size: 14px; }
    .struk-footer { text-align: center; margin-top: 12px; font-size: 11px; color: #666; }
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
    <a href="kasir.php" class="nav-item active"><span class="nav-icon">🖥</span> Kasir</a>
    <a href="barang.php" class="nav-item"><span class="nav-icon">◈</span> Kelola Barang</a>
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
      <div class="topbar-title">Kasir</div>
      <div class="topbar-breadcrumb">Admin / Transaksi</div>
    </div>
    <div class="topbar-right" id="clock"></div>
  </header>

  <div class="content">
    <div class="kasir-grid">

      <!-- FORM KASIR -->
      <div class="panel">
        <div class="panel-head">
          <div>
            <div class="panel-title">Form Transaksi</div>
            <div class="panel-sub">Input data penjualan</div>
          </div>
        </div>
        <div class="panel-body">

          <form method="POST" action="transaksi.php" id="formKasir" onsubmit="return validasiForm()">

            <!-- PILIH BARANG -->
            <div class="field">
              <label class="field-label">Pilih Barang</label>
              <select name="barang_id" id="barang_id" onchange="updateHarga()">
                <option value="">— Pilih barang —</option>
                <?php foreach ($barang_list as $b): ?>
                <option value="<?= $b['id'] ?>"
                  data-harga="<?= $b['harga'] ?>"
                  data-nama="<?= htmlspecialchars($b['nama_barang'] ?? $b['nama'] ?? '') ?>"
                  data-stok="<?= $b['stok'] ?>">
                  <?= htmlspecialchars($b['nama_barang'] ?? $b['nama'] ?? '') ?>
                  — Stok: <?= $b['stok'] ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- JUMLAH -->
            <div class="field">
              <label class="field-label">Jumlah</label>
              <input type="number" name="jumlah" id="jumlah" placeholder="1" min="1" value="1" oninput="hitungSemua()"/>
            </div>

            <!-- HARGA SATUAN (readonly) -->
            <div class="field">
              <label class="field-label">Harga Satuan</label>
              <input type="text" id="harga_display" readonly placeholder="Pilih barang dulu"/>
              <input type="hidden" name="harga" id="harga_hidden"/>
            </div>

            <div class="gold-divider"></div>

            <!-- DISKON OTOMATIS -->
            <div id="diskon_info" style="display:none">
              <div class="diskon-badge">🎁 Diskon Otomatis Aktif</div>
            </div>

            <!-- DISKON % -->
            <div class="field">
              <label class="field-label">Diskon (%)</label>
              <input type="number" name="diskon" id="diskon" placeholder="0" min="0" max="100" value="0" oninput="hitungSemua()"/>
            </div>

            <!-- BAYAR -->
            <div class="field">
              <label class="field-label">Uang Bayar (Rp)</label>
              <input type="number" name="bayar" id="bayar" placeholder="Masukkan nominal bayar" min="0" oninput="hitungKembalian()"/>
            </div>

            <div id="alert_box" style="display:none" class="alert alert-error">
              ⚠ <span id="alert_msg"></span>
            </div>

            <button type="submit" class="btn-gold">⚡ Proses Transaksi</button>
            <button type="button" class="btn-outline" onclick="resetForm()">↺ Reset</button>
          </form>
        </div>
      </div>

      <!-- RINGKASAN -->
      <div style="display:flex; flex-direction:column; gap:20px;">

        <div class="panel">
          <div class="panel-head">
            <div>
              <div class="panel-title">Ringkasan</div>
              <div class="panel-sub">Detail transaksi</div>
            </div>
          </div>
          <div class="panel-body">
            <div class="summary-box">
              <div class="summary-row">
                <span class="summary-label">Barang</span>
                <span class="summary-value" id="sum_barang">—</span>
              </div>
              <div class="summary-row">
                <span class="summary-label">Harga Satuan</span>
                <span class="summary-value" id="sum_harga">—</span>
              </div>
              <div class="summary-row">
                <span class="summary-label">Jumlah</span>
                <span class="summary-value" id="sum_jumlah">—</span>
              </div>
              <div class="summary-row">
                <span class="summary-label">Subtotal</span>
                <span class="summary-value" id="sum_subtotal">—</span>
              </div>
              <div class="summary-row">
                <span class="summary-label">Diskon</span>
                <span class="summary-value" style="color:var(--gold)" id="sum_diskon">0%</span>
              </div>
              <div class="summary-row total">
                <span class="summary-label">TOTAL</span>
                <span class="summary-value" id="sum_total">Rp 0</span>
              </div>
            </div>

            <!-- KEMBALIAN -->
            <div class="kembalian-box" id="kembalian_box">
              <div>
                <div class="kembalian-label">Kembalian</div>
              </div>
              <div class="kembalian-value" id="kembalian_value">Rp 0</div>
            </div>

            <!-- INFO DISKON OTOMATIS -->
            <div style="background:var(--dark3);border:1px solid rgba(201,168,76,0.1);padding:16px;font-size:11px;color:var(--text-muted);line-height:1.8;">
              <div style="color:var(--gold);font-weight:600;letter-spacing:1px;margin-bottom:6px;">🎁 DISKON OTOMATIS</div>
              <div>• Belanja ≥ Rp 500.000 → <span style="color:var(--gold)">Diskon 5%</span></div>
              <div>• Belanja ≥ Rp 1.000.000 → <span style="color:var(--gold)">Diskon 10%</span></div>
              <div>• Belanja ≥ Rp 2.000.000 → <span style="color:var(--gold)">Diskon 15%</span></div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</main>

<script>
  // Jam
  function updateClock() {
    document.getElementById('clock').textContent =
      new Date().toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit',second:'2-digit'});
  }
  updateClock(); setInterval(updateClock, 1000);

  function formatRupiah(angka) {
    return 'Rp ' + Math.abs(angka).toLocaleString('id-ID');
  }

  function updateHarga() {
    const sel = document.getElementById('barang_id');
    const opt = sel.options[sel.selectedIndex];
    const harga = opt.dataset.harga || 0;
    const nama  = opt.dataset.nama  || '—';

    document.getElementById('harga_hidden').value  = harga;
    document.getElementById('harga_display').value = harga > 0 ? formatRupiah(harga) : '';
    document.getElementById('sum_barang').textContent = nama || '—';
    document.getElementById('sum_harga').textContent  = harga > 0 ? formatRupiah(harga) : '—';

    hitungSemua();
  }

  function hitungSemua() {
    const harga   = parseFloat(document.getElementById('harga_hidden').value) || 0;
    const jumlah  = parseFloat(document.getElementById('jumlah').value) || 1;
    const subtotal = harga * jumlah;

    // Diskon otomatis berdasarkan subtotal
    let diskonOto = 0;
    if (subtotal >= 2000000)      diskonOto = 15;
    else if (subtotal >= 1000000) diskonOto = 10;
    else if (subtotal >= 500000)  diskonOto = 5;

    // Tampilkan badge diskon otomatis
    const diskonInfo = document.getElementById('diskon_info');
    if (diskonOto > 0) {
      diskonInfo.style.display = 'block';
      document.getElementById('diskon').value = diskonOto;
    } else {
      diskonInfo.style.display = 'none';
    }

    const diskon  = parseFloat(document.getElementById('diskon').value) || 0;
    const potongan = subtotal * (diskon / 100);
    const total   = subtotal - potongan;

    document.getElementById('sum_jumlah').textContent  = jumlah + ' pcs';
    document.getElementById('sum_subtotal').textContent = formatRupiah(subtotal);
    document.getElementById('sum_diskon').textContent  = diskon + '% (-' + formatRupiah(potongan) + ')';
    document.getElementById('sum_total').textContent   = formatRupiah(total);

    hitungKembalian();
  }

  function hitungKembalian() {
    const harga   = parseFloat(document.getElementById('harga_hidden').value) || 0;
    const jumlah  = parseFloat(document.getElementById('jumlah').value) || 1;
    const diskon  = parseFloat(document.getElementById('diskon').value) || 0;
    const bayar   = parseFloat(document.getElementById('bayar').value) || 0;
    const subtotal = harga * jumlah;
    const total   = subtotal - (subtotal * diskon / 100);
    const kembalian = bayar - total;

    const box = document.getElementById('kembalian_box');
    const val = document.getElementById('kembalian_value');
    const alert_box = document.getElementById('alert_box');

    if (bayar > 0 && kembalian < 0) {
      box.classList.add('kurang');
      val.textContent = '- ' + formatRupiah(Math.abs(kembalian));
      alert_box.style.display = 'flex';
      document.getElementById('alert_msg').textContent =
        'Uang bayar kurang ' + formatRupiah(Math.abs(kembalian)) + '!';
    } else {
      box.classList.remove('kurang');
      val.textContent = kembalian >= 0 ? formatRupiah(kembalian) : 'Rp 0';
      alert_box.style.display = 'none';
    }
  }

  function validasiForm() {
    const barang = document.getElementById('barang_id').value;
    const harga  = parseFloat(document.getElementById('harga_hidden').value) || 0;
    const jumlah = parseFloat(document.getElementById('jumlah').value) || 0;
    const diskon = parseFloat(document.getElementById('diskon').value) || 0;
    const bayar  = parseFloat(document.getElementById('bayar').value) || 0;
    const total  = (harga * jumlah) - (harga * jumlah * diskon / 100);

    const alert_box = document.getElementById('alert_box');
    const alert_msg = document.getElementById('alert_msg');

    if (!barang) {
      alert_box.style.display = 'flex';
      alert_msg.textContent = 'Pilih barang terlebih dahulu!';
      return false;
    }
    if (jumlah < 1) {
      alert_box.style.display = 'flex';
      alert_msg.textContent = 'Jumlah minimal 1!';
      return false;
    }
    if (bayar <= 0) {
      alert_box.style.display = 'flex';
      alert_msg.textContent = 'Masukkan jumlah uang bayar!';
      return false;
    }
    if (bayar < total) {
      alert_box.style.display = 'flex';
      alert_msg.textContent = 'Uang bayar kurang Rp ' + (total - bayar).toLocaleString('id-ID') + '! Transaksi tidak bisa diproses.';
      return false;
    }

    return true;
  }

  function resetForm() {
    document.getElementById('formKasir').reset();
    document.getElementById('harga_hidden').value = '';
    document.getElementById('harga_display').value = '';
    document.getElementById('sum_barang').textContent = '—';
    document.getElementById('sum_harga').textContent = '—';
    document.getElementById('sum_jumlah').textContent = '—';
    document.getElementById('sum_subtotal').textContent = '—';
    document.getElementById('sum_diskon').textContent = '0%';
    document.getElementById('sum_total').textContent = 'Rp 0';
    document.getElementById('kembalian_value').textContent = 'Rp 0';
    document.getElementById('kembalian_box').classList.remove('kurang');
    document.getElementById('alert_box').style.display = 'none';
    document.getElementById('diskon_info').style.display = 'none';
  }
</script>
</body>
</html>