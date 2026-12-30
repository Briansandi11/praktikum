<?php
require 'fungsi.php';
wajibLogin();

$id = (int) dariUrl('id');
$nilai = cariDonor($id); // isi form = data lama

if (!$nilai) {
    setPesan('Data tidak ditemukan.', 'galat');
    pindah('index.php');
}

$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nilai = bacaFormDonor();
    $galat = cekDonor($nilai);

    if ($galat === '') {
        ubahDonor($id, $nilai);

        setPesan('Perubahan berhasil disimpan.');
        pindah('index.php');
    }
}

$judul = 'Edit data';
$menuAktif = 'index';
$tombol = 'Simpan perubahan';
include 'header.php';
include 'form_donor.php';
include 'footer.php';
