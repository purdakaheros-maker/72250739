<?php
$host = "localhost"; // contoh: sql208.infinityfree.com (pakai "localhost" jika tes di XAMPP)
$user = "root";            // pakai "root" jika tes di XAMPP
$pass = "";   // kosongkan "" jika tes di XAMPP
$db   = "sia2026";    // pakai "sia2026" jika tes di XAMPP

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "latin1");
?>