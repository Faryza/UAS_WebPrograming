<?php
session_start();

// Cek session
if (!isset($_SESSION['user_aktif'])) {
    header("Location: login.php");
    exit;
}

require 'koneksi.php';

// Ambil data kategori untuk dropdown
$kategori_query = mysqli_query($conn, "SELECT * FROM kategori");
// Ambil data merk untuk dropdown
$merk_query = mysqli_query($conn, "SELECT * FROM merk");

// Logika ketika form di-submit
if (isset($_POST['submit'])) {
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $id_kategori = $_POST['id_kategori'];
    $id_merk = $_POST['id_merk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // Validasi input (Server-side)
    if (empty($nama_produk)) {
        $error = "Nama produk tidak boleh kosong.";
    } elseif (!is_numeric($harga) || $harga < 0) {
        $error = "Harga harus berupa angka dan minimal bernilai 0.";
    } elseif (!is_numeric($stok) || $stok < 0) {
        $error = "Stok harus berupa angka dan minimal bernilai 0.";
    } else {
        // Logika Upload Gambar
        $foto_produk = $_FILES['foto_produk']['name'];
        $tmp_name = $_FILES['foto_produk']['tmp_name'];
        $error_file = $_FILES['foto_produk']['error'];

        if ($error_file === 4) {
            $error = "Pilih gambar terlebih dahulu!";
        } else {
            // Cek ekstensi file (hanya JPG dan PNG diizinkan)
            $ekstensi_diizinkan = ['jpg', 'jpeg', 'png'];
            $x = explode('.', $foto_produk);
            $ekstensi = strtolower(end($x));

            if (!in_array($ekstensi, $ekstensi_diizinkan)) {
                $error = "Format file gambar yang diizinkan hanya JPG/JPEG atau PNG.";
            } else {
                // Generate nama unik untuk mencegah tertimpa
                $nama_file_baru = uniqid() . '.' . $ekstensi;
                
                // Pindahkan file ke folder img/
                if (move_uploaded_file($tmp_name, 'img/' . $nama_file_baru)) {
                    // Masukkan data ke database
                    $query_insert = "INSERT INTO produk (id_kategori, id_merk, nama_produk, harga, stok, foto_produk) 
                                     VALUES ('$id_kategori', '$id_merk', '$nama_produk', '$harga', '$stok', '$nama_file_baru')";
                    
                    if (mysqli_query($conn, $query_insert)) {
                        echo "<script>
                                alert('Data berhasil ditambahkan!');
                                document.location.href = 'index.php';
                              </script>";
                        exit;
                    } else {
                        $error = "Gagal menyimpan data ke database: " . mysqli_error($conn);
                    }
                } else {
                    $error = "Gagal mengupload gambar.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - E-Gadget</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 40px 20px;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        h2 {
            margin-top: 0;
            color: #4a90e2;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #555;
        }
        input[type="text"],
        input[type="number"],
        select,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }
        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus {
            outline: none;
            border-color: #4a90e2;
        }
        .btn-submit {
            background-color: #4a90e2;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            margin-top: 10px;
            transition: background 0.3s;
        }
        .btn-submit:hover {
            background-color: #357abd;
        }
        .btn-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #777;
            text-decoration: none;
        }
        .btn-back:hover {
            color: #333;
            text-decoration: underline;
        }
        .error {
            color: red;
            background-color: #fce4e4;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Tambah Data Produk</h2>

    <?php if (isset($error)) : ?>
        <div class="error"><?= $error; ?></div>
    <?php endif; ?>

    <!-- Enctype multipart/form-data wajib untuk upload file -->
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nama_produk">Nama Produk <span style="color:red;">*</span></label>
            <input type="text" name="nama_produk" id="nama_produk" required value="<?= isset($_POST['nama_produk']) ? htmlspecialchars($_POST['nama_produk']) : '' ?>">
        </div>

        <div class="form-group">
            <label for="id_kategori">Kategori</label>
            <select name="id_kategori" id="id_kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <?php while ($kat = mysqli_fetch_assoc($kategori_query)) : ?>
                    <option value="<?= $kat['id_kategori']; ?>">
                        <?= htmlspecialchars($kat['nama_kategori']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="id_merk">Merk</label>
            <select name="id_merk" id="id_merk" required>
                <option value="">-- Pilih Merk --</option>
                <?php while ($mrk = mysqli_fetch_assoc($merk_query)) : ?>
                    <option value="<?= $mrk['id_merk']; ?>">
                        <?= htmlspecialchars($mrk['nama_merk']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="harga">Harga (Rp) <span style="color:red;">*</span></label>
            <input type="number" name="harga" id="harga" required min="0" value="<?= isset($_POST['harga']) ? $_POST['harga'] : '' ?>">
        </div>

        <div class="form-group">
            <label for="stok">Stok <span style="color:red;">*</span></label>
            <input type="number" name="stok" id="stok" required min="0" value="<?= isset($_POST['stok']) ? $_POST['stok'] : '' ?>">
        </div>

        <div class="form-group">
            <label for="foto_produk">Foto Produk (JPG/PNG) <span style="color:red;">*</span></label>
            <input type="file" name="foto_produk" id="foto_produk" accept=".jpg,.jpeg,.png" required>
        </div>

        <button type="submit" name="submit" class="btn-submit">Simpan Data</button>
    </form>

    <a href="index.php" class="btn-back">Kembali ke Dashboard</a>
</div>

</body>
</html>
