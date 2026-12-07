<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_login();
cek_role(['dosen']);

$res = mysqli_query($conn, "SELECT * FROM dosen ORDER BY nik");
$rows = "";
$no = 1;
while ($r = mysqli_fetch_assoc($res)) {
    $rows .= "<tr><td>{$no}</td><td>{$r['nik']}</td><td>" . htmlspecialchars($r['namaDosen']) . "</td></tr>";
    $no++;
}
$tabel = "<table class='data'><thead><tr><th width='30'>No</th><th width='90'>NIK</th><th>Nama Dosen</th></tr></thead><tbody>{$rows}</tbody></table>";
render_pdf('LAPORAN DATA DOSEN', $tabel, mysqli_num_rows($res) . ' Dosen', 'laporan_dosen.pdf');
?>