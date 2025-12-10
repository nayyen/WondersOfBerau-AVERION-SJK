<?php
// Konfigurasi Database Sesuai environment di docker-compose.yml
define('DB_SERVER', 'AVERIONdbserver'); // Ini adalah nama container service MariaDB
define('DB_USERNAME', 'appuser');
define('DB_PASSWORD', 'secret123');
define('DB_NAME', 'wondersofberau');

// Koneksi ke database
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}

// Fungsi escape data
function escape_data($conn, $data) {
    return $conn->real_escape_string($data);
}