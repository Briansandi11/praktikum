<?php
/* Bagian atas semua halaman (bar atas + logo + menu).
   Variabel yang harus diisi halaman sebelum include:
   $judul      = judul halaman
   $menuAktif  = menu yang diberi tanda [ ] (index, stok, tambah, laporan)
   $aksiJudul  = (opsional) tombol di kanan judul */

$setting = ambilSetting();
$user = ambilUser();
$pesan = ambilPesan();

// Menu utama (tengah). Profil & Setting ada di bar atas.
$menu = [
    'index'   => ['index.php',   'Beranda'],
    'stok'    => ['stok.php',    'Stok darah'],
    'jadwal'  => ['jadwal.php',  'Jadwal donor'],
    'laporan' => ['laporan.php', 'Laporan bulanan'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($judul) ?> - <?= esc($setting['instansi']) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Bar atas -->
<div class="bar-atas">
  <div class="bar-atas-isi">
    <p>Selamat datang, <strong><?= esc($user['nama']) ?></strong>!
      <a href="profil.php">Edit profil</a></p>

    <nav class="bar-kanan" aria-label="Akun">
      <a href="setting.php">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/></svg>
        Setting
      </a>
      <a href="profil.php">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
        Akun saya
      </a>
      <a href="keluar.php">Keluar</a>
    </nav>
  </div>
</div>

<!-- Logo + menu utama -->
<header class="kepala">
  <a href="index.php" class="logo-tengah">
    <img src="logo.png" alt="" style="height:44px">
    <span><?= esc($setting['instansi']) ?></span>
  </a>

  <nav class="menu" aria-label="Menu utama">
    <?php foreach ($menu as $kunci => [$alamat, $nama]): ?>
      <a href="<?= $alamat ?>" class="<?= $kunci === $menuAktif ? 'aktif' : '' ?>"><?= $nama ?></a>
    <?php endforeach; ?>
  </nav>
</header>

<main class="konten">
      <?php if ($pesan): ?>
        <p class="notif <?= esc($pesan['jenis']) ?>" role="status"><?= esc($pesan['teks']) ?></p>
      <?php endif; ?>

      <div class="judul-halaman">
        <h1><?= esc($judul) ?></h1>
        <?= $aksiJudul ?? '' ?>
      </div>
