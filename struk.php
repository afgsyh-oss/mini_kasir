<?php
// =============================================
// FILE: struk.php
// =============================================
session_start();
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['struk'])) {
    header("Location: kasir.php");
    exit;
}

$s = $_SESSION['struk'];
unset($_SESSION['struk']); // Hapus setelah ditampilkan

function rp($n) { return 'Rp ' . number_format($n, 0, ',', '.'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Struk — LUXORA</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <style>
    :root {
      --gold:#C9A84C;--black:#080808;--dark:#0f0f0f;--dark2:#161616;
      --text:#e8e0d0;--text-muted:#6a6050;--green:#4ade80;
    }
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    body{background:var(--black);color:var(--text);font-family:'Montserrat',sans-serif;
      min-height:100vh;display:flex;align-items:center;justify-content:center;padding:40px 20px}

    .wrapper { width: 100%; max-width: 480px; }

    .success-header { text-align:center; margin-bottom:32px; }
    .success-icon { font-size:56px; margin-bottom:12px; }
    .success-title { font-family:'Cormorant Garamond',serif; font-size:36px; font-weight:700; color:var(--green); }
    .success-sub { font-size:11px; letter-spacing:2px; text-transform:uppercase; color:var(--text-muted); margin-top:6px; }

    /* STRUK */
    .struk {
      background: #fafafa; color: #111;
      padding: 32px 28px; margin-bottom: 24px;
      font-family: 'Courier New', monospace; font-size: 13px; line-height: 2;
      box-shadow: 0 0 40px rgba(0,0,0,0.5);
      position: relative;
    }
    .struk::before, .struk::after {
      content: '';
      position: absolute; left: 0; right: 0; height: 12px;
      background: radial-gradient(circle at 12px 50%, var(--black) 8px, transparent 9px);
      background-size: 24px 12px;
    }
    .struk::before { top: -10px; }
    .struk::after  { bottom: -10px; transform: scaleY(-1); }

    .struk-brand { text-align:center; margin-bottom:16px; }
    .struk-logo { font-family:'Cormorant Garamond',serif; font-size:26px; font-weight:700; letter-spacing:4px; color:#111; }
    .struk-tagline { font-size:10px; color:#888; letter-spacing:2px; text-transform:uppercase; }
    .struk-line { border:none; border-top:1px dashed #ccc; margin:12px 0; }
    .struk-row { display:flex; justify-content:space-between; }
    .struk-row.bold { font-weight:bold; font-size:14px; }
    .struk-row.total { font-size:15px; font-weight:bold; border-top:2px solid #111; padding-top:8px; margin-top:4px; }
    .struk-row.kembalian { color:#16a34a; font-weight:bold; }
    .struk-label { color:#555; }
    .struk-footer { text-align:center; margin-top:16px; font-size:11px; color:#888; line-height:1.8; }
    .struk-diskon { color:#c97a00; }

    /* BUTTONS */
    .btn-group { display:flex; gap:12px; }
    .btn-gold {
      flex:1; background:linear-gradient(135deg,var(--gold),#a87d2a); border:none;
      color:var(--black); font-family:'Montserrat',sans-serif;
      font-size:11px; font-weight:700; letter-spacing:2px; text-transform:uppercase;
      padding:14px; cursor:pointer; text-decoration:none; text-align:center;
      transition:box-shadow 0.2s,transform 0.2s;
    }
    .btn-gold:hover { box-shadow:0 6px 24px rgba(201,168,76,0.4); transform:translateY(-1px); }
    .btn-outline {
      flex:1; background:transparent; border:1px solid rgba(201,168,76,0.3);
      color:var(--gold); font-family:'Montserrat',sans-serif;
      font-size:11px; font-weight:600; letter-spacing:2px; text-transform:uppercase;
      padding:14px; cursor:pointer; text-decoration:none; text-align:center;
      transition:all 0.2s;
    }
    .btn-outline:hover { border-color:var(--gold); background:rgba(201,168,76,0.06); }
  </style>
</head>
<body>
<div class="wrapper">
  <div class="success-header">
    <div class="success-icon">✅</div>
    <div class="success-title">Transaksi Berhasil!</div>
    <div class="success-sub">Pembayaran telah diproses</div>
  </div>

  <!-- STRUK -->
  <div class="struk" id="struk">
    <div class="struk-brand">
      <div class="struk-logo">♛ LUXORA</div>
      <div class="struk-tagline">Premium Store</div>
    </div>
    <hr class="struk-line">
    <div class="struk-row"><span class="struk-label">No. Struk</span><span>#<?= str_pad($s['id'], 5, '0', STR_PAD_LEFT) ?></span></div>
    <div class="struk-row"><span class="struk-label">Kasir</span><span><?= htmlspecialchars($s['kasir']) ?></span></div>
    <div class="struk-row"><span class="struk-label">Waktu</span><span><?= $s['waktu'] ?></span></div>
    <hr class="struk-line">
    <div class="struk-row bold"><span><?= htmlspecialchars($s['nama_barang']) ?></span></div>
    <div class="struk-row"><span class="struk-label"><?= $s['jumlah'] ?> x <?= rp($s['harga']) ?></span><span><?= rp($s['subtotal']) ?></span></div>
    <?php if ($s['diskon'] > 0): ?>
    <div class="struk-row struk-diskon"><span class="struk-label">Diskon <?= $s['diskon'] ?>%</span><span>- <?= rp($s['subtotal'] * $s['diskon'] / 100) ?></span></div>
    <?php endif; ?>
    <div class="struk-row total"><span>TOTAL</span><span><?= rp($s['total']) ?></span></div>
    <div class="struk-row"><span class="struk-label">Bayar</span><span><?= rp($s['bayar']) ?></span></div>
    <div class="struk-row kembalian"><span>Kembalian</span><span><?= rp($s['kembalian']) ?></span></div>
    <hr class="struk-line">
    <div class="struk-footer">
      Terima kasih telah berbelanja di LUXORA<br>
      Barang yang sudah dibeli tidak dapat dikembalikan<br>
      ★★★★★
    </div>
  </div>

  <div class="btn-group">
    <button onclick="window.print()" class="btn-gold">🖨 Cetak Struk</button>
    <a href="kasir.php" class="btn-outline">↩ Transaksi Baru</a>
  </div>
</div>
</body>
</html>