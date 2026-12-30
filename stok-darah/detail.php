<?php
require 'fungsi.php';
wajibLogin();

$d = cariDonor((int) dariUrl('id'));

if (!$d) {
    setPesan('Data tidak ditemukan.', 'galat');
    pindah('index.php');
}

$judul = 'Detail data';
$menuAktif = 'index';
include 'header.php';
?>

<div class="kartu">
  <dl class="detail">
    <dt>Nama pendonor</dt><dd><?= esc($d['nama']) ?></dd>
    <dt>Golongan darah</dt><dd><?= $d['golongan'] ?></dd>
    <dt>Jumlah kantong</dt><dd><?= $d['jumlah'] ?></dd>
    <dt>Tanggal donor</dt><dd><?= tanggalIndo($d['tanggal']) ?></dd>
    <dt>Lokasi donor</dt><dd><?= esc($d['lokasi']) ?></dd>
  </dl>

  <div class="aksi-form">
    <a href="index.php" class="tombol garis">Kembali</a>
    <a href="edit.php?id=<?= $d['id'] ?>" class="tombol">Edit data</a>
    <form method="post" action="hapus.php" class="form-hapus">
      <input type="hidden" name="id" value="<?= $d['id'] ?>">
      <button type="submit" class="tombol bahaya">Hapus data</button>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
