<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

use Dompdf\Dompdf;

include "../../app/config.php";

// ===============================
// AMBIL FILTER (SAMA DENGAN INDEX)
// ===============================
$cari        = $_GET['cari'] ?? '';
$kategori_id = (int)($_GET['kategori_id'] ?? 0);
$lab_id      = (int)($_GET['lab_id'] ?? 0);

// ===============================
// BUILD WHERE
// ===============================
$where = " WHERE 1=1 ";
if ($cari !== '') {
    $where .= " AND (a.nama_alat LIKE '%$cari%' OR k.keterangan LIKE '%$cari%') ";
}
if ($kategori_id) {
    $where .= " AND a.kategori_id = $kategori_id ";
}
if ($lab_id) {
    $where .= " AND a.lab_id = $lab_id ";
}

// ===============================
// QUERY DATA KERUSAKAN
// ===============================
$sql = "
    SELECT 
        k.*, 
        a.nama_alat,
        kategori.nama_kategori,
        lab.nama_lab
    FROM kerusakan k
    JOIN alat a ON a.id = k.alat_id
    LEFT JOIN kategori ON kategori.id = a.kategori_id
    LEFT JOIN lab ON lab.id = a.lab_id
    $where
    ORDER BY k.id DESC
";

$q = mysqli_query($conn, $sql);

// ===============================
// HTML PDF (STYLE DISAMAKAN)
// ===============================
$html = '
<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 11px;
        color: #333;
    }

    h2 {
        text-align: center;
        margin-bottom: 4px;
        font-size: 16px;
    }

    .subinfo {
        text-align: center;
        font-size: 10px;
        margin-bottom: 18px;
        color: #555;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background-color: #FF6B2C;
        color: white;
        padding: 7px;
        border: 1px solid #ddd;
        font-size: 11px;
    }

    td {
        padding: 6px;
        border: 1px solid #ccc;
        font-size: 10px;
    }

    .center {
        text-align: center;
    }

    .footer {
        margin-top: 22px;
        text-align: center;
        font-style: italic;
        font-size: 9px;
        color: #777;
    }
</style>

<h2>Laporan Kerusakan Alat Laboratorium TI</h2>

<div class="subinfo">
    Dicetak oleh: <strong>' . ($_SESSION['nama'] ?? 'Admin Lab TI') . '</strong><br>
    Tanggal Cetak: <strong>' . date('d/m/Y') . '</strong>
</div>

<table>
<thead>
<tr>
    <th>ID</th>
    <th>Nama Alat</th>
    <th>Kategori</th>
    <th>Labor</th>
    <th>Tanggal</th>
    <th>Keterangan</th>
    <th>Status</th>
    <th>Biaya</th>
</tr>
</thead>
<tbody>
';

// ===============================
// ISI DATA
// ===============================
while ($row = mysqli_fetch_assoc($q)) {

    $status = ucfirst(strtolower($row['status']));

    $html .= "
    <tr>
        <td class='center'>{$row['id']}</td>
        <td>{$row['nama_alat']}</td>
        <td>{$row['nama_kategori']}</td>
        <td>{$row['nama_lab']}</td>
        <td class='center'>{$row['tanggal']}</td>
        <td>{$row['keterangan']}</td>
        <td class='center'>{$status}</td>
        <td class='center'>Rp " . number_format($row['biaya']) . "</td>
    </tr>
    ";
}

$html .= '
</tbody>
</table>

<div class="footer">
    Dokumen ini dihasilkan otomatis oleh Sistem Inventaris Laboratorium TI.
</div>
';

// ===============================
// GENERATE PDF
// ===============================
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$dompdf->stream("laporan_kerusakan_alat.pdf", ["Attachment" => false]);
exit;