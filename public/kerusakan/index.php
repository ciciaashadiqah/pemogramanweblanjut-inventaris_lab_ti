<?php
include "../includes/auth.php";
admin_only();
include "../../app/config.php";
include "../includes/header.php";

// Ambil filter
$cari = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
$kategori_id = isset($_GET['kategori_id']) ? (int)$_GET['kategori_id'] : 0;
$lab_id = isset($_GET['lab_id']) ? (int)$_GET['lab_id'] : 0;

// Ambil list kategori & lab
$kategories = mysqli_query($conn, "SELECT * FROM kategori");
$labs = mysqli_query($conn, "SELECT * FROM lab");

// Build where
$where = " WHERE 1=1 ";
if ($cari !== '') {
    $where .= " AND (a.nama_alat LIKE '%$cari%' OR k.keterangan LIKE '%$cari%') ";
}
if ($kategori_id) $where .= " AND a.kategori_id = $kategori_id ";
if ($lab_id) $where .= " AND a.lab_id = $lab_id ";

$sql = "SELECT k.*, a.nama_alat, kategori.nama_kategori, lab.nama_lab
        FROM kerusakan k
        JOIN alat a ON a.id = k.alat_id
        LEFT JOIN kategori ON kategori.id = a.kategori_id
        LEFT JOIN lab ON lab.id = a.lab_id
        $where
        ORDER BY k.id DESC";

$data = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kerusakan Alat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50">

<!-- WRAPPER PUTIH BESAR -->
<div class="max-w-[100%] mx-auto bg-white rounded-2xl
            shadow-[0_5px_30px_rgba(255,140,0,0.15)]
            mt-20 mb-20 p-12">
            
    <!-- JUDUL -->
    <h1 class="text-3xl font-extrabold text-[#FF6B2C] mb-12">
        Data Kerusakan Alat
    </h1>

    <!-- FORM FILTER -->
    <form method="GET" class="grid grid-cols-1 lg:grid-cols-6 gap-4 mb-12 items-center">

        <!-- SEARCH -->
        <input type="text" name="cari"
            value="<?= htmlspecialchars($cari) ?>"
            placeholder="Cari Alat / Keterangan..."
            required
            class="border border-orange-300 px-4 py-2 rounded-lg">

        <!-- KATEGORI -->
        <select name="kategori_id"
            required
            class="border border-orange-300 px-4 py-2 rounded-lg">
            <option value="" disabled selected>-- Kategori Alat --</option>
            <?php 
            mysqli_data_seek($kategories, 0);
            while($k = mysqli_fetch_assoc($kategories)): ?>
                <option value="<?= $k['id'] ?>" <?= $kategori_id==$k['id']?'selected':'' ?>>
                    <?= $k['nama_kategori'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <!-- LAB -->
        <select name="lab_id"
            required
            class="border border-orange-300 px-4 py-2 rounded-lg">
            <option value="" disabled selected>-- Pilih Labor --</option>
            <?php 
            mysqli_data_seek($labs, 0);
            while($l = mysqli_fetch_assoc($labs)): ?>
                <option value="<?= $l['id'] ?>" <?= $lab_id==$l['id']?'selected':'' ?>>
                    <?= $l['nama_lab'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <!-- TERAPKAN -->
        <button class="w-full bg-[#FF6B2C] text-white rounded-lg px-4 py-2
                       font-semibold hover:bg-[#FF864F]">
            Terapkan
        </button>

        <!-- EXPORT PDF -->
        <a href="export_pdf.php?cari=<?= urlencode($cari) ?>&kategori_id=<?= $kategori_id ?>&lab_id=<?= $lab_id ?>"
           target="_blank"
           class="bg-[#1E293B] text-white px-4 py-2 rounded-lg
                  text-center font-semibold hover:bg-[#334155]">
            → Export PDF
        </a>

        <!-- TAMBAH -->
        <a href="create.php"
            class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold 
            text-center whitespace-nowrap hover:bg-green-700">
            + Tambah Data Kerusakan
        </a>


    </form>

    <!-- TABEL -->
    <table class="w-full border-collapse shadow-sm rounded-lg overflow-hidden">
        <thead class="bg-[#FF6B2C] text-white font-semibold">
            <tr>
                <th class="p-3">Alat</th>
                <th class="p-3">Kategori</th>
                <th class="p-3">Lab</th>
                <th class="p-3">Tanggal</th>
                <th class="p-3">Keterangan</th>
                <th class="p-3">Status</th>
                <th class="p-3">Biaya</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>

        <tbody class="text-gray-700">
            <?php while($r = mysqli_fetch_assoc($data)): ?>
            <tr class="hover:bg-orange-50">
                <td class="border p-3"><?= htmlspecialchars($r['nama_alat']) ?></td>
                <td class="border p-3"><?= htmlspecialchars($r['nama_kategori']) ?></td>
                <td class="border p-3"><?= htmlspecialchars($r['nama_lab']) ?></td>
                <td class="border p-3"><?= $r['tanggal'] ?></td>
                <td class="border p-3"><?= htmlspecialchars($r['keterangan']) ?></td>
                <td class="border p-3"><?= htmlspecialchars($r['status']) ?></td>
                <td class="border p-3">Rp <?= number_format($r['biaya']) ?></td>

                <td class="border p-3 text-center">
                    <a href="edit.php?id=<?= $r['id'] ?>" 
                       class="text-blue-600 font-semibold hover:underline">Edit</a>
                    <span class="mx-1">|</span>
                    <a href="delete.php?id=<?= $r['id'] ?>"
                       onclick="return confirm('Hapus data?')"
                       class="text-red-600 font-semibold hover:underline">
                        Hapus
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- KEMBALI -->
    <div class="text-right mt-12">
        <a href="../dashboard.php" 
           class="text-[#FF6B2C] font-semibold hover:underline text-lg">
            ← Kembali
        </a>
    </div>

</div>

</body>
</html>