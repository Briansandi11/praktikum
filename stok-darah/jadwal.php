<?php
require 'fungsi_user.php';
wajibLogin(); // khusus admin

db()->exec('CREATE TABLE IF NOT EXISTS jadwal_donor (user_id INT PRIMARY KEY, tanggal DATE NOT NULL, jam VARCHAR(5) NOT NULL, lokasi VARCHAR(80) NOT NULL)');
$sql = 'SELECT j.*, a.nama, a.golongan, a.telepon FROM jadwal_donor j JOIN akun_user a ON a.id = j.user_id';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = db()->prepare($sql . ' WHERE j.user_id = ?');
    $q->execute([(int) kiriman('id')]);
    $j = $q->fetch();

    if ($j) {
        db()->beginTransaction();
        $h = db()->prepare('DELETE FROM jadwal_donor WHERE user_id = ?');
        $h->execute([$j['user_id']]);

        // Sudah donor: masuk ke data donor (1 kantong), stok ikut bertambah
        if (kiriman('aksi') === 'selesai' && $h->rowCount() === 1) {
            tambahDonor(['nama' => $j['nama'], 'golongan' => $j['golongan'], 'jumlah' => 1,
                'tanggal' => date('Y-m-d'), 'lokasi' => $j['lokasi']]);
            setPesan('Donor dicatat, stok sudah bertambah.');
        } else {
            setPesan('Jadwal dihapus.');
        }
        db()->commit();
    }
    pindah('jadwal.php');
}

$daftar = db()->query($sql . ' ORDER BY j.tanggal, j.jam')->fetchAll();

$judul = 'Jadwal donor';
$menuAktif = 'jadwal';
include 'header.php';
?>

<div class="kartu">
  <div class="tabel-bungkus">
    <table>
      <thead>
        <tr><th>Nama</th><th>Golongan</th><th>No. HP</th><th>Tanggal</th><th>Jam</th><th>Tempat</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php if (!$daftar): ?>
          <tr><td colspan="7" class="kosong">Belum ada jadwal dari user.</td></tr>
        <?php endif; ?>
        <?php foreach ($daftar as $d): ?>
          <tr>
            <td><?= esc($d['nama']) ?></td>
            <td><span class="lencana"><?= esc($d['golongan']) ?></span></td>
            <td><?= esc($d['telepon']) ?></td>
            <td><?= tanggalIndo($d['tanggal']) ?></td>
            <td><?= esc($d['jam']) ?></td>
            <td><?= esc($d['lokasi']) ?></td>
            <td class="aksi">
              <form method="post">
                <input type="hidden" name="id" value="<?= $d['user_id'] ?>">
                <input type="hidden" name="aksi" value="selesai">
                <button type="submit" class="tombol kecil">Sudah donor</button>
              </form>
              <form method="post" class="form-hapus">
                <input type="hidden" name="id" value="<?= $d['user_id'] ?>">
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