<?php
require 'fungsi_user.php';

// Sudah login? langsung ke halaman masing-masing
if (!empty($_SESSION['login'])) pindah('index.php');
if (userAktif()) pindah('user_beranda.php');

// Belum memilih peran: tampilkan pilihan
if (dariUrl('peran') !== 'admin') {
    bukaHalaman('Sistem Stok Darah'); ?>
    <style>.login { background: #fcf0f0 url(latar.jpg) center / cover; }</style>
    <p class="pudar">Masuk sebagai siapa?</p>
    <a href="login.php?peran=admin" class="tombol penuh">Admin</a>
    <a href="user_login.php" class="tombol garis penuh">User (pendonor)</a>
    <?php tutupHalaman();
    exit;
}

$galat = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = ambilUser();
    $username = kiriman('username');
    $password = kiriman('password', false);

    if ($username === $user['username'] && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        pindah('index.php');
    }
    $galat = 'Username atau password salah. Coba lagi.';
}

bukaHalaman('Login Admin'); ?>
    <p class="pudar">Masuk untuk mengelola data donor dan stok darah.</p>
    <label>Username
      <input type="text" name="username" value="<?= esc($username) ?>" required autocomplete="username">
    </label>
    <label>Password
      <input type="password" name="password" required autocomplete="current-password">
    </label>
    <p class="error" role="alert"><?= esc($galat) ?></p>
    <button type="submit" class="tombol penuh">Masuk</button>
    <p class="pudar">Akun demo: admin / admin123</p>
    <p class="pudar"><a href="login.php">Kembali pilih peran</a></p>
<?php tutupHalaman();
