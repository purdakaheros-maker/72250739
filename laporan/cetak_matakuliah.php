<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_login();
cek_role(['dosen']);

$res = mysqli_query($conn, "SELECT * FROM matakuliah ORDER BY kodeMk");
$rows = "";
$no = 1;
while ($r = mysqli_fetch_assoc($res)) {
    $rows .= "<tr><td>{$no}</td><td>{$r['kodeMk']}</td><td>" . htmlspecialchars($r['namaMk']) . "</td><td>{$r['sks']}</td></tr>";
    $no++;
}
$tabel = "<table class='data'><thead><tr><th width='30'>No</th><th width='70'>Kode MK</th><th>Nama Matakuliah</th><th width='40'>SKS</th></tr></thead><tbody>{$rows}</tbody></table>";
render_pdf('LAPORAN DATA MATAKULIAH', $tabel, mysqli_num_rows($res) . ' Matakuliah', 'laporan_matakuliah.pdf');
?>