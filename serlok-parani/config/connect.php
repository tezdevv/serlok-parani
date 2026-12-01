
<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "serpa_db";

// Membuat koneksi ke database
$conn = mysqli_connect($host, $user, $password, $database);

// Memeriksa koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Mengatur charset
mysqli_set_charset($conn, "utf8mb4");
?>
