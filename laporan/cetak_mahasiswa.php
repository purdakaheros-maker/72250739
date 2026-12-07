<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_login();
cek_role(['akademik']);

$res = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY nim");
$rows = "";
$no = 1;
while ($r = mysqli_fetch_assoc($res)) {
    $rows .= "<tr><td>{$no}</td><td>{$r['nim']}</td><td>" . htmlspecialchars($r['nama']) . "</td><td>" . htmlspecialchars($r['kota']) . "</td></tr>";
    $no++;
}
$tabel = "<table class='data'><thead><tr><th width='30'>No</th><th width='80'>NIM</th><th>Nama Mahasiswa</th><th>Kota</th></tr></thead><tbody>{$rows}</tbody></table>";
render_pdf('LAPORAN DATA MAHASISWA', $tabel, mysqli_num_rows($res) . ' Mahasiswa', 'laporan_mahasiswa.pdf');
?>