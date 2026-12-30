<?php
/* ==========================================================
   koneksi.php — Sambungan ke database MySQL (XAMPP)
   Ubah nilai di bawah ini kalau pengaturan MySQL Anda berbeda.
   ========================================================== */

const DB_HOST = 'localhost';
const DB_NAMA = 'db_stok_darah';
const DB_USER = 'root';
const DB_PASS = '';   // bawaan XAMPP: kosong

// Satu sambungan dipakai bersama oleh semua fungsi
function db() {
    static $db = null;

    if ($db === null) {
        try {
            $db = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAMA . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            exit('Tidak bisa terhubung ke database. Pastikan MySQL di XAMPP menyala dan file database/stok_darah.sql sudah diimport.');
        }
    }
    return $db;
}
