<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_login();
cek_role(['mahasiswa']);

include '../includes/header.php';
include '../includes/navbar.php';
?>
<h3 class="mb-3">Dashboard Mahasiswa</h3>
<div class="card shadow-sm">
  <div class="card-body">
    <p class="mb-3">Selamat datang, NIM <strong><?= htmlspecialchars($_SESSION['ref_id'] ?? $_SESSION['username']) ?></strong>.</p>
    <a href="registrasi_krs.php" class="btn btn-primary btn-sm">Isi / Registrasi KRS</a>
    <a href="lihat_krs.php" class="btn btn-outline-primary btn-sm">Lihat KRS & KHS</a>
  </div>
</div>
<?php include '../includes/footer.php'; ?>