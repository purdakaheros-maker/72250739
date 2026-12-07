<?php
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
} elseif (file_exists(__DIR__ . '/../vendor/dompdf/autoload.inc.php')) {
    require_once __DIR__ . '/../vendor/dompdf/autoload.inc.php';
} else {
    die('Library DOMPDF belum terpasang di folder vendor/.');
}

use Dompdf\Dompdf;
use Dompdf\Options;

function render_pdf($judul, $tabel_html, $total_data, $nama_file = 'laporan.pdf', $orientasi = 'portrait') {
    $logo_path = __DIR__ . '/../assets/img/logo_ukdw.png';
    $logo_tag  = '';
    if (file_exists($logo_path)) {
        $ext  = pathinfo($logo_path, PATHINFO_EXTENSION);
        $b64  = base64_encode(file_get_contents($logo_path));
        $logo_tag = "<img src='data:image/{$ext};base64,{$b64}' width='65'>";
    }

    $tgl_cetak = date('d F Y');
    $html = "
    <!DOCTYPE html>
    <html>
    <head>
      <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #000; }
        .kop { width: 100%; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 14px; }
        .kop td { vertical-align: middle; }
        .judul { text-align: center; font-size: 14px; font-weight: bold; margin: 10px 0 14px 0; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        table.data th, table.data td { border: 1px solid #333; padding: 5px 6px; text-align: left; }
        table.data th { background-color: #f0f0f0; }
        .ttd { width: 100%; margin-top: 20px; }
      </style>
    </head>
    <body>
      <table class='kop'>
        <tr>
          <td width='75'>{$logo_tag}</td>
          <td align='center'>
            <div style='font-size:14px; font-weight:bold;'>UNIVERSITAS KRISTEN DUTA WACANA YOGYAKARTA</div>
            <div style='font-size:12px; font-weight:bold;'>FAKULTAS TEKNOLOGI INFORMASI - PRODI SISTEM INFORMASI</div>
            <div style='font-size:10px;'>Jl. dr. Wahidin Sudirohusodo No. 5-25, Yogyakarta 55224</div>
          </td>
        </tr>
      </table>

      <div class='judul'>{$judul}</div>
      {$tabel_html}

      <table class='ttd'>
        <tr>
          <td width='60%' valign='top'>
            Dicetak pada: {$tgl_cetak}<br>
            Total Data: {$total_data}
          </td>
          <td width='40%' align='center' valign='top'>
            Yogyakarta, {$tgl_cetak}<br>
            Ketua Program Studi Sistem Informasi<br><br><br><br>
            ( ________________________ )
          </td>
        </tr>
      </table>
    </body>
    </html>";

    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', $orientasi);
    $dompdf->render();
    $dompdf->stream($nama_file, ['Attachment' => false]);
    exit;
}
?>