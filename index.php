<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk - Praktikum Web</title>
    <style>
        /* Mengambil gaya CSS modern dari awal chat */
        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        h1 {
            color: #2c3e50;
            margin-top: 0;
            font-size: 24px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        .btn-tambah {
            display: inline-block;
            background-color: #2ecc71;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin-bottom: 20px;
            transition: background 0.3s;
        }

        .btn-tambah:hover {
            background-color: #27ae60;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            overflow: hidden;
            border-radius: 8px;
            margin-top: 10px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #edf2f7;
        }

        th {
            background-color: #f8fafc;
            color: #64748b;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
        }

        tr:hover {
            background-color: #f1f5f9;
        }

        .btn-action {
            text-decoration: none;
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
        }

        .edit {
            color: #3498db;
            border: 1px solid #3498db;
        }

        .edit:hover {
            background: #3498db;
            color: white;
        }

        .hapus {
            color: #e74c3c;
            border: 1px solid #e74c3c;
            margin-left: 5px;
        }

        .hapus:hover {
            background: #e74c3c;
            color: white;
        }

        .deskripsi-text {
            color: #7f8c8d;
            font-size: 13px;
            max-width: 200px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Daftar Produk</h1>
    
    <a href="tambah.php" class="btn-tambah">+ Tambah Produk Baru</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Kode</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include 'koneksi.php';

            $sql = "SELECT * FROM produk";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>".$row['id']."</td>
                        <td><strong>".$row['kode_produk']."</strong></td>
                        <td>".$row['nama_produk']."</td>
                        <td><span style='color: #27ae60; font-weight: bold;'>Rp ".number_format($row['harga'], 0, ',', '.')."</span></td>
                        <td>".$row['stok']."</td>
                        <td class='deskripsi-text'>".$row['deskripsi']."</td>
                        <td>
                            <a href='edit.php?id=".$row['id']."' class='btn-action edit'>Edit</a> 
                            <a href='hapus.php?id=".$row['id']."' class='btn-action hapus' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Hapus</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>Belum ada data produk.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>