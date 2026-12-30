<?php
require 'fungsi_user.php';

$galat = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = kiriman('username');
    $u = cariUser($username);
    $baru = kiriman('password', false);

    if (!$u || !password_verify(strtolower(kiriman('pemulihan')), $u['pemulihan'])) {
        $galat = 'Username atau kata pemulihan salah.';
    } elseif (strlen($baru) < 6) {
        $galat = 'Password baru minimal 6 karakter.';
    } else {
        $q = db()->prepare('UPDATE akun_user SET password = ? WHERE id = ?');
        $q->execute([password_hash($baru, PASSWORD_DEFAULT), $u['id']]);
        setPesan('Password berhasil diganti. Silakan masuk.');
        pindah('user_login.php');
    }
}

bukaHalaman('Lupa Password'); ?>
    <label>Username
      <input type="text" name="username" value="<?= esc($username) ?>" required>
    </label>
    <label>Kata pemulihan
      <input type="text" name="pemulihan" required>
    </label>
    <label>Password baru
      <input type="password" name="password" required minlength="6" autocomplete="new-password">
    </label>
    <p class="error" role="alert"><?= esc($galat) ?></p>
    <button type="submit" class="tombol penuh">Ganti password</button>
    <p class="pudar"><a href="user_login.php">Kembali ke login</a></p>
<?php tutupHalaman();
