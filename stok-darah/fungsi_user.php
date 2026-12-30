<?php
/* Fungsi khusus user (pendonor). Sesi user terpisah dari admin. */
require_once __DIR__ . '/fungsi.php';

function cariUser($username) {
    $q = db()->prepare('SELECT * FROM akun_user WHERE username = ?');
    $q->execute([$username]);
    return $q->fetch() ?: null;
}

function userAktif() {
    $q = db()->prepare('SELECT * FROM akun_user WHERE id = ?');
    $q->execute([$_SESSION['user_id'] ?? 0]);
    return $q->fetch() ?: null;
}

// Bagian atas halaman login, daftar, dan lupa password
function bukaHalaman($judul) {
    $pesan = ambilPesan(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($judul) ?> - Sistem Stok Darah</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="login">
  <form method="post" class="kartu login-kartu">
    <img src="logo.png" alt="" style="height:90px;margin:0 auto">
    <h1><?= esc($judul) ?></h1>
    <?php if ($pesan): ?>
      <p class="notif <?= esc($pesan['jenis']) ?>"><?= esc($pesan['teks']) ?></p>
    <?php endif;
}

function tutupHalaman() {
    echo '</form></main></body></html>';
}
