<?php $role = $_SESSION['role'] ?? ''; ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../index.php">SIA 2026</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="../index.php">Dashboard</a></li>
        <?php if ($role === 'akademik'): ?>
          <li class="nav-item"><a class="nav-link" href="../akademik/mahasiswa.php">Mahasiswa</a></li>
          <li class="nav-item"><a class="nav-link" href="../akademik/registrasi.php">Registrasi</a></li>
        <?php elseif ($role === 'dosen'): ?>
          <li class="nav-item"><a class="nav-link" href="../dosen/matakuliah.php">Matakuliah</a></li>
          <li class="nav-item"><a class="nav-link" href="../dosen/data_dosen.php">Dosen</a></li>
          <li class="nav-item"><a class="nav-link" href="../dosen/jadwal.php">Jadwal</a></li>
          <li class="nav-item"><a class="nav-link" href="../dosen/nilai_krs.php">Nilai KRS</a></li>
        <?php elseif ($role === 'mahasiswa'): ?>
          <li class="nav-item"><a class="nav-link" href="../mahasiswa/registrasi_krs.php">Isi KRS</a></li>
          <li class="nav-item"><a class="nav-link" href="../mahasiswa/lihat_krs.php">Lihat KRS/KHS</a></li>
        <?php endif; ?>
      </ul>
      <span class="navbar-text text-white me-3">
        <?= htmlspecialchars($_SESSION['username'] ?? '') ?> (<?= htmlspecialchars($role) ?>)
      </span>
      <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>
<div class="container">
<?php flash_message(); ?>