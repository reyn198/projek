<?php
// File: hapus.php
include 'koneksi.php';

// Mengambil ID yang dikirim melalui URL saat tombol 'Hapus' diklik
$id = $_GET['id'];

// Perintah SQL untuk menghapus data produk berdasarkan ID
$sql = "DELETE FROM produk WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    // Jika berhasil dihapus, langsung kembali ke index.php
    header("Location: index.php");
} else {
    // Jika gagal, tampilkan pesan error
    echo "Error: " . mysqli_error($conn);
}
?>