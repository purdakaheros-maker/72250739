<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_login();
cek_role(['akademik']);

$jml_mhs = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM mahasiswa"))[0];
$jml_reg = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM registrasi"))[0];

include '../includes/header.php';
include '../includes/navbar.php';
?>
<h3 class="mb-4">Dashboard Biro Akademik</h3>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card shadow-sm"><div class="card-body">
      <h6 class="text-muted">Total Mahasiswa</h6>
      <h2><?= $jml_mhs ?></h2>
      <a href="mahasiswa.php" class="btn btn-sm btn-primary mt-2">Kelola Mahasiswa</a>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm"><div class="card-body">
      <h6 class="text-muted">Total Registrasi</h6>
      <h2><?= $jml_reg ?></h2>
      <a href="registrasi.php" class="btn btn-sm btn-primary mt-2">Kelola Registrasi</a>
    </div></div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>