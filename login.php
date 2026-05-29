<?php
// =============================================
// FILE: login.php
// =============================================
session_start();

// Jika sudah login, langsung redirect ke admin
if (isset($_SESSION['admin_id'])) {
    header("Location: admin.php");
    exit;
}

// Ambil pesan error dari proses_login.php jika ada
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login — LUXORA Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <style>
    :root {
      --gold:#C9A84C;--gold-light:#E8C96B;--gold-dim:#8a6f2e;
      --black:#0A0A0A;--dark:#111111;--dark2:#1a1a1a;
      --text:#e8e0d0;--text-muted:#7a7060;
    }
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    body{min-height:100vh;background:var(--black);font-family:'Montserrat',sans-serif;
      display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative}
    .bg-grid{position:fixed;inset:0;z-index:0;
      background-image:linear-gradient(rgba(201,168,76,0.04) 1px,transparent 1px),
        linear-gradient(90deg,rgba(201,168,76,0.04) 1px,transparent 1px);
      background-size:60px 60px;animation:gridShift 20s linear infinite}
    @keyframes gridShift{0%{background-position:0 0}100%{background-position:60px 60px}}
    .bg-glow{position:fixed;z-index:0;border-radius:50%;filter:blur(120px);pointer-events:none}
    .bg-glow-1{width:600px;height:600px;background:radial-gradient(circle,rgba(201,168,76,0.12) 0%,transparent 70%);top:-200px;right:-200px;animation:floatGlow 8s ease-in-out infinite}
    .bg-glow-2{width:400px;height:400px;background:radial-gradient(circle,rgba(201,168,76,0.08) 0%,transparent 70%);bottom:-100px;left:-100px;animation:floatGlow 10s ease-in-out infinite reverse}
    @keyframes floatGlow{0%,100%{transform:translate(0,0)}50%{transform:translate(-20px,20px)}}
    .wrapper{position:relative;z-index:1;display:flex;width:900px;min-height:560px;
      border:1px solid rgba(201,168,76,0.2);box-shadow:0 0 80px rgba(0,0,0,0.8);
      animation:wrapperIn 0.9s cubic-bezier(0.22,1,0.36,1) both}
    @keyframes wrapperIn{from{opacity:0;transform:translateY(40px) scale(0.97)}to{opacity:1;transform:translateY(0) scale(1)}}
    .panel-brand{width:45%;background:linear-gradient(160deg,#1a1505 0%,#0d0d0d 60%,#0a0e05 100%);
      padding:60px 50px;display:flex;flex-direction:column;justify-content:space-between;
      position:relative;overflow:hidden}
    .panel-brand::after{content:'';position:absolute;right:0;top:0;bottom:0;width:1px;
      background:linear-gradient(to bottom,transparent,var(--gold),transparent);opacity:0.4}
    .brand-crown{font-size:48px;line-height:1;margin-bottom:16px;filter:drop-shadow(0 0 12px rgba(201,168,76,0.5))}
    .brand-name{font-family:'Cormorant Garamond',serif;font-size:52px;font-weight:700;color:var(--gold);
      letter-spacing:6px;text-transform:uppercase;line-height:1}
    .brand-tagline{font-size:10px;letter-spacing:4px;text-transform:uppercase;color:var(--text-muted);margin-top:8px}
    .brand-divider{width:60px;height:1px;background:linear-gradient(to right,var(--gold),transparent);margin:40px 0}
    .brand-desc{font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:300;
      color:rgba(232,224,208,0.7);line-height:1.6;font-style:italic}
    .brand-stats{display:flex;gap:30px;margin-top:50px}
    .stat-num{font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:700;color:var(--gold)}
    .stat-label{font-size:9px;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-top:2px}
    .panel-form{flex:1;background:var(--dark);padding:60px 50px;display:flex;flex-direction:column;justify-content:center}
    .form-eyebrow{font-size:10px;letter-spacing:4px;text-transform:uppercase;color:var(--gold);margin-bottom:10px}
    .form-title{font-family:'Cormorant Garamond',serif;font-size:38px;font-weight:600;color:var(--text);line-height:1.1}
    .form-subtitle{font-size:12px;color:var(--text-muted);margin-top:8px;line-height:1.6;margin-bottom:32px}
    .error-box{background:rgba(248,113,113,0.08);border:1px solid rgba(248,113,113,0.3);
      color:#f87171;font-size:12px;padding:12px 16px;margin-bottom:20px;
      display:flex;align-items:center;gap:10px;animation:shake 0.4s ease}
    @keyframes shake{0%,100%{transform:translateX(0)}20%{transform:translateX(-8px)}40%{transform:translateX(8px)}60%{transform:translateX(-4px)}80%{transform:translateX(4px)}}
    .field{margin-bottom:20px}
    .field-label{font-size:10px;letter-spacing:3px;text-transform:uppercase;color:var(--text-muted);margin-bottom:8px;display:block}
    .field-wrap{position:relative}
    .field-icon{position:absolute;left:16px;top:50%;transform:translateY(-50%);color:var(--gold-dim);font-size:16px;pointer-events:none}
    .field input{width:100%;background:var(--dark2);border:1px solid rgba(201,168,76,0.15);
      color:var(--text);font-family:'Montserrat',sans-serif;font-size:13px;
      padding:14px 16px 14px 44px;outline:none;
      transition:border-color 0.3s,box-shadow 0.3s,background 0.3s}
    .field input::placeholder{color:rgba(122,112,96,0.6)}
    .field input:focus{border-color:var(--gold);background:rgba(201,168,76,0.05);
      box-shadow:0 0 0 3px rgba(201,168,76,0.08),0 0 20px rgba(201,168,76,0.1)}
    .btn-login{width:100%;background:linear-gradient(135deg,var(--gold) 0%,#a87d2a 50%,var(--gold) 100%);
      background-size:200% 200%;border:none;color:var(--black);font-family:'Montserrat',sans-serif;
      font-size:11px;font-weight:600;letter-spacing:4px;text-transform:uppercase;padding:16px;
      cursor:pointer;margin-top:10px;position:relative;overflow:hidden;
      transition:background-position 0.5s,box-shadow 0.3s,transform 0.2s}
    .btn-login::before{content:'';position:absolute;inset:0;
      background:linear-gradient(to right,transparent,rgba(255,255,255,0.15),transparent);
      transform:translateX(-100%);transition:transform 0.6s}
    .btn-login:hover::before{transform:translateX(100%)}
    .btn-login:hover{background-position:right center;box-shadow:0 8px 30px rgba(201,168,76,0.4);transform:translateY(-1px)}
    .security-badge{display:flex;align-items:center;gap:8px;margin-top:30px;padding-top:24px;
      border-top:1px solid rgba(201,168,76,0.1);font-size:10px;color:var(--text-muted);letter-spacing:1px}
    .security-dot{width:6px;height:6px;border-radius:50%;background:#4ade80;
      box-shadow:0 0 6px #4ade80;animation:blink 2s ease-in-out infinite}
    @keyframes blink{0%,100%{opacity:1}50%{opacity:0.4}}
  </style>
</head>
<body>
  <div class="bg-grid"></div>
  <div class="bg-glow bg-glow-1"></div>
  <div class="bg-glow bg-glow-2"></div>
  <div class="wrapper">
    <div class="panel-brand">
      <div>
        <div class="brand-crown">♛</div>
        <div class="brand-name">LUXORA</div>
        <div class="brand-tagline">Premium Store Management</div>
        <div class="brand-divider"></div>
        <div class="brand-desc">"Where excellence meets precision in every transaction."</div>
      </div>
      <div class="brand-stats">
        <div><div class="stat-num">12K+</div><div class="stat-label">Produk</div></div>
        <div><div class="stat-num">98%</div><div class="stat-label">Kepuasan</div></div>
        <div><div class="stat-num">5★</div><div class="stat-label">Rating</div></div>
      </div>
    </div>
    <div class="panel-form">
      <div class="form-eyebrow">✦ Portal Admin</div>
      <div class="form-title">Selamat<br>Datang Kembali</div>
      <div class="form-subtitle">Masuk ke dashboard pengelolaan toko Anda</div>

      <?php if ($error): ?>
      <div class="error-box">⚠ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="proses_login.php">
        <div class="field">
          <label class="field-label">Username</label>
          <div class="field-wrap">
            <span class="field-icon">⊕</span>
            <input type="text" name="username" placeholder="Masukkan username"
              value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" autocomplete="off" required/>
          </div>
        </div>
        <div class="field">
          <label class="field-label">Password</label>
          <div class="field-wrap">
            <span class="field-icon">◈</span>
            <input type="password" name="password" placeholder="••••••••••••" required/>
          </div>
        </div>
        <button type="submit" class="btn-login">Masuk ke Dashboard</button>
      </form>
      <div class="security-badge">
        <div class="security-dot"></div>
        Koneksi aman · Password terenkripsi bcrypt
      </div>
    </div>
  </div>
</body>
</html>