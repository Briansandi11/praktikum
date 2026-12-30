<?php
require 'fungsi_user.php';
if (userAktif()) pindah('user_beranda.php');

$galat = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = kiriman('username');
    $u = cariUser($username);

    if ($u && password_verify(kiriman('password', false), $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['id'];
        pindah('user_beranda.php');
    }
    $galat = 'Username atau password salah. Coba lagi.';
}

bukaHalaman('Login User'); ?>
    <label>Username
      <input type="text" name="username" value="<?= esc($username) ?>" required autocomplete="username">
    </label>
    <label>Password
      <input type="password" name="password" required autocomplete="current-password">
    </label>
    <p class="error" role="alert"><?= esc($galat) ?></p>
    <button type="submit" class="tombol penuh">Masuk</button>
    <p class="pudar"><a href="lupa_password.php">Lupa password?</a></p>
    <p class="pudar">Belum punya akun? <a href="register.php">Daftar</a></p>
    <p class="pudar"><a href="login.php">Kembali pilih peran</a></p>
<?php tutupHalaman();
