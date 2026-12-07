<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_login();
cek_role(['dosen']);

$jml_mk  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM matakuliah"))[0];
$jml_dsn = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM dosen"))[0];
$jml_jdw = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM jadwal"))[0];

include '../includes/header.php';
include '../includes/navbar.php';
?>
<h3 class="mb-4">Dashboard Dosen</h3>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card shadow-sm"><div class="card-body">
      <h6 class="text-muted">Total Matakuliah</h6>
      <h2><?= $jml_mk ?></h2>
      <a href="matakuliah.php" class="btn btn-sm btn-primary mt-2">Kelola Matakuliah</a>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm"><div class="card-body">
      <h6 class="text-muted">Total Dosen</h6>
      <h2><?= $jml_dsn ?></h2>
      <a href="data_dosen.php" class="btn btn-sm btn-primary mt-2">Kelola Dosen</a>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm"><div class="card-body">
      <h6 class="text-muted">Total Jadwal</h6>
      <h2><?= $jml_jdw ?></h2>
      <a href="jadwal.php" class="btn btn-sm btn-primary mt-2">Kelola Jadwal</a>
    </div></div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>