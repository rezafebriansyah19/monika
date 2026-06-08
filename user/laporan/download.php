<?php
require_once __DIR__ . '/../../config/auth.php';
checkLogin();

require_once __DIR__ . '/../../controller/LaporanController.php';
$lapCtrl = new LaporanController();
$id = $_GET['id'] ?? 0;
$data = $lapCtrl->detail($id);

if (!$data) {
    die("Data tidak ditemukan.");
}

$html = '
<!DOCTYPE html>
<html>
<head>
    <title>Laporan MONIKA</title>
    <style>
        body { font-family: sans-serif; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .content { margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        .total { font-weight: bold; background-color: #e9ecef; }
        .footer { margin-top: 50px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>SISTEM MONIKA</h2>
        <p>Monitoring Indikator Kinerja</p>
    </div>
    
    <div class="content">
        <h3>Laporan Capaian Kinerja</h3>
        <p>ID Laporan: #LAP-' . $data['id'] . '</p>
        <p>Tanggal Cetak: ' . date('d/m/Y H:i') . '</p>
        
        <table>
            <tr>
                <th width="30%">Nama Pegawai</th>
                <td>' . $data['nama'] . '</td>
            </tr>
            <tr>
                <th>Provinsi</th>
                <td>' . $data['nama_provinsi'] . '</td>
            </tr>
            <tr>
                <th>Kriteria 1</th>
                <td>' . number_format($data['kriteria1'], 2) . '</td>
            </tr>
            <tr>
                <th>Kriteria 2</th>
                <td>' . number_format($data['kriteria2'], 2) . '</td>
            </tr>
            <tr>
                <th>Kriteria 3</th>
                <td>' . number_format($data['kriteria3'], 2) . '</td>
            </tr>
            <tr class="total">
                <th>Total Capaian</th>
                <td>' . number_format($data['kriteria1'] + $data['kriteria2'] + $data['kriteria3'], 2) . '</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Dicetak secara sistem oleh MONIKA</p>
        <br><br><br>
        <p>( ____________________ )</p>
    </div>
</body>
</html>
';

// Jika DomPDF aktif:
/*
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("Laporan_MONIKA_" . $data['id'] . ".pdf", ["Attachment" => true]);
*/

// Untuk keperluan demo jika DomPDF belum terpasang, tampilkan HTML-nya saja
echo $html;
echo '<script>window.print();</script>'; // Trigger print dialog sebagai alternatif sederhana
?>
