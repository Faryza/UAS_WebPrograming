<?php
session_start();

// Cek session
if (!isset($_SESSION['user_aktif'])) {
    header("Location: login.php");
    exit;
}

require 'koneksi.php';

// Ambil ID dari URL
$id_produk = isset($_GET['id']) ? $_GET['id'] : 0;

// Query data produk berdasarkan ID
$query_produk = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = '$id_produk'");
if (mysqli_num_rows($query_produk) == 0) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}
$data = mysqli_fetch_assoc($query_produk);

// Ambil data kategori dan merk untuk dropdown
$kategori_query = mysqli_query($conn, "SELECT * FROM kategori");
$merk_query = mysqli_query($conn, "SELECT * FROM merk");

// Logika ketika form di-submit
if (isset($_POST['submit'])) {
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $id_kategori = $_POST['id_kategori'];
    $id_merk = $_POST['id_merk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $foto_lama = $_POST['foto_lama'];

    // Validasi input
    if (empty($nama_produk)) {
        $error = "Nama produk tidak boleh kosong.";
    } elseif (!is_numeric($harga) || $harga < 0) {
        $error = "Harga harus berupa angka dan minimal bernilai 0.";
    } elseif (!is_numeric($stok) || $stok < 0) {
        $error = "Stok harus berupa angka dan minimal bernilai 0.";
    } else {
        // Cek apakah user mengupload gambar baru
        if ($_FILES['foto_produk']['error'] === 4) {
            // Tidak upload gambar baru, gunakan foto lama
            $foto_produk = $foto_lama;
        } else {
            // Upload gambar baru
            $nama_file = $_FILES['foto_produk']['name'];
            $tmp_name = $_FILES['foto_produk']['tmp_name'];
            
            // Cek ekstensi
            $ekstensi_diizinkan = ['jpg', 'jpeg', 'png'];
            $x = explode('.', $nama_file);
            $ekstensi = strtolower(end($x));

            if (!in_array($ekstensi, $ekstensi_diizinkan)) {
                $error = "Format file gambar yang diizinkan hanya JPG/JPEG atau PNG.";
            } else {
                // Generate nama baru & pindahkan
                $foto_produk = uniqid() . '.' . $ekstensi;
                move_uploaded_file($tmp_name, 'img/' . $foto_produk);

                // Hapus foto lama jika ada
                if (file_exists('img/' . $foto_lama) && $foto_lama != '') {
                    unlink('img/' . $foto_lama);
                }
            }
        }

        // Jika tidak ada error (dari proses upload/validasi)
        if (!isset($error)) {
            // Update data di database
            $query_update = "UPDATE produk SET 
                                id_kategori = '$id_kategori',
                                id_merk = '$id_merk',
                                nama_produk = '$nama_produk',
                                harga = '$harga',
                                stok = '$stok',
                                foto_produk = '$foto_produk'
                             WHERE id_produk = '$id_produk'";
                             
            if (mysqli_query($conn, $query_update)) {
                echo "<script>
                        alert('Data berhasil diubah!');
                        document.location.href = 'index.php';
                      </script>";
                exit;
            } else {
                $error = "Gagal mengubah data: " . mysqli_error($conn);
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
    <title>Edit Produk - E-Gadget</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f6; margin: 0; padding: 40px 20px; color: #333; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #f39c12; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 500; color: #555; }
        input[type="text"], input[type="number"], select, input[type="file"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        input[type="text"]:focus, input[type="number"]:focus, select:focus { outline: none; border-color: #f39c12; }
        .btn-submit { background-color: #f39c12; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: 600; width: 100%; margin-top: 10px; transition: background 0.3s; }
        .btn-submit:hover { background-color: #d68910; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #777; text-decoration: none; }
        .btn-back:hover { color: #333; text-decoration: underline; }
        .error { color: red; background-color: #fce4e4; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px; }
        .img-preview { width: 100px; height: auto; border-radius: 4px; border: 1px solid #ddd; margin-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Data Produk</h2>

    <?php if (isset($error)) : ?>
        <div class="error"><?= $error; ?></div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($data['foto_produk']); ?>">

        <div class="form-group">
            <label for="nama_produk">Nama Produk <span style="color:red;">*</span></label>
            <input type="text" name="nama_produk" id="nama_produk" required value="<?= htmlspecialchars(isset($_POST['nama_produk']) ? $_POST['nama_produk'] : $data['nama_produk']); ?>">
        </div>

        <div class="form-group">
            <label for="id_kategori">Kategori</label>
            <select name="id_kategori" id="id_kategori" required>
                <?php while ($kat = mysqli_fetch_assoc($kategori_query)) : ?>
                    <option value="<?= $kat['id_kategori']; ?>" <?= ($data['id_kategori'] == $kat['id_kategori']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($kat['nama_kategori']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="id_merk">Merk</label>
            <select name="id_merk" id="id_merk" required>
                <?php while ($mrk = mysqli_fetch_assoc($merk_query)) : ?>
                    <option value="<?= $mrk['id_merk']; ?>" <?= ($data['id_merk'] == $mrk['id_merk']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($mrk['nama_merk']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="harga">Harga (Rp) <span style="color:red;">*</span></label>
            <input type="number" name="harga" id="harga" required min="0" value="<?= isset($_POST['harga']) ? $_POST['harga'] : $data['harga'] ?>">
        </div>

        <div class="form-group">
            <label for="stok">Stok <span style="color:red;">*</span></label>
            <input type="number" name="stok" id="stok" required min="0" value="<?= isset($_POST['stok']) ? $_POST['stok'] : $data['stok'] ?>">
        </div>

        <div class="form-group">
            <label for="foto_produk">Ganti Foto Produk (Kosongkan jika tidak ingin mengubah)</label>
            <input type="file" name="foto_produk" id="foto_produk" accept=".jpg,.jpeg,.png">
            <?php if($data['foto_produk']): ?>
                <div>
                    <img src="img/<?= htmlspecialchars($data['foto_produk']); ?>" class="img-preview" alt="Foto Lama">
                </div>
            <?php endif; ?>
        </div>

        <button type="submit" name="submit" class="btn-submit">Update Data</button>
    </form>

    <a href="index.php" class="btn-back">Kembali ke Dashboard</a>
</div>

</body>
</html>
