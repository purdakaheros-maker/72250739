SELECT j.jadwalId, j.hari, j.waktu, j.kodeMk, m.namaMk, m.sks, j.grup, j.nik, d.namaDosen, j.ruang
FROM jadwal j
INNER JOIN matakuliah m ON j.kodeMk = m.kodeMk
INNER JOIN dosen d ON j.nik = d.nik
<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
cek_login();
cek_role(['dosen']);

if (isset($_GET['hapus'])) {
    try {
        $id = (int)$_GET['hapus'];
        $stmt = mysqli_prepare($conn, "DELETE FROM jadwal WHERE jadwalId = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        set_flash('success', 'Jadwal berhasil dihapus.');
    } catch (mysqli_sql_exception $e) {
        set_flash('danger', 'Gagal menghapus: jadwal sudah diambil mahasiswa di KRS/KHS.');
    }
    header("Location: jadwal.php"); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hari   = trim($_POST['hari']);
    $waktu  = trim($_POST['waktu']);
    $kodeMk = $_POST['kodeMk'];
    $grup   = trim($_POST['grup']);
    $nik    = $_POST['nik'];
    $ruang  = trim($_POST['ruang']);

    if (!empty($_POST['jadwalId'])) {
        $id = (int)$_POST['jadwalId'];
        $stmt = mysqli_prepare($conn, "UPDATE jadwal SET hari=?, waktu=?, kodeMk=?, grup=?, nik=?, ruang=? WHERE jadwalId=?");
        mysqli_stmt_bind_param($stmt, "ssssssi", $hari, $waktu, $kodeMk, $grup, $nik, $ruang, $id);
        mysqli_stmt_execute($stmt);
        set_flash('success', 'Jadwal berhasil diperbarui.');
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO jadwal (hari, waktu, kodeMk, grup, nik, ruang) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssss", $hari, $waktu, $kodeMk, $grup, $nik, $ruang);
        mysqli_stmt_execute($stmt);
        set_flash('success', 'Jadwal berhasil ditambahkan.');
    }
    header("Location: jadwal.php"); exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM jadwal WHERE jadwalId = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$list_mk    = mysqli_query($conn, "SELECT kodeMk, namaMk, sks FROM matakuliah ORDER BY kodeMk");
$list_dosen = mysqli_query($conn, "SELECT nik, namaDosen FROM dosen ORDER BY namaDosen");

$cari = trim($_GET['cari'] ?? '');
$like = "%$cari%";
$sql = "SELECT j.jadwalId, j.hari, j.waktu, j.kodeMk, m.namaMk, m.sks, j.grup, j.nik, d.namaDosen, j.ruang
        FROM jadwal j
        INNER JOIN matakuliah m ON j.kodeMk = m.kodeMk
        INNER JOIN dosen d ON j.nik = d.nik
        WHERE m.namaMk LIKE ? OR d.namaDosen LIKE ? OR j.hari LIKE ?
        ORDER BY j.jadwalId DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);

include '../includes/header.php';
include '../includes/navbar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Data Jadwal Kuliah</h3>
  <div>
    <a href="jadwal.php?tambah=1" class="btn btn-primary btn-sm">+ Tambah Jadwal</a>
    <a href="../laporan/cetak_jadwal.php" target="_blank" class="btn btn-secondary btn-sm">Cetak PDF</a>
  </div>
</div>

<?php if (isset($_GET['tambah']) || $edit): ?>
<div class="card mb-4 shadow-sm"><div class="card-body">
  <h5><?= $edit ? 'Edit Jadwal' : 'Tambah Jadwal' ?></h5>
  <form method="POST" class="row g-3">
    <input type="hidden" name="jadwalId" value="<?= htmlspecialchars($edit['jadwalId'] ?? '') ?>">
    <div class="col-md-6">
      <label class="form-label">Matakuliah</label>
      <select name="kodeMk" class="form-select" required>
        <option value="">-- Pilih Matakuliah --</option>
        <?php while ($mk = mysqli_fetch_assoc($list_mk)): ?>
          <option value="<?= $mk['kodeMk'] ?>" <?= (($edit['kodeMk'] ?? '') === $mk['kodeMk']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($mk['kodeMk'] . ' - ' . $mk['namaMk'] . ' (' . $mk['sks'] . ' SKS)') ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label">Dosen Pengampu</label>
      <select name="nik" class="form-select" required>
        <option value="">-- Pilih Dosen --</option>
        <?php while ($ds = mysqli_fetch_assoc($list_dosen)): ?>
          <option value="<?= $ds['nik'] ?>" <?= (($edit['nik'] ?? '') === $ds['nik']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($ds['nik'] . ' - ' . $ds['namaDosen']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Hari</label>
      <select name="hari" class="form-select" required>
        <?php foreach (['Senin','Selasa','Rabu','Kamis','Jumat'] as $h): ?>
          <option value="<?= $h ?>" <?= (($edit['hari'] ?? '') === $h) ? 'selected' : '' ?>><?= $h ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Waktu</label>
      <input type="text" name="waktu" maxlength="11" class="form-control" value="<?= htmlspecialchars($edit['waktu'] ?? '07:30-10:00') ?>" required>
    </div>
    <div class="col-md-2">
      <label class="form-label">Grup</label>
      <input type="text" name="grup" maxlength="1" class="form-control" value="<?= htmlspecialchars($edit['grup'] ?? 'A') ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Ruang</label>
      <input type="text" name="ruang" maxlength="25" class="form-control" value="<?= htmlspecialchars($edit['ruang'] ?? '') ?>" required>
    </div>
    <div class="col-12">
      <button type="submit" class="btn btn-success btn-sm">Simpan Jadwal</button>
      <a href="jadwal.php" class="btn btn-outline-secondary btn-sm">Batal</a>
    </div>
  </form>
</div></div>
<?php endif; ?>

<form method="GET" class="row g-2 mb-3">
  <div class="col-md-4"><input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari Matakuliah / Dosen / Hari..." value="<?= htmlspecialchars($cari) ?>"></div>
  <div class="col-auto"><button class="btn btn-outline-primary btn-sm">Cari</button></div>
</form>

<div class="table-responsive bg-white shadow-sm rounded">
<table class="table table-bordered table-hover mb-0">
  <thead class="table-light"><tr><th>#</th><th>Hari</th><th>Waktu</th><th>Kode</th><th>Matakuliah</th><th>SKS</th><th>Grup</th><th>Dosen</th><th>Ruang</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php $no = 1; while ($r = mysqli_fetch_assoc($data)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($r['hari']) ?></td>
      <td><?= htmlspecialchars($r['waktu']) ?></td>
      <td><?= htmlspecialchars($r['kodeMk']) ?></td>
      <td><?= htmlspecialchars($r['namaMk']) ?></td>
      <td><?= htmlspecialchars($r['sks']) ?></td>
      <td><?= htmlspecialchars($r['grup']) ?></td>
      <td><?= htmlspecialchars($r['namaDosen']) ?></td>
      <td><?= htmlspecialchars($r['ruang']) ?></td>
      <td>
        <a href="jadwal.php?edit=<?= $r['jadwalId'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="jadwal.php?hapus=<?= $r['jadwalId'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus jadwal ini?')">Hapus</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
</div>
<?php include '../includes/footer.php'; ?>