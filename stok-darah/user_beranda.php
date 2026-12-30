<?php
require 'fungsi_user.php';
$u = userAktif();
if (!$u) pindah('user_login.php');

$setting = ambilSetting();
$stok = hitungStok(semuaDonor());
$gol = $u['golongan'];
$butuh = $stok[$gol] < $setting['minimum'];

// Jadwal donor: tabel dibuat otomatis, satu jadwal aktif per user
db()->exec('CREATE TABLE IF NOT EXISTS jadwal_donor (user_id INT PRIMARY KEY, tanggal DATE NOT NULL, jam VARCHAR(5) NOT NULL, lokasi VARCHAR(80) NOT NULL)');

// Ubah daftar tempat dan jam di sini
$tempat = ['PMI Purworejo', 'PMI Kota Yogyakarta', 'PMI Sleman', 'PMI Magelang'];
$daftarJam = ['08:00', '09:00', '10:00', '11:00', '13:00', '14:00'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = kiriman('tanggal');
    $t = DateTime::createFromFormat('Y-m-d', $tanggal);

    if (kiriman('aksi') === 'batal') {
        db()->prepare('DELETE FROM jadwal_donor WHERE user_id = ?')->execute([$u['id']]);
        setPesan('Jadwal dibatalkan.');
    } elseif (!$t || $t->format('Y-m-d') !== $tanggal || $tanggal < date('Y-m-d')
        || !in_array(kiriman('jam'), $daftarJam, true) || !in_array(kiriman('lokasi'), $tempat, true)) {
        setPesan('Isi tanggal, jam, dan tempat dengan benar.', 'galat');
    } else {
        db()->prepare('REPLACE INTO jadwal_donor (user_id, tanggal, jam, lokasi) VALUES (?, ?, ?, ?)')
            ->execute([$u['id'], $tanggal, kiriman('jam'), kiriman('lokasi')]);
        setPesan('Jadwal donor tersimpan dan terkirim ke petugas.');
    }
    pindah('user_beranda.php#buat');
}

$q = db()->prepare('SELECT * FROM jadwal_donor WHERE user_id = ? AND tanggal >= ?');
$q->execute([$u['id'], date('Y-m-d')]);
$jadwal = $q->fetch();
$pesan = ambilPesan();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Beranda Pendonor - <?= esc($setting['instansi']) ?></title>
  <link rel="stylesheet" href="style.css">
  <style>
    html { scroll-behavior: smooth; }
    .hero { display: flex; flex-wrap: wrap; align-items: center; gap: 28px; padding: 32px; border-radius: 16px; background: #b3202a; color: #fff; }
    .tetes { width: 110px; height: 110px; margin: 12px; display: grid; place-items: center; background: #fff; border-radius: 0 50% 50% 50%; transform: rotate(45deg); }
    .tetes b { transform: rotate(-45deg); font-size: 40px; color: #b3202a; }
    .hero-teks { flex: 1; min-width: 220px; }
    .hero h1 { font-size: 28px; }
    .hero .tombol { margin-top: 14px; background: #fff; color: #b3202a; border-color: #fff; }
    .alur { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; list-style: none; padding: 0; counter-reset: langkah; }
    .alur li { counter-increment: langkah; border-top: 4px solid #b3202a; }
    .alur li::before { content: counter(langkah); display: block; font-size: 28px; font-weight: 800; color: #b3202a; }
    section { scroll-margin-top: 16px; }
    .syarat { padding-left: 20px; }
  </style>
</head>
<body>
<div class="bar-atas">
  <div class="bar-atas-isi">
    <p>Selamat datang, <strong><?= esc($u['nama']) ?></strong>!</p>
    <nav class="bar-kanan"><a href="keluar.php">Keluar</a></nav>
  </div>
</div>
<header class="kepala">
  <a href="user_beranda.php" class="logo-tengah"><img src="logo.png" alt="" style="height:44px"><span><?= esc($setting['instansi']) ?></span></a>
  <nav class="menu">
    <a href="#buat">Buat jadwal</a>
    <a href="#alur">Alur donor</a>
    <a href="#profil">Profil</a>
  </nav>
</header>

<main class="konten">
  <div class="hero">
    <div class="tetes"><b><?= esc($gol) ?></b></div>
    <div class="hero-teks">
      <h1>Halo, <?= esc($u['nama']) ?></h1>
      <p><?= $butuh
        ? 'Stok golongan ' . esc($gol) . ' sedang kurang. Donor Anda sangat dibutuhkan.'
        : 'Stok golongan ' . esc($gol) . ' saat ini aman. Terima kasih sudah siap membantu.' ?></p>
      <a href="#buat" class="tombol">Buat jadwal donor</a>
    </div>
  </div>

  <section id="buat">
    <h2>Jadwal dan tempat donor</h2>
    <?php if ($pesan): ?>
      <p class="notif <?= esc($pesan['jenis']) ?>"><?= esc($pesan['teks']) ?></p>
    <?php endif; ?>

    <?php if ($jadwal): ?>
      <form method="post" class="kartu" style="margin-bottom:16px">
        <p><strong><?= tanggalIndo($jadwal['tanggal']) ?>, pukul <?= esc($jadwal['jam']) ?></strong><br><?= esc($jadwal['lokasi']) ?></p>
        <input type="hidden" name="aksi" value="batal">
        <button type="submit" class="tombol bahaya kecil">Batalkan jadwal</button>
      </form>
    <?php endif; ?>

    <form method="post" class="kartu form">
      <label>Tanggal
        <input type="date" name="tanggal" min="<?= date('Y-m-d') ?>" required>
      </label>
      <label>Jam
        <select name="jam" required>
          <?php foreach ($daftarJam as $j): ?><option><?= $j ?></option><?php endforeach; ?>
        </select>
      </label>
      <label class="lebar">Tempat donor
        <select name="lokasi" required>
          <?php foreach ($tempat as $p): ?><option><?= esc($p) ?></option><?php endforeach; ?>
        </select>
      </label>
      <div class="aksi-form">
        <button type="submit" class="tombol"><?= $jadwal ? 'Ubah jadwal' : 'Simpan jadwal' ?></button>
      </div>
    </form>
  </section>

  <section id="alur">
    <h2>Alur donor darah</h2>
    <ol class="alur">
      <li class="kartu"><strong>Daftar</strong><br>Isi formulir di tempat donor.</li>
      <li class="kartu"><strong>Periksa</strong><br>Petugas mengecek tensi dan hemoglobin.</li>
      <li class="kartu"><strong>Donor</strong><br>Pengambilan darah, sekitar 10 menit.</li>
      <li class="kartu"><strong>Istirahat</strong><br>Minum dan makan sebelum pulang.</li>
    </ol>
    <h2>Syarat umum</h2>
    <div class="kartu">
      <ul class="syarat">
        <li>Sehat, usia 17–60 tahun, berat badan minimal 45 kg.</li>
        <li>Jarak dari donor sebelumnya minimal 2 bulan.</li>
        <li>Kelayakan tetap ditentukan petugas PMI.</li>
      </ul>
    </div>
  </section>

  <section id="profil">
    <h2>Profil saya</h2>
    <div class="kartu">
      <dl class="detail">
        <dt>Nama</dt><dd><?= esc($u['nama']) ?></dd>
        <dt>Username</dt><dd><?= esc($u['username']) ?></dd>
        <dt>Golongan darah</dt><dd><?= esc($gol) ?></dd>
        <dt>Nomor HP</dt><dd><?= esc($u['telepon']) ?></dd>
      </dl>
    </div>
  </section>
</main>

</body>
</html>
