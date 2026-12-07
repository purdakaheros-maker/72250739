<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_login();
cek_role(['dosen']);

if (isset($_GET['hapus'])) {
    try {
        $stmt = mysqli_prepare($conn, "DELETE FROM dosen WHERE nik = ?");
        mysqli_stmt_bind_param($stmt, "s", $_GET['hapus']);
        mysqli_stmt_execute($stmt);
        set_flash('success', 'Data dosen berhasil dihapus.');
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', 'Gagal menghapus: dosen masih mengajar di tabel jadwal.');
    }
    header("Location: data_dosen.php"); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik  = trim($_POST['nik']);
    $nama = trim($_POST['namaDosen']);
    try {
        if ($_POST['mode'] === 'edit') {
            $stmt = mysqli_prepare($conn, "UPDATE dosen SET namaDosen=? WHERE nik=?");
            mysqli_stmt_bind_param($stmt, "ss", $nama, $nik);
            mysqli_stmt_execute($stmt);
            set_flash('success', 'Data dosen berhasil diperbarui.');
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO dosen (nik, namaDosen) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "ss", $nik, $nama);
            mysqli_stmt_execute($stmt);
            set_flash('success', 'Data dosen berhasil ditambahkan.');
        }
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', 'Gagal menyimpan: NIK sudah terdaftar atau tidak valid.');
    }
    header("Location: data_dosen.php"); exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM dosen WHERE nik = ?");
    mysqli_stmt_bind_param($stmt, "s", $_GET['edit']);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$cari = trim($_GET['cari'] ?? '');
$like = "%$cari%";
$stmt = mysqli_prepare($conn, "SELECT * FROM dosen WHERE nik LIKE ? OR namaDosen LIKE ? ORDER BY nik");
mysqli_stmt_bind_param($stmt, "ss", $like, $like);
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Data Dosen</h3>
  <div>
    <a href="data_dosen.php?tambah=1" class="btn btn-primary btn-sm">+ Tambah Baru</a>
    <a href="../laporan/cetak_dosen.php" target="_blank" class="btn btn-secondary btn-sm">Cetak PDF</a>
  </div>
</div>

<?php if (isset($_GET['tambah']) || $edit): ?>
<div class="card mb-4 shadow-sm"><div class="card-body">
  <h5><?= $edit ? 'Edit Dosen' : 'Tambah Dosen' ?></h5>
  <form method="POST" class="row g-3">
    <input type="hidden" name="mode" value="<?= $edit ? 'edit' : 'tambah' ?>">
    <div class="col-md-4">
      <label class="form-label">NIK (7 karakter)</label>
      <input type="text" name="nik" maxlength="7" class="form-control" value="<?= htmlspecialchars($edit['nik'] ?? '') ?>" <?= $edit ? 'readonly' : 'required' ?>>
    </div>
    <div class="col-md-8">
      <label class="form-label">Nama Lengkap & Gelar</label>
      <input type="text" name="namaDosen" maxlength="35" class="form-control" value="<?= htmlspecialchars($edit['namaDosen'] ?? '') ?>" required>
    </div>
    <div class="col-12">
      <button type="submit" class="btn btn-success btn-sm">Simpan</button>
      <a href="data_dosen.php" class="btn btn-outline-secondary btn-sm">Batal</a>
    </div>
  </form>
</div></div>
<?php endif; ?>

<form method="GET" class="row g-2 mb-3">
  <div class="col-md-4"><input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari NIK / Nama Dosen..." value="<?= htmlspecialchars($cari) ?>"></div>
  <div class="col-auto"><button class="btn btn-outline-primary btn-sm">Cari</button></div>
</form>

<div class="table-responsive bg-white shadow-sm rounded">
<table class="table table-bordered table-hover mb-0">
  <thead class="table-light"><tr><th>#</th><th>NIK</th><th>Nama Dosen</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php $no = 1; while ($r = mysqli_fetch_assoc($data)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($r['nik']) ?></td>
      <td><?= htmlspecialchars($r['namaDosen']) ?></td>
      <td>
        <a href="data_dosen.php?edit=<?= urlencode($r['nik']) ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="data_dosen.php?hapus=<?= urlencode($r['nik']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
</div>
<?php include '../includes/footer.php'; ?>