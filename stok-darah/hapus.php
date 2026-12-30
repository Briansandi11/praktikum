<?php
require 'fungsi.php';
wajibLogin();

// Halaman ini hanya memproses kiriman form, bukan untuk dibuka langsung
if ($_SERVER['REQUEST_METHOD'] !== 'POST') pindah('index.php');

$id = (int) kiriman('id');

if (!cariDonor($id)) {
    setPesan('Data tidak ditemukan.', 'galat');
    pindah('index.php');
}

hapusDonor($id);

setPesan('Data berhasil dihapus.');
pindah('index.php');
