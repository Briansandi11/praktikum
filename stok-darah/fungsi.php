<?php

date_default_timezone_set('Asia/Jakarta');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

require __DIR__ . '/koneksi.php';

const GOLONGAN = ['A', 'B', 'AB', 'O'];
const NAMA_BULAN = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
];


/* ---------- 1. Data donor (tabel donor) ---------- */

// Semua data donor, terbaru di atas
function semuaDonor() {
    return db()->query('SELECT * FROM donor ORDER BY tanggal DESC, id DESC')->fetchAll();
}

// Satu data donor berdasarkan id, atau null kalau tidak ada
function cariDonor($id) {
    $q = db()->prepare('SELECT * FROM donor WHERE id = ?');
    $q->execute([$id]);
    return $q->fetch() ?: null;
}

function tambahDonor($d) {
    $q = db()->prepare('INSERT INTO donor (nama, golongan, jumlah, tanggal, lokasi) VALUES (?, ?, ?, ?, ?)');
    $q->execute([$d['nama'], $d['golongan'], $d['jumlah'], $d['tanggal'], $d['lokasi']]);
}

function ubahDonor($id, $d) {
    $q = db()->prepare('UPDATE donor SET nama = ?, golongan = ?, jumlah = ?, tanggal = ?, lokasi = ? WHERE id = ?');
    $q->execute([$d['nama'], $d['golongan'], $d['jumlah'], $d['tanggal'], $d['lokasi'], $id]);
}

function hapusDonor($id) {
    db()->prepare('DELETE FROM donor WHERE id = ?')->execute([$id]);
}


/* ---------- 2. Pengguna & setting (tabel pengguna, setting) ---------- */

function ambilUser() {
    return db()->query('SELECT * FROM pengguna WHERE id = 1')->fetch();
}

function simpanUser($u) {
    $q = db()->prepare('UPDATE pengguna SET nama = ?, email = ?, password = ? WHERE id = 1');
    $q->execute([$u['nama'], $u['email'], $u['password']]);
}

function ambilSetting() {
    $s = db()->query('SELECT instansi, minimum FROM setting WHERE id = 1')->fetch();
    return ['instansi' => $s['instansi'], 'minimum' => (int) $s['minimum']];
}

function simpanSetting($s) {
    $q = db()->prepare('UPDATE setting SET instansi = ?, minimum = ? WHERE id = 1');
    $q->execute([$s['instansi'], $s['minimum']]);
}


/* ---------- 3. Sesi, pindah halaman, pesan ---------- */

function pindah($url) {
    header('Location: ' . $url);
    exit;
}

function wajibLogin() {
    if (empty($_SESSION['login'])) pindah('login.php');
}

// Pesan singkat yang tampil sekali di halaman berikutnya
function setPesan($teks, $jenis = 'sukses') {
    $_SESSION['pesan'] = ['teks' => $teks, 'jenis' => $jenis];
}

function ambilPesan() {
    $pesan = $_SESSION['pesan'] ?? null;
    unset($_SESSION['pesan']);
    return $pesan;
}


/* ---------- 4. Membaca kiriman form & alamat ---------- */

// Mengamankan teks sebelum dicetak ke HTML
function esc($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Nilai dari form (POST); password jangan dipotong spasinya
function kiriman($kunci, $potong = true) {
    $nilai = $_POST[$kunci] ?? '';
    if (!is_string($nilai)) return '';
    return $potong ? trim($nilai) : $nilai;
}

// Nilai dari alamat (GET), contoh: index.php?cari=budi
function dariUrl($kunci) {
    $nilai = $_GET[$kunci] ?? '';
    return is_string($nilai) ? trim($nilai) : '';
}


/* ---------- 5. Data donor: validasi form ---------- */

function bacaFormDonor() {
    return [
        'nama'     => kiriman('nama'),
        'golongan' => kiriman('golongan'),
        'jumlah'   => (int) kiriman('jumlah'),
        'tanggal'  => kiriman('tanggal'),
        'lokasi'   => kiriman('lokasi'),
    ];
}

// Hasilnya teks error, atau '' kalau semua data sudah benar
function cekDonor($d) {
    if ($d['nama'] === '' || $d['lokasi'] === '')   return 'Nama dan lokasi wajib diisi.';
    if (strlen($d['nama']) > 60 || strlen($d['lokasi']) > 80) return 'Nama atau lokasi terlalu panjang.';
    if (!in_array($d['golongan'], GOLONGAN, true))  return 'Pilih golongan darah terlebih dahulu.';
    if ($d['jumlah'] < 1 || $d['jumlah'] > 10)      return 'Jumlah kantong harus antara 1 dan 10.';

    $tanggal = DateTime::createFromFormat('Y-m-d', $d['tanggal']);
    if (!$tanggal || $tanggal->format('Y-m-d') !== $d['tanggal']) return 'Tanggal donor tidak valid.';

    return '';
}


/* ---------- 6. Stok & format tampilan ---------- */

function jumlahKantong($daftar) {
    return array_sum(array_column($daftar, 'jumlah'));
}

// Stok per golongan = total kantong dari semua data
function hitungStok($daftar) {
    $stok = array_fill_keys(GOLONGAN, 0);
    foreach ($daftar as $d) {
        $stok[$d['golongan']] += $d['jumlah'];
    }
    return $stok;
}
function statusStok($jumlah, $minimum) {
    if ($jumlah <= 0)       return ['label' => 'Kosong',       'kelas' => 'habis'];
    if ($jumlah < $minimum) return ['label' => 'Stok menipis', 'kelas' => 'menipis'];
    return                         ['label' => 'Stok aman',    'kelas' => 'aman'];
}

function tanggalIndo($iso) {
    [$tahun, $bulan, $hari] = explode('-', $iso);
    return (int) $hari . ' ' . NAMA_BULAN[(int) $bulan - 1] . ' ' . $tahun;
}

function bulanIndo($bulan) { // contoh: 2026-12 -> Desember 2026
    [$tahun, $nomor] = explode('-', $bulan);
    return NAMA_BULAN[(int) $nomor - 1] . ' ' . $tahun;
}

function inisial($nama) {
    return function_exists('mb_substr')
        ? mb_strtoupper(mb_substr($nama, 0, 1))
        : strtoupper(substr($nama, 0, 1));
}
