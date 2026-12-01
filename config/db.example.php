<?php
/**
 * Koneksi PostgreSQL PT Nofo.
 * Isi $password dengan password PostgreSQL lokal di komputer yang menjalankan XAMPP.
 * Jangan unggah atau bagikan file db.php yang berisi password asli.
 */
$host = "localhost";
$port = "5432";
$dbname = "PT NOFO_Database";
$username = "postgres";
$password = "Masukkan Password PostgreSQL Lokal";

try {
    $conn = new PDO(
        "pgsql:host={$host};port={$port};dbname={$dbname}",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    // Detail disimpan di log server, bukan ditampilkan ke pengunjung.
    error_log("Koneksi PostgreSQL PT Nofo gagal: " . $e->getMessage());
    http_response_code(500);
    exit("Koneksi database gagal. Periksa konfigurasi config/db.php dan status PostgreSQL.");
}
