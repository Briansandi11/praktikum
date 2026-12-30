<?php
require 'fungsi.php';
wajibLogin();

$user = ambilUser();
$nilai = ['nama' => $user['nama'], 'email' => $user['email']];
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nilai = ['nama' => kiriman('nama'), 'email' => kiriman('email')];
    $passwordBaru = kiriman('passwordBaru', false);

    if ($nilai['nama'] === '' || strlen($nilai['nama']) > 50) {
        $galat = 'Nama wajib diisi (maksimal 50 karakter).';
    } elseif (!filter_var($nilai['email'], FILTER_VALIDATE_EMAIL)) {
        $galat = 'Format email tidak valid.';
    } elseif ($passwordBaru !== '' && strlen($passwordBaru) < 6) {
        $galat = 'Password baru minimal 6 karakter.';
    } else {
        $user['nama'] = $nilai['nama'];
        $user['email'] = $nilai['email'];
        if ($passwordBaru !== '') {
            $user['password'] = password_hash($passwordBaru, PASSWORD_DEFAULT);
        }
        simpanUser($user);

        setPesan('Profil berhasil disimpan.');
        pindah('profil.php');
    }
}

$judul = 'Profil';
$menuAktif = 'profil';
include 'header.php';
?>

<?php if ($galat !== ''): ?>
  <p class="notif galat" role="alert"><?= esc($galat) ?></p>
<?php endif; ?>

<form method="post" class="kartu form">
  <div class="profil-atas lebar">
    <div class="avatar"><?= esc(inisial($user['nama'])) ?></div>
    <div>
      <strong><?= esc($user['nama']) ?></strong><br>
      <span class="pudar">Username: <?= esc($user['username']) ?></span>
    </div>
  </div>

  <label>Nama lengkap
    <input type="text" name="nama" value="<?= esc($nilai['nama']) ?>" required maxlength="50">
  </label>
  <label>Email
    <input type="email" name="email" value="<?= esc($nilai['email']) ?>" required>
  </label>
  <label class="lebar">Password baru (kosongkan jika tidak diganti)
    <input type="password" name="passwordBaru" minlength="6" autocomplete="new-password">
  </label>

  <div class="aksi-form">
    <button type="submit" class="tombol">Simpan profil</button>
  </div>
</form>

<?php include 'footer.php'; ?>
