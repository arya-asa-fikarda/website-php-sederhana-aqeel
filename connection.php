<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "website-php-sederhana-aqeel";

// Untuk membuat koneksi database
$conn = new mysqli($servername, $username, $password, $database);

// Untuk membuat kondisi pesan koneksi gagal
if($conn->connect_error) {
    die("Koneksi Gagal:" . $conn->connect_error);
}
// Untuk membuat pesan koneksi berhasil
echo "Koneksi Berhasil!";

?>