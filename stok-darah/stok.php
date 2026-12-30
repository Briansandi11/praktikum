<?php
require 'fungsi.php';
wajibLogin();

$setting = ambilSetting();
$stok = hitungStok(semuaDonor());

$judul = 'Stok darah';
$menuAktif = 'stok';
include 'header.php';
?>

<p class="pudar">
  Batas minimum: <strong><?= $setting['minimum'] ?></strong> kantong per golongan.
  Ubah batas ini di halaman Setting.
</p>

<div class="grid-stok">
  <?php foreach (GOLONGAN as $g):
  $status = statusStok($stok[$g], $setting['minimum']);
  // Tinggi isi kartu: 100% saat stok sudah 2x batas minimum
  $isi = min(100, round($stok[$g] / ($setting['minimum'] * 2) * 100));
?>
  <div class="kartu stok <?= $status['kelas'] ?>" style="--isi:<?= $isi ?>%">
    <div class="golongan"><?= $g ?></div>
    <div>
      <div class="jumlah"><?= $stok[$g] ?> kantong</div>
      <div class="status"><?= $status['label'] ?></div>
    </div>
  </div>
<?php endforeach; ?>
</div>

<?php include 'footer.php'; ?>
