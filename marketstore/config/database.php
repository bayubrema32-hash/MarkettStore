<?php
// Konfigurasi Database
// Ganti dengan kredensial dari Hostinger cPanel

$db_host = "localhost";      // atau nama host dari Hostinger
$db_user = "username";       // GANTI dengan username MySQL dari Hostinger
$db_pass = "password";       // GANTI dengan password MySQL dari Hostinger
$db_name = "marketstore_db"; // GANTI dengan nama database dari Hostinger

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>
