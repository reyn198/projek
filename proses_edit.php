<?php
// File: proses_edit.php
include 'koneksi.php';

// Menangkap semua data dari form edit
$id    = $_POST['id'];
$nama  = $_POST['nama_produk'];
$harga = $_POST['harga'];
$stok  = $_POST['stok'];
$desc  = $_POST['deskripsi'];

// Update database untuk semua field
$sql = "UPDATE produk SET 
        nama_produk='$nama', 
        harga='$harga', 
        stok='$stok', 
        deskripsi='$desc' 
        WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>