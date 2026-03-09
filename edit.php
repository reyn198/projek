<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data produk lama berdasarkan ID
$result = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
</head>
<body>
    <h1>Edit Produk</h1>
    <form action="proses_edit.php" method="post">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <label>Kode Produk (Tidak bisa diubah):</label><br>
        <input type="text" name="kode_produk" value="<?php echo $row['kode_produk']; ?>" readonly><br><br>

        <label>Nama Produk:</label><br>
        <input type="text" name="nama_produk" value="<?php echo $row['nama_produk']; ?>" required><br><br>

        <label>Harga (Rp):</label><br>
        <input type="number" name="harga" value="<?php echo $row['harga']; ?>" required><br><br>

        <label>Stok:</label><br>
        <input type="number" name="stok" value="<?php echo $row['stok']; ?>" required><br><br>

        <label>Deskripsi:</label><br>
        <textarea name="deskripsi"><?php echo $row['deskripsi']; ?></textarea><br><br>

        <button type="submit">Update Data</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>