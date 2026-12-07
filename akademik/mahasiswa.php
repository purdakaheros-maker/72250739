<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_login();
cek_role(['akademik']);

// Hapus data
if (isset($_GET['hapus'])) {
    try {
        $stmt = mysqli_prepare($conn, "DELETE FROM mahasiswa WHERE nim = ?");
        mysqli_stmt_bind_param($stmt, "s", $_GET['hapus']);
        mysqli_stmt_execute($stmt);
        set_flash('success', 'Data mahasiswa berhasil dihapus.');
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', 'Gagal menghapus: mahasiswa masih memiliki data registrasi/KRS.');
    }
    header("Location: mahasiswa.php"); exit;
}

// Simpan Tambah / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim  = trim($_POST['nim']);
    $nama = trim($_POST['nama']);
    $kota = trim($_POST['kota']) ?: 'Yogyakarta';
    try {
        if ($_POST['mode'] === 'edit') {
            $stmt = mysqli_prepare($conn, "UPDATE mahasiswa SET nama=?, kota=? WHERE nim=?");
            mysqli_stmt_bind_param($stmt, "sss", $nama, $kota,$nim);
            mysqli_stmt_execute($stmt);
            set_flash('success', 'Data mahasiswa berhasil diperbarui.');
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO mahasiswa (nim, nama, kota) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $nim, $nama,$kota);
            mysqli_stmt_execute($stmt);
            set_flash('success', 'Data mahasiswa berhasil ditambahkan.');
        }
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', 'Gagal menyimpan: NIM sudah terdaftar atau tidak valid.');
    }
    header("Location: mahasiswa.php"); exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM mahasiswa WHERE nim = ?");
    mysqli_stmt_bind_param($stmt, "s", $_GET['edit']);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$cari = trim($_GET['cari'] ?? '');
$like = "%$cari%";
$stmt = mysqli_prepare($conn, "SELECT * FROM mahasiswa WHERE nim LIKE ? OR nama LIKE ? OR kota LIKE ? ORDER BY nim");
mysqli_stmt_bind_param($stmt, "sss", $like, $like,$like);
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Data Mahasiswa</h3>
  <div>
    <a href="mahasiswa.php?tambah=1" class="btn btn-primary btn-sm">+ Tambah Baru</a>
    <a href="../laporan/cetak_mahasiswa.php" target="_blank" class="btn btn-secondary btn-sm">Cetak PDF</a>
  </div>
</div>

<?php if (isset($_GET['tambah']) || $edit): ?>
<div class="card mb-4 shadow-sm"><div class="card-body">
  <h5><?= $edit ? 'Edit Mahasiswa' : 'Tambah Mahasiswa' ?></h5>
  <form method="POST" class="row g-3">
    <input type="hidden" name="mode" value="<?= $edit ? 'edit' : 'tambah' ?>">
    <div class="col-md-3">
      <label class="form-label">NIM (8 karakter)</label>
      <input type="text" name="nim" maxlength="8" class="form-control" value="<?= htmlspecialchars($edit['nim'] ?? '') ?>" <?= $edit ? 'readonly' : 'required' ?>>
    </div>
    <div class="col-md-5">
      <label class="form-label">Nama Mahasiswa</label>
      <input type="text" name="nama" maxlength="35" class="form-control" value="<?= htmlspecialchars($edit['nama'] ?? '') ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Kota</label>
      <input type="text" name="kota" maxlength="25" class="form-control" value="<?= htmlspecialchars($edit['kota'] ?? 'Yogyakarta') ?>" required>
    </div>
    <div class="col-12">
      <button type="submit" class="btn btn-success btn-sm">Simpan</button>
      <a href="mahasiswa.php" class="btn btn-outline-secondary btn-sm">Batal</a>
    </div>
  </form>
</div></div>
<?php endif; ?>

<form method="GET" class="row g-2 mb-3">
  <div class="col-md-4"><input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari NIM / Nama / Kota..." value="<?= htmlspecialchars($cari) ?>"></div>
  <div class="col-auto"><button class="btn btn-outline-primary btn-sm">Cari</button></div>
</form>

<div class="table-responsive bg-white shadow-sm rounded">
<table class="table table-bordered table-hover mb-0">
  <thead class="table-light"><tr><th>#</th><th>NIM</th><th>Nama Mahasiswa</th><th>Kota</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php $no = 1; while ($r = mysqli_fetch_assoc($data)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($r['nim']) ?></td>
      <td><?= htmlspecialchars($r['nama']) ?></td>
      <td><?= htmlspecialchars($r['kota']) ?></td>
      <td>
        <a href="mahasiswa.php?edit=<?= urlencode($r['nim']) ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="mahasiswa.php?hapus=<?= urlencode($r['nim']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
</div>
<?php include '../includes/footer.php'; ?>