<?php
require 'fungsi.php';
wajibLogin();

// Isi awal form
$nilai = ['nama' => '', 'golongan' => '', 'jumlah' => 1, 'tanggal' => date('Y-m-d'), 'lokasi' => ''];
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nilai = bacaFormDonor();
    $galat = cekDonor($nilai);

    if ($galat === '') {
        tambahDonor($nilai);

        setPesan('Data berhasil ditambahkan.');
        pindah('index.php');
    }
}

$judul = 'Tambah data';
$menuAktif = 'index';
$tombol = 'Simpan data';
include 'header.php';
include 'form_donor.php';
include 'footer.php';
