<?php
/* Form data donor, dipakai bersama oleh tambah.php dan edit.php.
   Variabel yang dibutuhkan: $nilai (isi form), $galat (pesan error), $tombol (teks tombol simpan) */
?>
<?php if ($galat !== ''): ?>
  <p class="notif galat" role="alert"><?= esc($galat) ?></p>
<?php endif; ?>

<form method="post" class="kartu form">
  <label>Nama pendonor
    <input type="text" name="nama" value="<?= esc($nilai['nama']) ?>" required maxlength="60">
  </label>

  <label>Golongan darah
    <select name="golongan" required>
      <option value="">Pilih golongan</option>
      <?php foreach (GOLONGAN as $g): ?>
        <option value="<?= $g ?>" <?= $nilai['golongan'] === $g ? 'selected' : '' ?>><?= $g ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  <label>Jumlah kantong
    <input type="number" name="jumlah" value="<?= esc($nilai['jumlah']) ?>" min="1" max="10" required>
  </label>

  <label>Tanggal donor
    <input type="date" name="tanggal" value="<?= esc($nilai['tanggal']) ?>" required>
  </label>

  <label class="lebar">Lokasi donor
    <input type="text" name="lokasi" value="<?= esc($nilai['lokasi']) ?>" required maxlength="80">
  </label>

  <div class="aksi-form">
    <a href="index.php" class="tombol garis">Batal</a>
    <button type="submit" class="tombol"><?= esc($tombol) ?></button>
  </div>
</form>
