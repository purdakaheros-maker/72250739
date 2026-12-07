<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_login();
cek_role(['dosen']);

if (isset($_GET['hapus'])) {
    try {
        $stmt = mysqli_prepare($conn, "DELETE FROM matakuliah WHERE kodeMk = ?");
        mysqli_stmt_bind_param($stmt, "s", $_GET['hapus']);
        mysqli_stmt_execute($stmt);
        set_flash('success', 'Data matakuliah berhasil dihapus.');
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', 'Gagal menghapus: matakuliah masih dipakai di tabel jadwal.');
    }
    header("Location: matakuliah.php"); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kodeMk']);
    $nama = trim($_POST['namaMk']);
    $sks  = (int)$_POST['sks'];
    try {
        if ($_POST['mode'] === 'edit') {
            $stmt = mysqli_prepare($conn, "UPDATE matakuliah SET namaMk=?, sks=? WHERE kodeMk=?");
            mysqli_stmt_bind_param($stmt, "sis", $nama, $sks, $kode);
            mysqli_stmt_execute($stmt);
            set_flash('success', 'Data matakuliah berhasil diperbarui.');
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO matakuliah (kodeMk, namaMk, sks) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssi", $kode, $nama, $sks);
            mysqli_stmt_execute($stmt);
            set_flash('success', 'Data matakuliah berhasil ditambahkan.');
        }
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', 'Gagal menyimpan: Kode MK sudah ada atau tidak valid.');
    }
    header("Location: matakuliah.php"); exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM matakuliah WHERE kodeMk = ?");
    mysqli_stmt_bind_param($stmt, "s", $_GET['edit']);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$cari = trim($_GET['cari'] ?? '');
$like = "%$cari%";
$stmt = mysqli_prepare($conn, "SELECT * FROM matakuliah WHERE kodeMk LIKE ? OR namaMk LIKE ? ORDER BY kodeMk");
mysqli_stmt_bind_param($stmt, "ss", $like, $like);
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Data Matakuliah</h3>
  <div>
    <a href="matakuliah.php?tambah=1" class="btn btn-primary btn-sm">+ Tambah Baru</a>
    <a href="../laporan/cetak_matakuliah.php" target="_blank" class="btn btn-secondary btn-sm">Cetak PDF</a>
  </div>
</div>

<?php if (isset($_GET['tambah']) || $edit): ?>
<div class="card mb-4 shadow-sm"><div class="card-body">
  <h5><?= $edit ? 'Edit Matakuliah' : 'Tambah Matakuliah' ?></h5>
  <form method="POST" class="row g-3">
    <input type="hidden" name="mode" value="<?= $edit ? 'edit' : 'tambah' ?>">
    <div class="col-md-3">
      <label class="form-label">Kode MK (6 karakter)</label>
      <input type="text" name="kodeMk" maxlength="6" class="form-control" value="<?= htmlspecialchars($edit['kodeMk'] ?? '') ?>" <?= $edit ? 'readonly' : 'required' ?>>
    </div>
    <div class="col-md-7">
      <label class="form-label">Nama Matakuliah</label>
      <input type="text" name="namaMk" maxlength="40" class="form-control" value="<?= htmlspecialchars($edit['namaMk'] ?? '') ?>" required>
    </div>
    <div class="col-md-2">
      <label class="form-label">SKS</label>
      <input type="number" name="sks" min="1" max="6" class="form-control" value="<?= htmlspecialchars($edit['sks'] ?? 3) ?>" required>
    </div>
    <div class="col-12">
      <button type="submit" class="btn btn-success btn-sm">Simpan</button>
      <a href="matakuliah.php" class="btn btn-outline-secondary btn-sm">Batal</a>
    </div>
  </form>
</div></div>
<?php endif; ?>

<form method="GET" class="row g-2 mb-3">
  <div class="col-md-4"><input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari Kode / Nama Matakuliah..." value="<?= htmlspecialchars($cari) ?>"></div>
  <div class="col-auto"><button class="btn btn-outline-primary btn-sm">Cari</button></div>
</form>

<div class="table-responsive bg-white shadow-sm rounded">
<table class="table table-bordered table-hover mb-0">
  <thead class="table-light"><tr><th>#</th><th>Kode MK</th><th>Nama Matakuliah</th><th>SKS</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php $no = 1; while ($r = mysqli_fetch_assoc($data)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($r['kodeMk']) ?></td>
      <td><?= htmlspecialchars($r['namaMk']) ?></td>
      <td><?= htmlspecialchars($r['sks']) ?></td>
      <td>
        <a href="matakuliah.php?edit=<?= urlencode($r['kodeMk']) ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="matakuliah.php?hapus=<?= urlencode($r['kodeMk']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
</div>
<?php include '../includes/footer.php'; ?>