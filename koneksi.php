<?php
// koneksi.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_gadget_bay"; // Database name as requested

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
