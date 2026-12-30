<?php
require 'fungsi_user.php';

$n = ['nama' => '', 'username' => '', 'golongan' => '', 'telepon' => ''];
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($n as $kunci => $isi) $n[$kunci] = kiriman($kunci);
    $password = kiriman('password', false);
    $kata = strtolower(kiriman('pemulihan'));

    if ($n['nama'] === '' || strlen($n['nama']) > 60) {
        $galat = 'Nama wajib diisi (maksimal 60 karakter).';
    } elseif (!preg_match('/^\w{3,30}$/', $n['username'])) {
        $galat = 'Username 3-30 karakter: huruf, angka, atau garis bawah.';
    } elseif (!in_array($n['golongan'], GOLONGAN, true)) {
        $galat = 'Pilih golongan darah.';
    } elseif (!preg_match('/^[0-9]{8,15}$/', $n['telepon'])) {
        $galat = 'Nomor HP harus 8-15 angka.';
    } elseif (strlen($password) < 6) {
        $galat = 'Password minimal 6 karakter.';
    } elseif ($password !== kiriman('ulangi', false)) {
        $galat = 'Ulangi password tidak sama.';
    } elseif (strlen($kata) < 3) {
        $galat = 'Kata pemulihan minimal 3 karakter.';
    } elseif (cariUser($n['username'])) {
        $galat = 'Username sudah dipakai.';
    } else {
        $q = db()->prepare('INSERT INTO akun_user (username, password, pemulihan, nama, golongan, telepon) VALUES (?, ?, ?, ?, ?, ?)');
        $q->execute([$n['username'], password_hash($password, PASSWORD_DEFAULT),
            password_hash($kata, PASSWORD_DEFAULT), $n['nama'], $n['golongan'], $n['telepon']]);
        setPesan('Pendaftaran berhasil. Silakan masuk.');
        pindah('user_login.php');
    }
}

bukaHalaman('Daftar Akun'); ?>
    <label>Nama lengkap
      <input type="text" name="nama" value="<?= esc($n['nama']) ?>" required maxlength="60">
    </label>
    <label>Username
      <input type="text" name="username" value="<?= esc($n['username']) ?>" required maxlength="30">
    </label>
    <label>Golongan darah
      <select name="golongan" required>
        <option value="">Pilih golongan</option>
        <?php foreach (GOLONGAN as $g): ?>
          <option <?= $n['golongan'] === $g ? 'selected' : '' ?>><?= $g ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Nomor HP
      <input type="tel" name="telepon" value="<?= esc($n['telepon']) ?>" required maxlength="15">
    </label>
    <label>Password
      <input type="password" name="password" required minlength="6" autocomplete="new-password">
    </label>
    <label>Ulangi password
      <input type="password" name="ulangi" required minlength="6" autocomplete="new-password">
    </label>
    <label>Kata pemulihan (untuk lupa password)
      <input type="text" name="pemulihan" required minlength="3" placeholder="Contoh: nama sahabat kecil">
    </label>
    <p class="error" role="alert"><?= esc($galat) ?></p>
    <button type="submit" class="tombol penuh">Daftar</button>
    <p class="pudar">Sudah punya akun? <a href="user_login.php">Masuk</a></p>
<?php tutupHalaman();
