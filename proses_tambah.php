<?php
// File: proses_tambah.php
include 'koneksi.php';

$kode  = $_POST['kode_produk'];
$nama  = $_POST['nama_produk'];
$harga = $_POST['harga'];
$stok  = $_POST['stok'];
$desc  = $_POST['deskripsi'];

$sql = "INSERT INTO produk (kode_produk, nama_produk, harga, stok, deskripsi) 
        VALUES ('$kode', '$nama', '$harga', '$stok', '$desc')";

if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>