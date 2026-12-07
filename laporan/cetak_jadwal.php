SELECT j.jadwalId, j.hari, j.waktu, j.kodeMk, m.namaMk, m.sks, j.grup, j.nik, d.namaDosen, j.ruang
FROM jadwal j
INNER JOIN matakuliah m ON j.kodeMk = m.kodeMk
INNER JOIN dosen d ON j.nik = d.nik
<?php
require_once '../config/koneksi.php';
require_once '../config/helper.php';
require_once 'pdf_engine.php';
cek_login();
cek_role(['dosen']);

$sql = "SELECT j.hari, j.waktu, j.kodeMk, m.namaMk, m.sks, j.grup, j.nik, d.namaDosen, j.ruang
        FROM jadwal j
        INNER JOIN matakuliah m ON j.kodeMk = m.kodeMk
        INNER JOIN dosen d ON j.nik = d.nik
        ORDER BY j.hari, j.waktu";
$res = mysqli_query($conn, $sql);
$rows = "";
$no = 1;
while ($r = mysqli_fetch_assoc($res)) {
    $rows .= "<tr>
        <td>{$no}</td><td>{$r['hari']}</td><td>{$r['waktu']}</td><td>{$r['kodeMk']}</td>
        <td>" . htmlspecialchars($r['namaMk']) . "</td><td>{$r['sks']}</td><td>{$r['grup']}</td>
        <td>{$r['nik']}</td><td>" . htmlspecialchars($r['namaDosen']) . "</td><td>" . htmlspecialchars($r['ruang']) . "</td>
    </tr>";
    $no++;
}
$tabel = "<table class='data'><thead><tr>
    <th>No</th><th>Hari</th><th>Waktu</th><th>Kode</th><th>Nama Mata Kuliah</th>
    <th>SKS</th><th>Grup</th><th>NIK</th><th>Nama Dosen</th><th>Ruang</th>
</tr></thead><tbody>{$rows}</tbody></table>";
render_pdf('LAPORAN JADWAL PERKULIAHAN', $tabel, mysqli_num_rows($res) . ' Kelas', 'laporan_jadwal.pdf', 'landscape');
?>