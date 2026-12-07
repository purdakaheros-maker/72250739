<?php
require_once 'config/koneksi.php';
$pass = password_hash('123456', PASSWORD_DEFAULT);
mysqli_query($conn, "INSERT IGNORE INTO users (username, password, role, ref_id) VALUES
    ('admin', '$pass', 'akademik', NULL),
    ('20E0001', '$pass', 'dosen', '20E0001'),
    ('72220001', '$pass', 'mahasiswa', '72220001')");
echo "Akun berhasil dibuat (password: 123456). Hapus file ini setelah dijalankan!";
?>