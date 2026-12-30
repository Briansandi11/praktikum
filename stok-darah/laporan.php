<?php
require 'fungsi.php';
wajibLogin();

// Bulan dari alamat (laporan.php?bulan=2026-12); kalau tidak valid pakai bulan ini
$bulan = dariUrl('bulan');
if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
    $bulan = date('Y-m');
}

$dataBulan = array_filter(semuaDonor(), fn($d) => strpos($d['tanggal'], $bulan) === 0);

$judul = 'Laporan bulanan';
$menuAktif = 'laporan';
include 'header.php';
?>

<div class="kartu">
  <form method="get" class="pilih-bulan">
    <label>Pilih bulan
      <input type="month" name="bulan" value="<?= $bulan ?>" data-otomatis>
    </label>
  </form>

  <h2>Laporan <?= bulanIndo($bulan) ?></h2>

  <div class="ringkasan">
    <div class="kartu"><span class="pudar">Jumlah donor</span><strong><?= count($dataBulan) ?></strong></div>
    <div class="kartu"><span class="pudar">Jumlah kantong</span><strong><?= jumlahKantong($dataBulan) ?></strong></div>
  </div>

  <div class="tabel-bungkus">
    <table>
      <thead>
        <tr><th>Golongan</th><th>Jumlah donor</th><th>Jumlah kantong</th></tr>
      </thead>
      <tbody>
        <?php foreach (GOLONGAN as $g):
          $item = array_filter($dataBulan, fn($d) => $d['golongan'] === $g);
        ?>
          <tr>
            <td><span class="lencana"><?= $g ?></span></td>
            <td><?= count($item) ?></td>
            <td><?= jumlahKantong($item) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>
