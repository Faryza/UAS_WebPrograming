<?php
session_start();

// Cek session
if (!isset($_SESSION['user_aktif'])) {
    header("Location: login.php");
    exit;
}

require 'koneksi.php';

// Ambil ID
$id_produk = isset($_GET['id']) ? $_GET['id'] : 0;

// Query untuk mengambil nama file gambar
$query_gambar = mysqli_query($conn, "SELECT foto_produk FROM produk WHERE id_produk = '$id_produk'");
$data = mysqli_fetch_assoc($query_gambar);

if ($data) {
    // Hapus file fisik gambar jika ada
    $foto_produk = $data['foto_produk'];
    if (file_exists('img/' . $foto_produk) && $foto_produk != '') {
        unlink('img/' . $foto_produk);
    }
    
    // Hapus data dari database
    $query_delete = "DELETE FROM produk WHERE id_produk = '$id_produk'";
    if (mysqli_query($conn, $query_delete)) {
        echo "<script>
                alert('Data berhasil dihapus!');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . mysqli_error($conn) . "');
                document.location.href = 'index.php';
              </script>";
    }
} else {
    echo "<script>
            alert('Data tidak ditemukan!');
            document.location.href = 'index.php';
          </script>";
}
?>
