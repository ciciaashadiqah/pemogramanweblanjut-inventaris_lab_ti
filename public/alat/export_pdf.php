<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

use Dompdf\Dompdf;

include "../../app/config.php";

// ===============================
// INPUT SEARCH & SORT
// ===============================
$cari = $_GET['cari'] ?? "";
$sort = $_GET['sort'] ?? "id_desc";

$allowed_sorts = [
    'nama_asc'  => 'alat.nama_alat ASC',
    'nama_desc' => 'alat.nama_alat DESC',
    'stok_asc'  => 'alat.stok ASC',
    'stok_desc' => 'alat.stok DESC',
    'id_desc'   => 'alat.id DESC',
    'id_asc'    => 'alat.id ASC'
];

$order_by = $allowed_sorts[$sort] ?? $allowed_sorts['id_desc'];


// ===============================
// QUERY DATA ALAT
// ===============================
$sql = "
    SELECT alat.*, kategori.nama_kategori, lab.nama_lab
    FROM alat
    LEFT JOIN kategori ON kategori.id = alat.kategori_id
    LEFT JOIN lab ON lab.id = alat.lab_id
    WHERE alat.nama_alat LIKE '%$cari%'
    ORDER BY $order_by
";

$q = mysqli_query($conn, $sql);


// ===============================
// HTML PDF
// ===============================
$html = '

<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 12px;
        color: #333;
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 0px;
        font-weight: bold;
    }

    .subinfo {
        text-align: center;
        margin-bottom: 20px;
        font-size: 11px;
        color: #555;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th {
        background-color: #FF6B2C;
        color: white;
        padding: 7px;
        border: 1px solid #ddd;
        font-size: 12px;
    }

    td {
        padding: 6px;
        border: 1px solid #ccc;
        font-size: 11px;
    }

    .footer {
        margin-top: 25px;
        text-align: center;
        font-style: italic;
        font-size: 10px;
        color: #777;
    }
</style>

<h2>Laporan Data Alat Laboratorium TI</h2>

<div class="subinfo">
    Dicetak oleh: <strong>' . ($_SESSION["nama"] ?? "Admin Lab TI") . '</strong><br>
    Tanggal Cetak: <strong>' . date("d/m/Y") . '</strong>
</div>

<table>
<thead>
<tr>
    <th>ID</th>
    <th>Nama Alat</th>
    <th>Kategori</th>
    <th>Labor</th>
    <th>Stok</th>
    <th>Kondisi</th>
</tr>
</thead>
<tbody>
';

// ===============================
// ISI DATA ALAT
// ===============================
while ($row = mysqli_fetch_assoc($q)) {

    // Normalisasi kondisi (Baik, Rusak, Tidak layak)
    $kondisi = ucfirst(strtolower($row['kondisi']));

    $html .= "
    <tr>
        <td align='center'>{$row['id']}</td>
        <td>{$row['nama_alat']}</td>
        <td>{$row['nama_kategori']}</td>
        <td>{$row['nama_lab']}</td>
        <td align='center'>{$row['stok']}</td>
        <td align='center'>{$kondisi}</td>
    </tr>
    ";
}

$html .= "
</tbody>
</table>

<div class='footer'>
    Dokumen ini dihasilkan otomatis oleh Sistem Inventaris Laboratorium TI.
</div>
";


// ===============================
// GENERATE PDF
// ===============================
$dompdf = new Dompdf();
$dompdf->loadHtml($html);

$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$dompdf->stream("laporan_data_alat.pdf", ["Attachment" => false]);
exit;
?>