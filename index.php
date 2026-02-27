<?php
session_start();

// Cek apakah session user_aktif sudah ada
if (!isset($_SESSION['user_aktif'])) {
    header("Location: login.php");
    exit;
}

require 'koneksi.php';

// Ambil data produk dengan Double JOIN untuk menampilkan nama kategori dan nama merk
$query = "
    SELECT p.*, k.nama_kategori, m.nama_merk 
    FROM produk p
    JOIN kategori k ON p.id_kategori = k.id_kategori
    JOIN merk m ON p.id_merk = m.id_merk
    ORDER BY p.id_produk DESC
";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - E-Gadget</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .header {
            background-color: #4a90e2;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .btn-logout {
            background-color: #e74c3c;
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 500;
            transition: background 0.3s ease;
        }
        .btn-logout:hover {
            background-color: #c0392b;
        }
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .btn-tambah {
            background-color: #2ecc71;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            display: inline-block;
            transition: background 0.3s ease;
        }
        .btn-tambah:hover {
            background-color: #27ae60;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #555;
        }
        tr:hover {
            background-color: #fcfcfc;
        }
        .img-thumbnail {
            width: 80px;
            height: auto;
            border-radius: 4px;
            object-fit: cover;
            border: 1px solid #ddd;
        }
        .action-btns a {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 4px;
            color: white;
            font-size: 14px;
            margin-right: 5px;
            display: inline-block;
        }
        .btn-edit { background-color: #f39c12; }
        .btn-edit:hover { background-color: #d68910; }
        .btn-delete { background-color: #e74c3c; }
        .btn-delete:hover { background-color: #c0392b; }
        .empty-state {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            color: #777;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>E-Gadget Inventory</h1>
        <div class="user-info">
            <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></span>
            <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin ingin logout?');">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="page-header">
            <h2>Daftar Produk</h2>
            <a href="tambah.php" class="btn-tambah">+ Tambah Data</a>
        </div>

        <?php if (mysqli_num_rows($result) > 0) : ?>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Merk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; while ($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td>
                            <?php if($row['foto_produk']): ?>
                                <img src="img/<?= htmlspecialchars($row['foto_produk']); ?>" alt="Foto Produk" class="img-thumbnail">
                            <?php else: ?>
                                <span style="color:#999; font-size: 12px;">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['nama_produk']); ?></td>
                        <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                        <td><?= htmlspecialchars($row['nama_merk']); ?></td>
                        <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><?= $row['stok']; ?></td>
                        <td class="action-btns">
                            <a href="edit.php?id=<?= $row['id_produk']; ?>" class="btn-edit">Edit</a>
                            <a href="hapus.php?id=<?= $row['id_produk']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else : ?>
            <div class="empty-state">
                <p>Belum ada data produk tersedia.</p>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>
