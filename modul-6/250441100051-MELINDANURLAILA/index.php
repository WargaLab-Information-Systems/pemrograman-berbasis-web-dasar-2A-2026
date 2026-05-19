<?php
session_start();
include 'koneksi.php';

$error_login      = '';
$error_register   = '';
$success_register = '';
$error_tambah     = '';
$success_tambah   = '';

define('ADMIN_SECRET_CODE', 'AURELIA-ADMIN-2026');

if (isset($_POST['register'])) {
    $nama       = htmlspecialchars($_POST['nama']);
    $username   = htmlspecialchars($_POST['username']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $kode_akses = trim($_POST['kode_akses'] ?? '');
    $role       = ($kode_akses === ADMIN_SECRET_CODE) ? 'admin' : 'user';

    if ($kode_akses !== '' && $kode_akses !== ADMIN_SECRET_CODE) {
        $error_register = 'Kode akses tidak valid.';
    } else {
        $cek = $conn->prepare("SELECT id FROM users WHERE username=?");
        $cek->bind_param("s", $username);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            $error_register = 'Username sudah digunakan.';
        } else {
            $q = $conn->prepare("INSERT INTO users(nama,username,password,role) VALUES(?,?,?,?)");
            $q->bind_param("ssss", $nama, $username, $password, $role);
            $q->execute();
            $success_register = 'Akun berhasil dibuat! Silakan login.';
        }
    }
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $q = $conn->prepare("SELECT * FROM users WHERE username=?");
    $q->bind_param("s", $username);
    $q->execute();
    $res = $q->get_result();
    if ($res->num_rows > 0) {
        $d = $res->fetch_assoc();
        if (password_verify($password, $d['password'])) {
            $_SESSION['login']   = true;
            $_SESSION['nama']    = $d['nama'];
            $_SESSION['role']    = $d['role'];
            $_SESSION['user_id'] = $d['id'];
        } else {
            $error_login = 'Password salah.';
        }
    } else {
        $error_login = 'Username tidak ditemukan.';
    }
}

if (isset($_POST['tambah']) && isset($_SESSION['login'])) {
    $nama_tamu = htmlspecialchars($_POST['nama_tamu']);
    $kamar     = htmlspecialchars($_POST['tipe_kamar']);
    $checkin   = $_POST['checkin'];
    $checkout  = $_POST['checkout'];
    $jumlah    = (int)$_POST['jumlah'];
    $metode    = htmlspecialchars($_POST['metode_bayar']);
    $status    = ($_SESSION['role'] === 'admin') ? $_POST['status'] : 'Pending';
    $user_id   = $_SESSION['user_id'];

    $harga = ['Standard Room' => 650000, 'Deluxe Room' => 1100000, 'Suite Room' => 2800000];
    $kap = ['Standard Room' => 2, 'Deluxe Room' => 3, 'Suite Room' => 4];
    $max = $kap[$kamar] ?? 10;

    $ci_date = new DateTime($checkin);
    $co_date = new DateTime($checkout);
    $malam   = max(1, $ci_date->diff($co_date)->days);

    $total_harga = ($harga[$kamar] ?? 0) * $malam;

    if ($jumlah < 1)
        $error_tambah = 'Jumlah tamu minimal 1 orang.';
    elseif ($jumlah > $max)
        $error_tambah = "$kamar hanya dapat menampung maksimal $max tamu.";
    elseif ($checkout <= $checkin)
        $error_tambah = 'Check Out harus setelah Check In.';

    if (!$error_tambah) {
        $q = $conn->prepare("INSERT INTO reservasi(nama_tamu,tipe_kamar,checkin,checkout,jumlah_tamu,status_reservasi,metode_bayar,user_id,total_harga) VALUES(?,?,?,?,?,?,?,?,?)");
        $q->bind_param("ssssissii", $nama_tamu, $kamar, $checkin, $checkout, $jumlah, $status, $metode, $user_id, $total_harga);
        $q->execute();
        $success_tambah = 'Reservasi berhasil disimpan!';
    }
}

if (isset($_POST['edit_reservasi']) && isset($_SESSION['login'])) {
    $id     = (int)$_POST['edit_id'];
    $status = $_POST['edit_status'];
    $metode = htmlspecialchars($_POST['edit_metode']);

    if ($_SESSION['role'] === 'admin') {
        $q = $conn->prepare("UPDATE reservasi SET status_reservasi=?,metode_bayar=? WHERE id=?");
        $q->bind_param("ssi", $status, $metode, $id);
        $q->execute();
    } else {
        $q = $conn->prepare("UPDATE reservasi SET metode_bayar=? WHERE id=? AND user_id=?");
        $q->bind_param("sii", $metode, $id, $_SESSION['user_id']);
        $q->execute();
    }
    header("Location: index.php#d-reservasi");
    exit;
}

if (isset($_GET['hapus']) && isset($_SESSION['login'])) {
    $id = (int)$_GET['hapus'];
    if ($_SESSION['role'] === 'admin') {
        $q = $conn->prepare("DELETE FROM reservasi WHERE id=?");
        $q->bind_param("i", $id);
        $q->execute();
    } else {
        $q = $conn->prepare("DELETE FROM reservasi WHERE id=? AND user_id=? AND status_reservasi='Pending'");
        $q->bind_param("ii", $id, $_SESSION['user_id']);
        $q->execute();
    }
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aurelia Hotel — Reservasi</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php if (!isset($_SESSION['login'])): ?>

<nav class="l-nav" id="lNav">
  <div style="display:flex;align-items:center;gap:10px;">
    <svg width="22" height="22" viewBox="0 0 28 28"><polygon points="14,2 17,10 26,10 19,15.5 21.5,24 14,19 6.5,24 9,15.5 2,10 11,10" fill="var(--gold)"/></svg>
    <span class="serif" style="font-size:21px;font-weight:400;">Aurelia</span>
  </div>
  <div style="display:flex;gap:28px;">
    <span class="l-nav-link" onclick="document.getElementById('sec-beranda').scrollIntoView({behavior:'smooth'})">Beranda</span>
    <span class="l-nav-link" onclick="document.getElementById('sec-kamar').scrollIntoView({behavior:'smooth'})">Kamar</span>
    <span class="l-nav-link" onclick="document.getElementById('sec-galeri').scrollIntoView({behavior:'smooth'})">Galeri</span>
  </div>
  <div style="display:flex;gap:10px;">
    <button class="btn-outline" onclick="openModal('login')">Masuk</button>
    <button class="btn-gold" style="width:auto;padding:9px 22px;" onclick="openModal('register')">Daftar</button>
  </div>
</nav>

<section id="sec-beranda" class="hero">
  <img src="img/hero.jpg" alt="Aurelia Hotel">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <p style="font-size:11px;letter-spacing:.26em;color:var(--gold);text-transform:uppercase;margin-bottom:18px;">Aurelia Hotel & Resort</p>
    <h1 class="serif" style="font-size:clamp(38px,7vw,82px);font-weight:300;color:#F5F0E8;line-height:1.1;margin-bottom:20px;">
      Luxury meets<br><em>timeless comfort</em>
    </h1>
    <p style="font-size:15px;color:#C8C0B4;max-width:460px;line-height:1.8;margin-bottom:36px;">
      Temukan pengalaman menginap tak terlupakan dengan pelayanan kelas dunia.
    </p>
    <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:center;">
      <button class="btn-gold" style="width:auto;padding:14px 36px;font-size:14px;letter-spacing:.1em;text-transform:uppercase;" onclick="openModal('register')">Reservasi Sekarang</button>
      <button class="btn-outline" style="padding:14px 36px;font-size:14px;" onclick="document.getElementById('sec-kamar').scrollIntoView({behavior:'smooth'})">Lihat Kamar</button>
    </div>
  </div>
</section>

<div class="sec-alt">
  <div class="stats-bar" style="max-width:1100px;margin:0 auto;">
    <?php foreach ([['15+','Tahun Pengalaman'],['120','Kamar Premium'],['4.9','Rating Tamu'],['24/7','Layanan Tamu']] as $s): ?>
    <div style="text-align:center;">
      <p class="serif" style="font-size:38px;font-weight:300;color:var(--gold);"><?= $s[0] ?></p>
      <p style="font-size:11px;letter-spacing:.12em;color:var(--muted);text-transform:uppercase;margin-top:4px;"><?= $s[1] ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<section id="sec-kamar" class="section" style="max-width:1200px;margin:0 auto;">
  <div class="section-center">
    <p class="section-label">Koleksi Kamar</p>
    <h2 class="serif section-title">Tipe Kamar Kami</h2>
    <p class="section-desc">Setiap kamar dirancang penuh perhatian untuk kenyamanan dan kemewahan terbaik.</p>
  </div>
  <div class="room-grid">
    <?php
    $rooms = [
      ['Standard Room', 'img/standard.jpg', 'Rp 650.000', 'Maks. 2 tamu', '28 m²'],
      ['Deluxe Room',   'img/deluxe.jpg',   'Rp 1.100.000','Maks. 3 tamu', '45 m²'],
      ['Suite Room',    'img/suite.jpg',    'Rp 2.800.000','Maks. 4 tamu', '80 m²'],
    ];
    foreach ($rooms as $r): ?>
    <div class="room-card">
      <div style="height:220px;overflow:hidden;">
        <img src="<?= $r[1] ?>" alt="<?= $r[0] ?>" style="width:100%;height:100%;object-fit:cover;transition:transform .5s;" onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">
      </div>
      <div style="padding:20px;">
        <h3 class="serif" style="font-size:21px;font-weight:400;margin-bottom:8px;"><?= $r[0] ?></h3>
        <p style="font-size:12px;color:var(--muted);margin-bottom:16px;"><?= $r[3] ?> &nbsp;·&nbsp; <?= $r[4] ?> &nbsp;·&nbsp; Free WiFi</p>
        <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid var(--border);padding-top:14px;">
          <div>
            <span style="font-size:11px;color:var(--muted);">mulai dari</span>
            <p style="font-size:17px;color:var(--gold);font-weight:500;margin-top:2px;"><?= $r[2] ?><span style="font-size:11px;color:var(--muted);">/malam</span></p>
          </div>
          <button onclick="openModal('register')" style="background:var(--bg-input);border:1px solid var(--border);color:var(--gold);padding:8px 16px;border-radius:6px;font-size:12px;cursor:pointer;font-family:'DM Sans',sans-serif;">Pesan</button>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section id="sec-galeri" class="section sec-alt">
  <div style="max-width:1200px;margin:0 auto;">
    <div class="section-center">
      <p class="section-label">Suasana Hotel</p>
      <h2 class="serif section-title">Galeri Foto</h2>
    </div>
    <div class="galeri-grid">
      <div class="span2"><img src="img/pool.jpg" alt="Pool"></div>
      <div><img src="img/lobby.jpg" alt="Lobby"></div>
      <div><img src="img/restaurant.jpg" alt="Restaurant"></div>
      <div><img src="img/spa.jpg" alt="Spa"></div>
      <div><img src="img/suite.jpg" alt="Suite"></div>
    </div>
  </div>
</section>

<div style="padding:72px 52px;text-align:center;">
  <p class="section-label">Mulai Perjalanan Anda</p>
  <h2 class="serif" style="font-size:40px;font-weight:300;color:var(--text);margin-bottom:12px;">Siap Menginap Bersama Kami?</h2>
  <p style="font-size:15px;color:var(--muted);max-width:400px;margin:0 auto 32px;line-height:1.75;">Daftar sekarang dan nikmati kemudahan reservasi online.</p>
  <button class="btn-gold" style="width:auto;padding:14px 42px;font-size:14px;letter-spacing:.08em;text-transform:uppercase;" onclick="openModal('register')">Buat Akun Gratis</button>
</div>

<footer>
  <div style="display:flex;align-items:center;gap:10px;">
    <svg width="16" height="16" viewBox="0 0 28 28"><polygon points="14,2 17,10 26,10 19,15.5 21.5,24 14,19 6.5,24 9,15.5 2,10 11,10" fill="var(--gold)"/></svg>
    <span class="serif" style="font-size:16px;">Aurelia Hotel & Resort</span>
  </div>
  <p style="font-size:12px;color:var(--muted);">© 2026 Aurelia Hotel & Resort</p>
</footer>

<div id="authModal">
  <div class="modal-overlay" onclick="closeModal()"></div>
  <div class="modal-box">
    <div class="modal-photo">
      <img src="img/deluxe.jpg" alt="Aurelia Hotel" id="mImg">
      <div class="modal-photo-overlay"></div>
      <div class="modal-photo-text">
        <p style="font-size:10px;letter-spacing:.2em;color:var(--gold);text-transform:uppercase;margin-bottom:8px;">Aurelia Hotel & Resort</p>
        <p class="serif" style="font-size:26px;font-weight:300;color:#F5F0E8;line-height:1.3;" id="mQuote">Selamat datang kembali</p>
        <p style="font-size:13px;color:rgba(245,240,232,.6);margin-top:6px;" id="mSub">Masuk untuk mengelola reservasi Anda</p>
      </div>
    </div>
  
    <div class="modal-form">
      <button onclick="closeModal()" style="position:absolute;top:14px;right:14px;background:var(--bg-input);border:1px solid var(--border);color:var(--muted);width:30px;height:30px;border-radius:50%;font-size:18px;cursor:pointer;">×</button>

      <div style="display:flex;align-items:center;gap:8px;margin-bottom:24px;">
        <svg width="18" height="18" viewBox="0 0 28 28"><polygon points="14,2 17,10 26,10 19,15.5 21.5,24 14,19 6.5,24 9,15.5 2,10 11,10" fill="var(--gold)"/></svg>
        <span class="serif" style="font-size:19px;font-weight:400;">Aurelia</span>
      </div>

      <div class="tab-wrap">
        <button class="tab-btn on" id="tLogin" onclick="switchTab('login')">Masuk</button>
        <button class="tab-btn" id="tReg" onclick="switchTab('register')">Daftar</button>
      </div>

      <div id="fLogin">
        <?php if ($error_login): ?>
        <div class="notif notif-err"><?= htmlspecialchars($error_login) ?></div>
        <?php endif; ?>
        <form method="POST">
          <div style="margin-bottom:14px;">
            <label class="f-lbl">Username</label>
            <input type="text" name="username" placeholder="Masukkan username" class="f-inp" required>
          </div>
          <div style="margin-bottom:22px;">
            <label class="f-lbl">Password</label>
            <input type="password" name="password" placeholder="••••••••" class="f-inp" required>
          </div>
          <button name="login" class="btn-gold">Masuk ke Akun</button>
        </form>
        <p style="text-align:center;font-size:13px;color:var(--muted);margin-top:14px;">
          Belum punya akun? <button onclick="switchTab('register')" style="background:none;border:none;color:var(--gold);cursor:pointer;font-size:13px;font-family:'DM Sans',sans-serif;">Daftar sekarang</button>
        </p>
      </div>

      <div id="fReg" style="display:none;">
        <?php if ($error_register): ?>
        <div class="notif notif-err"><?= htmlspecialchars($error_register) ?></div>
        <?php endif; ?>
        <?php if ($success_register): ?>
        <div class="notif notif-ok"><?= htmlspecialchars($success_register) ?></div>
        <?php endif; ?>
        <form method="POST">
          <div style="margin-bottom:12px;">
            <label class="f-lbl">Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Nama lengkap kamu" class="f-inp" required>
          </div>
          <div style="margin-bottom:12px;">
            <label class="f-lbl">Username</label>
            <input type="text" name="username" placeholder="Pilih username unik" class="f-inp" required>
          </div>
          <div style="margin-bottom:12px;">
            <label class="f-lbl">Password</label>
            <input type="password" name="password" placeholder="Min. 8 karakter" class="f-inp" required>
          </div>
          <div style="margin-bottom:20px;">
            <label class="f-lbl" style="cursor:pointer;" onclick="toggleAdminCode()">
              Punya kode akses admin? <span style="color:var(--gold);" id="adminToggleText">Tampilkan</span>
            </label>
            <div id="adminCodeBox" style="display:none;margin-top:8px;">
              <input type="password" name="kode_akses" id="adminCode" placeholder="Masukkan kode akses" class="f-inp">
            </div>
          </div>
          <button name="register" class="btn-gold">Buat Akun</button>
        </form>
        <p style="text-align:center;font-size:13px;color:var(--muted);margin-top:14px;">
          Sudah punya akun? <button onclick="switchTab('login')" style="background:none;border:none;color:var(--gold);cursor:pointer;font-size:13px;font-family:'DM Sans',sans-serif;">Masuk di sini</button>
        </p>
      </div>

    </div>
  </div>
</div>

<?php if ($error_login || $error_register || $success_register): ?>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    <?php if ($error_login): ?>openModal('login');<?php endif; ?>
    <?php if ($error_register || $success_register): ?>openModal('register');<?php endif; ?>
  });
</script>
<?php endif; ?>

<?php else:
$isAdmin = ($_SESSION['role'] === 'admin');
$uid = $_SESSION['user_id'];

if ($isAdmin) {
    $total  = $conn->query("SELECT COUNT(*) c FROM reservasi")->fetch_assoc()['c'] ?? 0;
    $pending= $conn->query("SELECT COUNT(*) c FROM reservasi WHERE status_reservasi='Pending'")->fetch_assoc()['c'] ?? 0;
    $checkin= $conn->query("SELECT COUNT(*) c FROM reservasi WHERE status_reservasi='Check In'")->fetch_assoc()['c'] ?? 0;
    $selesai= $conn->query("SELECT COUNT(*) c FROM reservasi WHERE status_reservasi='Selesai'")->fetch_assoc()['c'] ?? 0;
} else {
    $total  = $conn->query("SELECT COUNT(*) c FROM reservasi WHERE user_id=$uid")->fetch_assoc()['c'] ?? 0;
    $pending= $conn->query("SELECT COUNT(*) c FROM reservasi WHERE user_id=$uid AND status_reservasi='Pending'")->fetch_assoc()['c'] ?? 0;
    $checkin= $conn->query("SELECT COUNT(*) c FROM reservasi WHERE user_id=$uid AND status_reservasi='Check In'")->fetch_assoc()['c'] ?? 0;
    $selesai= $conn->query("SELECT COUNT(*) c FROM reservasi WHERE user_id=$uid AND status_reservasi='Selesai'")->fetch_assoc()['c'] ?? 0;
}
?>

<div id="editModal">
  <div class="modal-overlay" onclick="closeEdit()"></div>
  <div class="edit-box">
    <button onclick="closeEdit()" style="position:absolute;top:13px;right:13px;background:var(--bg-input);border:1px solid var(--border);color:var(--muted);width:28px;height:28px;border-radius:50%;font-size:16px;cursor:pointer;">×</button>
    <h3 style="font-size:16px;font-weight:600;margin-bottom:4px;">Edit Reservasi</h3>
    <p style="font-size:12px;color:var(--muted);margin-bottom:20px;">Perbarui metode pembayaran<?= $isAdmin ? ' atau status' : '' ?></p>
    <form method="POST" id="editForm">
      <input type="hidden" name="edit_id" id="editId">
      <?php if ($isAdmin): ?>
      <div style="margin-bottom:14px;">
        <label class="f-lbl">Status</label>
        <select name="edit_status" id="editStatus" class="f-sel">
          <option value="Pending">Pending</option>
          <option value="Check In">Check In</option>
          <option value="Selesai">Selesai</option>
        </select>
      </div>
      <?php else: ?>
      <input type="hidden" name="edit_status" value="">
      <?php endif; ?>
      <div style="margin-bottom:20px;">
        <label class="f-lbl" style="margin-bottom:10px;display:block;">Metode Pembayaran</label>
        <div class="pay-grid">
          <?php foreach ([['Kartu Kredit/Debit','kartu'],['Transfer Bank','transfer'],['QRIS / E-Wallet','qris'],['Tunai (Cash)','tunai']] as $p): ?>
          <div class="pay-card">
            <input type="radio" name="edit_metode" id="ep_<?= $p[1] ?>" value="<?= $p[1] ?>">
            <label for="ep_<?= $p[1] ?>"><?= $p[0] ?></label>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <button type="submit" name="edit_reservasi" class="btn-gold">Simpan Perubahan</button>
    </form>
  </div>
</div>

<div class="d-wrap">

  <aside class="d-side">
    <div style="padding:22px 16px 16px;">
      <div style="display:flex;align-items:center;gap:8px;">
        <svg width="20" height="20" viewBox="0 0 28 28"><polygon points="14,2 17,10 26,10 19,15.5 21.5,24 14,19 6.5,24 9,15.5 2,10 11,10" fill="var(--gold)"/></svg>
        <span class="serif" style="font-size:18px;font-weight:400;">Aurelia</span>
      </div>
      <p style="font-size:10px;color:var(--muted);margin-top:4px;letter-spacing:.08em;text-transform:uppercase;">Hotel Management</p>
    </div>
    <div style="height:1px;background:var(--border);margin:0 12px 10px;"></div>
    <nav style="flex:1;padding:0 5px;">
      <a href="#d-top" class="n-item on">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/></svg>
        Dashboard
      </a>
      <a href="#d-reservasi" class="n-item">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5"/></svg>
        Reservasi
      </a>
      <a href="#d-kamar" class="n-item">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m2.25-18v18m13.5-18v18m2.25-18v18M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z"/></svg>
        Tipe Kamar
      </a>
      <a href="#d-tambah" class="n-item">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <?= $isAdmin ? 'Tambah Reservasi' : 'Buat Reservasi' ?>
      </a>
    </nav>
    <div style="padding:12px;border-top:1px solid var(--border);">
      <div style="display:flex;align-items:center;gap:10px;padding:0 4px;margin-bottom:12px;">
        <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#C9A96E,#8A6530);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#12100D;flex-shrink:0;">
          <?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?>
        </div>
        <div style="overflow:hidden;min-width:0;">
          <p style="font-size:13px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($_SESSION['nama']) ?></p>
          <p style="font-size:11px;color:var(--gold);"><?= $_SESSION['role'] === 'admin' ? 'Admin' : 'User' ?></p>
        </div>
      </div>
      <a href="logout.php" style="display:flex;align-items:center;gap:8px;padding:9px 11px;border-radius:7px;color:#E57373;font-size:13px;background:var(--red-dim);border:1px solid rgba(192,57,43,.25);">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
        Keluar
      </a>
    </div>
  </aside>

  <main class="d-main">
    <div class="d-topbar" id="d-top">
      <div>
        <h1 class="serif" style="font-size:20px;font-weight:400;">Dashboard</h1>
        <p style="font-size:12px;color:var(--muted);"><?= date('l, d F Y') ?></p>
      </div>
      <div style="display:flex;align-items:center;gap:8px;">
        <div style="width:7px;height:7px;border-radius:50%;background:var(--green);"></div>
        <span style="font-size:13px;color:var(--muted);">Sistem aktif</span>
      </div>
    </div>

    <div style="padding:28px 32px;">

      <div style="position:relative;height:180px;border-radius:14px;overflow:hidden;margin-bottom:24px;">
        <img src="img/hero.jpg" alt="" style="width:100%;height:100%;object-fit:cover;opacity:.5;">
        <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(13,11,9,.95) 0%,rgba(13,11,9,.2) 100%);display:flex;align-items:center;padding:0 36px;">
          <div>
            <p style="font-size:11px;color:var(--gold);letter-spacing:.18em;text-transform:uppercase;margin-bottom:6px;">Selamat datang kembali</p>
            <h2 class="serif" style="font-size:30px;font-weight:300;color:#F5F0E8;"><?= htmlspecialchars($_SESSION['nama']) ?></h2>
            <p style="font-size:13px;color:rgba(245,240,232,.55);margin-top:4px;">Aurelia Hotel — <?= ucfirst($_SESSION['role']) ?> Panel</p>
          </div>
        </div>
      </div>

      <div class="stat-grid" style="margin-bottom:28px;">
        <?php foreach ([
          [$isAdmin ? 'Total Reservasi' : 'Reservasi Saya', $total, 'var(--text)'],
          ['Check In', $checkin, 'var(--green)'],
          ['Pending', $pending, 'var(--gold)'],
          ['Selesai', $selesai, 'var(--muted)'],
        ] as $s): ?>
        <div class="stat-card">
          <p style="font-size:11px;letter-spacing:.1em;color:var(--muted);text-transform:uppercase;margin-bottom:8px;"><?= $s[0] ?></p>
          <p class="serif" style="font-size:34px;font-weight:300;color:<?= $s[2] ?>;"><?= $s[1] ?></p>
        </div>
        <?php endforeach; ?>
      </div>

      <div id="d-kamar" style="margin-bottom:28px;">
        <div style="display:flex;justify-content:space-between;align-items:baseline;margin-bottom:18px;">
          <h2 class="serif" style="font-size:24px;font-weight:400;">Tipe Kamar</h2>
          <span style="font-size:12px;color:var(--muted);">3 tipe tersedia</span>
        </div>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:18px;">
          <?php
          $showcase = [
            ['Standard Room', 'img/standard.jpg', 'Rp 650.000',  'Maks. 2 tamu', '28 m2'],
            ['Deluxe Room',   'img/deluxe.jpg',   'Rp 1.100.000','Maks. 3 tamu', '45 m2'],
            ['Suite Room',    'img/suite.jpg',    'Rp 2.800.000','Maks. 4 tamu', '80 m2'],
          ];
          foreach ($showcase as $sc): ?>
          <div class="room-card" style="cursor:pointer;"
            onclick="document.getElementById('d-tambah').scrollIntoView({behavior:'smooth'});document.getElementById('tipeKamar').value='<?= $sc[0] ?>';hitungHarga();">
            <div style="height:160px;overflow:hidden;position:relative;">
              <img src="<?= $sc[1] ?>" alt="<?= $sc[0] ?>" style="width:100%;height:100%;object-fit:cover;transition:transform .5s;" onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">
              <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(13,11,9,.85) 0%,transparent 50%);"></div>
            </div>
            <div style="padding:14px 16px 16px;">
              <h3 class="serif" style="font-size:18px;font-weight:400;margin-bottom:6px;"><?= $sc[0] ?></h3>
              <p style="font-size:12px;color:var(--muted);margin-bottom:10px;"><?= $sc[3] ?> &nbsp;&middot;&nbsp; <?= $sc[4] ?> &nbsp;&middot;&nbsp; Free WiFi</p>
              <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid var(--border);padding-top:12px;">
                <p style="font-size:16px;color:var(--gold);font-weight:500;"><?= $sc[2] ?><span style="font-size:11px;color:var(--muted);font-weight:400;">/malam</span></p>
                <span style="font-size:12px;color:var(--muted);"><?= $sc[3] ?></span>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="form-card" id="d-tambah">
        <h2 style="font-size:16px;font-weight:600;margin-bottom:4px;"><?= $isAdmin ? 'Tambah Reservasi Baru' : 'Buat Reservasi' ?></h2>
        <p style="font-size:12px;color:var(--muted);margin-bottom:22px;">Isi form berikut untuk <?= $isAdmin ? 'menambah reservasi tamu' : 'memesan kamar' ?></p>

        <?php if ($success_tambah): ?>
        <div class="notif notif-ok"><?= htmlspecialchars($success_tambah) ?></div>
        <?php endif; ?>
        <?php if ($error_tambah): ?>
        <div class="notif notif-err"><?= htmlspecialchars($error_tambah) ?></div>
        <?php endif; ?>

        <form method="POST" onsubmit="return validasiForm()">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">

            <div>
              <label class="f-lbl">Nama Tamu</label>
              <input type="text" name="nama_tamu" placeholder="Nama tamu"
                value="<?= $isAdmin ? '' : htmlspecialchars($_SESSION['nama']) ?>"
                class="f-inp" required>
            </div>

            <div>
              <label class="f-lbl">Tipe Kamar</label>
              <select name="tipe_kamar" id="tipeKamar" class="f-sel" required onchange="hitungHarga()">
                <option value="">Pilih tipe kamar</option>
                <option value="Standard Room">Standard Room — Rp 650.000/malam (Maks. 2 tamu)</option>
                <option value="Deluxe Room">Deluxe Room — Rp 1.100.000/malam (Maks. 3 tamu)</option>
                <option value="Suite Room">Suite Room — Rp 2.800.000/malam (Maks. 4 tamu)</option>
              </select>
            </div>

            <div>
              <label class="f-lbl">Check In</label>
              <input type="date" name="checkin" id="checkin" class="f-inp" required onchange="hitungHarga()">
            </div>

            <div>
              <label class="f-lbl">Check Out</label>
              <input type="date" name="checkout" id="checkout" class="f-inp" required onchange="hitungHarga()">
            </div>

            <div>
              <label class="f-lbl">Jumlah Tamu</label>
              <input type="number" name="jumlah" id="jumlahTamu" placeholder="1" min="1" max="10" class="f-inp" required onchange="cekKapasitas()">
              <p id="kapHint" style="font-size:12px;color:var(--muted);margin-top:5px;display:none;"></p>
            </div>

            <?php if ($isAdmin): ?>
            <div>
              <label class="f-lbl">Status</label>
              <select name="status" class="f-sel" required>
                <option>Pending</option>
                <option>Check In</option>
                <option>Selesai</option>
              </select>
            </div>
            <?php else: ?>
            <div style="display:flex;flex-direction:column;justify-content:flex-end;">
              <div style="padding:10px 14px;border-radius:8px;background:var(--bg-input);border:1px solid var(--border);font-size:13px;color:var(--muted);">
                Status: <span style="color:var(--gold);font-weight:500;">Pending</span>
              </div>
            </div>
            <?php endif; ?>

          </div>

          <div style="margin-top:18px;">
            <label class="f-lbl" style="margin-bottom:10px;display:block;">Metode Pembayaran</label>
            <div class="pay-grid">
              <?php foreach ([['Kartu Kredit/Debit','kartu'],['Transfer Bank','transfer'],['QRIS / E-Wallet','qris'],['Tunai (Cash)','tunai']] as $p): ?>
              <div class="pay-card">
                <input type="radio" name="metode_bayar" id="pay_<?= $p[1] ?>" value="<?= $p[1] ?>" required>
                <label for="pay_<?= $p[1] ?>"><?= $p[0] ?></label>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="harga-preview" id="hargaPreview">
            <p class="total-label">Total yang harus dibayar</p>
            <p class="total-value" id="totalHarga">Rp 0</p>
            <p class="detail-text" id="detailHarga"></p>
          </div>

          <button name="tambah" class="btn-gold" style="margin-top:20px;">
            <?= $isAdmin ? 'Simpan Reservasi' : 'Buat Reservasi Sekarang' ?>
          </button>
        </form>
      </div>

      <div id="d-reservasi">
        <div style="display:flex;justify-content:space-between;align-items:baseline;margin-bottom:18px;">
          <h2 class="serif" style="font-size:24px;font-weight:400;"><?= $isAdmin ? 'Semua Reservasi' : 'Reservasi Saya' ?></h2>
          <span style="font-size:12px;color:var(--muted);"><?= $total ?> reservasi</span>
        </div>

        <?php
        if ($isAdmin) {
            $data = $conn->query("SELECT r.*, u.nama AS nama_user, u.username FROM reservasi r LEFT JOIN users u ON r.user_id=u.id ORDER BY r.id DESC");
        } else {
            $st = $conn->prepare("SELECT r.*, u.nama AS nama_user, u.username FROM reservasi r LEFT JOIN users u ON r.user_id=u.id WHERE r.user_id=? ORDER BY r.id DESC");
            $st->bind_param("i", $uid);
            $st->execute();
            $data = $st->get_result();
        }

        $imgMap = ['Standard Room' => 'img/standard.jpg', 'Deluxe Room' => 'img/deluxe.jpg', 'Suite Room' => 'img/suite.jpg'];
        $payLbl = ['kartu' => 'Kartu Kredit/Debit', 'transfer' => 'Transfer Bank', 'qris' => 'QRIS / E-Wallet', 'tunai' => 'Tunai'];

        $hargaRef = ['Standard Room' => 650000, 'Deluxe Room' => 1100000, 'Suite Room' => 2800000];

        if ($data->num_rows === 0): ?>
        <div style="text-align:center;padding:52px 20px;border:1px dashed var(--border);border-radius:14px;">
          <p class="serif" style="font-size:21px;color:var(--muted);margin-bottom:8px;">Belum ada reservasi</p>
          <p style="font-size:13px;color:var(--muted);">Reservasi yang dibuat akan muncul di sini.</p>
          <button onclick="document.getElementById('d-tambah').scrollIntoView({behavior:'smooth'})" style="margin-top:16px;background:var(--gold);border:none;color:#12100D;padding:10px 24px;border-radius:7px;font-size:13px;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;">Buat Reservasi</button>
        </div>
        <?php else: ?>
        <div class="res-grid">
        <?php while ($row = $data->fetch_assoc()):
          $img    = $imgMap[$row['tipe_kamar']] ?? 'img/hero.jpg';
          $sBadge = 's-pending';
          if ($row['status_reservasi'] === 'Check In') $sBadge = 's-checkin';
          if ($row['status_reservasi'] === 'Selesai')  $sBadge = 's-selesai';
          $canDel = $isAdmin || ($row['status_reservasi'] === 'Pending');

          if (!empty($row['total_harga']) && $row['total_harga'] > 0) {
              $totalHarga = $row['total_harga'];
          } else {
              $ci = new DateTime($row['checkin']);
              $co = new DateTime($row['checkout']);
              $malam = max(1, $ci->diff($co)->days);
              $totalHarga = ($hargaRef[$row['tipe_kamar']] ?? 0) * $malam;
          }
          $totalFmt = 'Rp ' . number_format($totalHarga, 0, ',', '.');

          $metodeLbl = $payLbl[$row['metode_bayar']] ?? ($row['metode_bayar'] ?? '-');
        ?>
        <div class="res-card">
          <div style="position:relative;height:130px;overflow:hidden;">
            <img src="<?= $img ?>" alt="<?= htmlspecialchars($row['tipe_kamar']) ?>" style="width:100%;height:100%;object-fit:cover;opacity:.7;">
            <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(13,11,9,1) 0%,transparent 55%);"></div>
            <span class="status-badge <?= $sBadge ?>" style="position:absolute;top:10px;right:10px;">
              <?= htmlspecialchars($row['status_reservasi']) ?>
            </span>
            <?php if ($isAdmin && $row['nama_user']): ?>
            <span style="position:absolute;top:10px;left:10px;background:rgba(13,11,9,.75);border:1px solid var(--border);color:var(--muted);font-size:10px;padding:3px 8px;border-radius:5px;">
              @<?= htmlspecialchars($row['username']) ?>
            </span>
            <?php endif; ?>
          </div>

          <div style="padding:14px 16px 16px;">
            <h3 style="font-size:15px;font-weight:600;margin-bottom:2px;"><?= htmlspecialchars($row['nama_tamu']) ?></h3>
            <p style="font-size:12px;color:var(--gold);margin-bottom:10px;"><?= htmlspecialchars($row['tipe_kamar']) ?></p>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:7px;font-size:12px;margin-bottom:10px;">
              <div>
                <p style="color:var(--muted);margin-bottom:2px;">Check In</p>
                <p><?= htmlspecialchars($row['checkin']) ?></p>
              </div>
              <div>
                <p style="color:var(--muted);margin-bottom:2px;">Check Out</p>
                <p><?= htmlspecialchars($row['checkout']) ?></p>
              </div>
            </div>

            <div style="display:flex;align-items:center;gap:6px;padding:7px 10px;border-radius:7px;background:var(--bg-input);border:1px solid var(--border);margin-bottom:8px;">
              <span style="font-size:12px;color:var(--muted);"><?= $metodeLbl ?></span>
            </div>

            <div style="padding:8px 10px;border-radius:7px;background:var(--gold-dim);border:1px solid rgba(201,169,110,.25);margin-bottom:12px;">
              <p style="font-size:11px;color:var(--muted);">Total Pembayaran</p>
              <p class="serif" style="font-size:17px;color:var(--gold);font-weight:400;"><?= $totalFmt ?></p>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid var(--border);padding-top:10px;gap:6px;">
              <span style="font-size:12px;color:var(--muted);"><?= htmlspecialchars($row['jumlah_tamu']) ?> tamu</span>
              <div style="display:flex;gap:6px;">
                <button onclick="openEdit(<?= $row['id'] ?>, '<?= htmlspecialchars($row['status_reservasi']) ?>', '<?= htmlspecialchars($row['metode_bayar'] ?? '') ?>')"
                  style="font-size:12px;color:var(--gold);padding:5px 11px;border-radius:6px;border:1px solid rgba(201,169,110,.35);background:var(--gold-dim);cursor:pointer;font-family:'DM Sans',sans-serif;">
                  Edit
                </button>
                <?php if ($canDel): ?>
                <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus reservasi ini?')"
                  style="font-size:12px;color:#E57373;padding:5px 11px;border-radius:6px;border:1px solid rgba(192,57,43,.3);background:var(--red-dim);">Hapus</a>
                <?php else: ?>
                <span style="font-size:11px;color:var(--muted);padding:5px 8px;border-radius:6px;border:1px solid var(--border);background:var(--bg-input);">Terkunci</span>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
        </div>
        <?php endif; ?>
      </div>

    </div>
  </main>
</div>

<?php endif; ?>

<script>
function openModal(tab) {
  const m = document.getElementById('authModal');
  if (!m) return;
  m.classList.add('open');
  document.body.style.overflow = 'hidden';
  switchTab(tab || 'login');
}
function closeModal() {
  const m = document.getElementById('authModal');
  if (!m) return;
  m.classList.remove('open');
  document.body.style.overflow = '';
}
function switchTab(tab) {
  const fl = document.getElementById('fLogin');
  const fr = document.getElementById('fReg');
  const tl = document.getElementById('tLogin');
  const tr = document.getElementById('tReg');
  if (!fl) return;
  if (tab === 'login') {
    fl.style.display = 'block'; fr.style.display = 'none';
    tl.classList.add('on'); tr.classList.remove('on');
    document.getElementById('mImg').src = 'img/standard.jpg';
    document.getElementById('mQuote').textContent = 'Selamat datang kembali';
    document.getElementById('mSub').textContent = 'Masuk untuk mengelola reservasi Anda';
  } else {
    fl.style.display = 'none'; fr.style.display = 'block';
    tr.classList.add('on'); tl.classList.remove('on');
    document.getElementById('mImg').src = 'img/suite.jpg';
    document.getElementById('mQuote').textContent = 'Mulai perjalanan Anda';
    document.getElementById('mSub').textContent = 'Daftar dan nikmati kemudahan reservasi';
  }
}
function toggleAdminCode() {
  const box = document.getElementById('adminCodeBox');
  const txt = document.getElementById('adminToggleText');
  if (!box) return;
  const open = box.style.display === 'none';
  box.style.display = open ? 'block' : 'none';
  txt.textContent = open ? 'Sembunyikan' : 'Tampilkan';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeModal(); closeEdit(); } });

// Scrolled nav
const nav = document.getElementById('lNav');
if (nav) window.addEventListener('scroll', () => nav.classList.toggle('scrolled', window.scrollY > 55));

const HARGA = { 'Standard Room': 650000, 'Deluxe Room': 1100000, 'Suite Room': 2800000 };
const KAP   = { 'Standard Room': 2, 'Deluxe Room': 3, 'Suite Room': 4 };

function hitungHarga() {
  const kamar   = document.getElementById('tipeKamar')?.value;
  const checkin = document.getElementById('checkin')?.value;
  const checkout= document.getElementById('checkout')?.value;
  const preview = document.getElementById('hargaPreview');
  const totalEl = document.getElementById('totalHarga');
  const detailEl= document.getElementById('detailHarga');

  if (!kamar || !checkin || !checkout || checkout <= checkin) {
    if (preview) preview.style.display = 'none';
    return;
  }

  const ci    = new Date(checkin);
  const co    = new Date(checkout);
  const malam = Math.max(1, Math.round((co - ci) / (1000 * 60 * 60 * 24)));
  const harga = HARGA[kamar] || 0;
  const total = harga * malam;

  if (preview) preview.style.display = 'block';
  if (totalEl) totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
  if (detailEl) detailEl.textContent = `${kamar} × ${malam} malam (Rp ${harga.toLocaleString('id-ID')}/malam)`;

  cekKapasitas();
}

function cekKapasitas() {
  const kamar  = document.getElementById('tipeKamar')?.value;
  const jumlah = parseInt(document.getElementById('jumlahTamu')?.value || 0);
  const hint   = document.getElementById('kapHint');
  const inp    = document.getElementById('jumlahTamu');
  if (!kamar || !hint || !inp) return;

  const max = KAP[kamar];
  if (!max) return;

  hint.style.display = 'block';
  if (jumlah > max) {
    hint.style.color = '#E57373';
    hint.textContent = `⚠ Melebihi kapasitas! ${kamar} hanya menampung ${max} tamu.`;
    inp.style.borderColor = '#C0392B';
  } else {
    hint.style.color = 'var(--muted)';
    hint.textContent = `Kapasitas maksimal ${kamar}: ${max} tamu`;
    inp.style.borderColor = '';
  }
}

function validasiForm() {
  const kamar  = document.getElementById('tipeKamar')?.value;
  const jumlah = parseInt(document.getElementById('jumlahTamu')?.value || 0);
  const ci     = document.getElementById('checkin')?.value;
  const co     = document.getElementById('checkout')?.value;
  const bayar  = document.querySelector('input[name="metode_bayar"]:checked');

  if (!kamar)           { alert('Pilih tipe kamar terlebih dahulu.'); return false; }
  if (jumlah < 1)       { alert('Jumlah tamu minimal 1 orang.'); return false; }
  const max = KAP[kamar];
  if (max && jumlah > max) { alert(`${kamar} maksimal ${max} tamu!`); return false; }
  if (!ci || !co || co <= ci) { alert('Check Out harus setelah Check In.'); return false; }
  if (!bayar)           { alert('Pilih metode pembayaran terlebih dahulu.'); return false; }
  return true;
}

function openEdit(id, status, metode) {
  const m = document.getElementById('editModal');
  if (!m) return;
  document.getElementById('editId').value = id;
  const sel = document.getElementById('editStatus');
  if (sel) sel.value = status;
  document.querySelectorAll('input[name="edit_metode"]').forEach(r => r.checked = (r.value === metode));
  m.classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeEdit() {
  const m = document.getElementById('editModal');
  if (m) { m.classList.remove('open'); document.body.style.overflow = ''; }
}
</script>
</body>
</html>