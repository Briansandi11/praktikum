<?php
require 'fungsi.php';
wajibLogin();

$nilai = ambilSetting();
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nilai = [
        'instansi' => kiriman('instansi'),
        'minimum'  => (int) kiriman('minimum'),
    ];

    if ($nilai['instansi'] === '' || strlen($nilai['instansi']) > 40) {
        $galat = 'Nama instansi wajib diisi (maksimal 40 karakter).';
    } elseif ($nilai['minimum'] < 1 || $nilai['minimum'] > 100) {
        $galat = 'Batas minimum harus antara 1 dan 100.';
    } else {
        simpanSetting($nilai);

        setPesan('Setting berhasil disimpan.');
        pindah('setting.php');
    }
}

$judul = 'Setting';
$menuAktif = 'setting';
include 'header.php';
?>

<?php if ($galat !== ''): ?>
  <p class="notif galat" role="alert"><?= esc($galat) ?></p>
<?php endif; ?>

<form method="post" class="kartu form">
  <label class="lebar">Nama instansi
    <input type="text" name="instansi" value="<?= esc($nilai['instansi']) ?>" required maxlength="40">
  </label>
  <label>Batas minimum stok (kantong)
    <input type="number" name="minimum" value="<?= esc($nilai['minimum']) ?>" min="1" max="100" required>
  </label>

  <div class="aksi-form">
    <button type="submit" class="tombol">Simpan setting</button>
  </div>
</form>

<?php include 'footer.php'; ?>
