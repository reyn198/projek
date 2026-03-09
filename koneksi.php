<?php
// File: koneksi.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "praktikum_web";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
// echo "Koneksi berhasil"; // Hapus tanda // di depan echo untuk tes koneksi
?>