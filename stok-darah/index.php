<?php
require 'fungsi.php';

// Pengunjung yang belum login sebagai admin melihat profil web
if (empty($_SESSION['login'])) {
    include 'profil_web.php';
    exit;
}
wajibLogin();

$setting = ambilSetting();
$semua = semuaDonor();
$stok = hitungStok($semua);
$menipis = count(array_filter($stok, fn($jumlah) => $jumlah < $setting['minimum']));

// Pencarian & filter dari alamat, contoh: index.php?cari=budi&golongan=O%2B
$cari = dariUrl('cari');
$golongan = dariUrl('golongan');

$hasil = array_filter($semua, function ($d) use ($cari, $golongan) {
    $cocokNama = $cari === '' || stripos($d['nama'], $cari) !== false;
    $cocokGolongan = $golongan === '' || $d['golongan'] === $golongan;
    return $cocokNama && $cocokGolongan;
});
usort($hasil, fn($a, $b) => strcmp($b['tanggal'], $a['tanggal'])); // terbaru di atas

$judul = 'Beranda';
$menuAktif = 'index';
$aksiJudul = '<a href="tambah.php" class="tombol">Tambah data</a>';
include 'header.php';
?>

<div class="ringkasan">
  <div class="kartu"><span class="pudar">Data donor</span><strong><?= count($semua) ?></strong></div>
  <div class="kartu"><span class="pudar">Total kantong</span><strong><?= jumlahKantong($semua) ?></strong></div>
  <div class="kartu"><span class="pudar">Golongan menipis</span><strong><?= $menipis ?></strong></div>
</div>

<div class="kartu">
  <form method="get" class="filter">
    <input type="search" name="cari" value="<?= esc($cari) ?>" placeholder="Cari nama pendonor">
    <select name="golongan" data-otomatis>
      <option value="">Semua golongan</option>
      <?php foreach (GOLONGAN as $g): ?>
        <option value="<?= $g ?>" <?= $golongan === $g ? 'selected' : '' ?>><?= $g ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="tombol">Cari</button>
  </form>

  <div class="tabel-bungkus">
    <table>
      <thead>
        <tr><th>No</th><th>Nama</th><th>Golongan</th><th>Kantong</th><th>Tanggal</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php if (!$hasil): ?>
          <tr><td colspan="6" class="kosong">Data tidak ditemukan. Ubah kata kunci atau tambah data baru.</td></tr>
        <?php endif; ?>

        <?php foreach ($hasil as $no => $d): ?>
          <tr>
            <td><?= $no + 1 ?></td>
            <td><?= esc($d['nama']) ?></td>
            <td><span class="lencana"><?= $d['golongan'] ?></span></td>
            <td><?= $d['jumlah'] ?></td>
            <td><?= tanggalIndo($d['tanggal']) ?></td>
            <td class="aksi">
              <a href="detail.php?id=<?= $d['id'] ?>" class="tombol garis kecil">Detail</a>
              <a href="edit.php?id=<?= $d['id'] ?>" class="tombol garis kecil">Edit</a>
              <form method="post" action="hapus.php" class="form-hapus">
                <input type="hidden" name="id" value="<?= $d['id'] ?>">
                <button type="submit" class="tombol bahaya kecil">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>