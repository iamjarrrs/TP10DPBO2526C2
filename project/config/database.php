<?php

/*
 * File: config/database.php
 * Peran: menyiapkan koneksi database.
 *
 * Catatan MVVM:
 * - File ini bukan Model/View/ViewModel, tapi pendukung.
 * - Tugasnya membuat objek koneksi PDO ($pdo).
 * - $pdo nanti dipakai oleh class-class Model untuk menjalankan query SQL.
 */

// Alamat server database (biasanya 'localhost' di XAMPP).
$host = 'localhost';
// Nama database yang dipakai aplikasi.
$database = 'perpustakaan_mvvm';
// Username database.
$username = 'root';
// Password database (kosong di default XAMPP).
$password = '';

// DSN = alamat lengkap koneksi MySQL dengan charset utf8mb4.
$dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";

// Membuat objek PDO untuk koneksi ke database.
// Objek ini akan di-include oleh index.php lalu diberikan ke Model.
$pdo = new PDO($dsn, $username, $password, [
    // Jika ada error SQL, lempar exception supaya mudah dilacak.
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    // Hasil query default berupa array asosiatif (key = nama kolom).
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
