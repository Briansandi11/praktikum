<?php
require_once 'fungsi.php';
$instansi = ambilSetting()['instansi'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($instansi) ?> - Donor Darah</title>
  <link rel="stylesheet" href="style.css">
  <style>
    html { scroll-behavior: smooth; }
    .hero { background: #6e0f16 url(latar.svg) center / cover; color: #fff; text-align: center; padding: 96px 16px; }
    .hero h1 { font-size: 40px; line-height: 1.2; }
    .hero p { max-width: 520px; margin: 14px auto 24px; }
    .hero .tombol { background: #fff; border-color: #fff; color: #b3202a; margin: 4px; }
    .kolom { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; }
    .kolom .kartu { border-top: 4px solid #b3202a; }
    section { margin-bottom: 40px; }
    section ul { padding-left: 20px; }
    footer { background: #333; color: #fff; text-align: center; padding: 24px 16px; font-size: 14px; }
  </style>
</head>
<body>
<header class="kepala">
  <a href="index.php" class="logo-tengah"><img src="logo.png" alt="" style="height:44px"><span><?= esc($instansi) ?></span></a>
  <nav class="menu">
    <a href="#tentang">Tentang</a>
    <a href="#layanan">Layanan</a>
    <a href="#syarat">Syarat donor</a>
    <a href="#lokasi">Lokasi</a>
    <a href="login.php">Masuk</a>
  </nav>
</header>

<div class="hero">
  <h1>Setetes darah, harapan bagi sesama</h1>
  <p>Daftar sebagai pendonor, pilih jadwal dan tempat, lalu datang untuk donor.</p>
  <a href="register.php" class="tombol">Daftar jadi pendonor</a>
  <a href="login.php" class="tombol">Masuk</a>
</div>

<main class="konten">
  <section id="tentang">
    <h2>Tentang kami</h2>
    <div class="kartu">
      <p><?= esc($instansi) ?> menggunakan sistem ini untuk mencatat data donor, memantau stok darah, dan mengatur jadwal pendonor.</p>
    </div>
  </section>

  <section id="layanan">
    <h2>Layanan</h2>
    <div class="kolom">
      <div class="kartu"><strong>Pendaftaran pendonor</strong><p class="pudar">Buat akun sekali, pakai untuk donor berikutnya.</p></div>
      <div class="kartu"><strong>Jadwal donor</strong><p class="pudar">Pilih tanggal, jam, dan tempat yang sesuai.</p></div>
      <div class="kartu"><strong>Pengelolaan stok</strong><p class="pudar">Petugas memantau stok golongan A, B, AB, dan O.</p></div>
    </div>
  </section>

  <section id="syarat">
    <h2>Syarat umum donor</h2>
    <div class="kartu">
      <ul>
        <li>Sehat, usia 17–60 tahun, berat badan minimal 45 kg.</li>
        <li>Jarak dari donor sebelumnya minimal 2 bulan.</li>
        <li>Kelayakan tetap ditentukan petugas PMI.</li>
      </ul>
    </div>
  </section>

  <section id="lokasi">
    <h2>Lokasi donor</h2>
    <div class="kolom">
      <?php foreach (['PMI Purworejo', 'PMI Kota Yogyakarta', 'PMI Sleman', 'PMI Magelang'] as $p): ?>
        <div class="kartu"><strong><?= $p ?></strong></div>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<footer><?= esc($instansi) ?> &middot; <?= date('Y') ?></footer>
</body>
</html>
