<?php 
session_start();
include "../../app/config.php";
include "../includes/auth.php";
admin_only(); // 🔒 Wajib: hanya admin boleh akses

// ===============================
// SEARCH
// ===============================
$cari = "";
if (isset($_GET['cari'])) {
    $cari = trim(mysqli_real_escape_string($conn, $_GET['cari']));
}

// ===============================
// FILTER TAMBAHAN
// ===============================
$filter_kategori = $_GET['kategori'] ?? '';
$filter_lab      = $_GET['lab'] ?? '';
$filter_kondisi  = $_GET['kondisi'] ?? '';

// Ambil data kategori & lab untuk dropdown
$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
$lab      = mysqli_query($conn, "SELECT * FROM lab ORDER BY nama_lab ASC");

// ===============================
// SORTING
// ===============================
$sort = $_GET['sort'] ?? '';

$allowed_sorts = [
    'nama_asc'  => 'alat.nama_alat ASC',
    'nama_desc' => 'alat.nama_alat DESC',
    'stok_asc'  => 'alat.stok ASC',
    'stok_desc' => 'alat.stok DESC',
    'id_desc'   => 'alat.id DESC',
    'id_asc'    => 'alat.id ASC'
];

$order_by = $allowed_sorts[$sort] ?? $allowed_sorts['id_asc'];

// ===============================
// WHERE CONDITION DINAMIS
// ===============================
$where = " WHERE alat.nama_alat LIKE '%$cari%' ";

if ($filter_kategori !== '') $where .= " AND alat.kategori_id = '$filter_kategori' ";
if ($filter_lab !== '')      $where .= " AND alat.lab_id = '$filter_lab' ";
if ($filter_kondisi !== '')  $where .= " AND alat.kondisi = '$filter_kondisi' ";

// ===============================
// QUERY JOIN
// ===============================
$sql = "SELECT alat.*, kategori.nama_kategori, lab.nama_lab
        FROM alat
        LEFT JOIN kategori ON kategori.id = alat.kategori_id
        LEFT JOIN lab ON lab.id = alat.lab_id
        $where
        ORDER BY $order_by";

$q = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin – Data Alat Laboratorium</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50">

<!-- WRAPPER PUTIH -->
<div class="max-w-7xl mx-auto bg-white rounded-2xl
            shadow-[0_5px_30px_rgba(255,140,0,0.15)]
            mt-20 mb-20 p-12">

    <!-- JUDUL HALAMAN -->
    <h1 class="text-3xl font-extrabold text-[#FF6B2C] mb-12">
        Admin – Data Alat Laboratorium
    </h1>

    <!-- FORM SEARCH + SORT + EXPORT + TAMBAH ALAT -->
    <form method="GET" class="grid grid-cols-1 lg:grid-cols-5 gap-4 mb-12 items-center">

        <!-- SEARCH (REQUIRED) -->
        <input type="text"
               name="cari"
               placeholder="Cari Nama Alat..."
               value="<?= htmlspecialchars($cari) ?>"
               required
               class="border border-orange-300 px-4 py-2 rounded-lg">

        <!-- SORT (REQUIRED) -->
        <select name="sort" required class="border border-orange-300 px-4 py-2 rounded-lg">
            <option value="" disabled <?= $sort==""?"selected":"" ?>>-- Pilih Urutan --</option>
            <option value="id_desc"  <?= $sort=='id_desc'?'selected':'' ?>>Terbaru</option>
            <option value="id_asc"   <?= $sort=='id_asc'?'selected':'' ?>>Terlama</option>
            <option value="nama_asc" <?= $sort=='nama_asc'?'selected':'' ?>>Nama A-Z</option>
            <option value="nama_desc"<?= $sort=='nama_desc'?'selected':'' ?>>Nama Z-A</option>
            <option value="stok_asc" <?= $sort=='stok_asc'?'selected':'' ?>>Stok Rendah → Tinggi</option>
            <option value="stok_desc"<?= $sort=='stok_desc'?'selected':'' ?>>Stok Tinggi → Rendah</option>
        </select>

        <!-- TERAPKAN -->
        <button type="submit"
                class="bg-[#FF6B2C] text-white rounded-lg px-4 py-2 
                       font-semibold hover:bg-[#FF864F] w-full">
            Terapkan
        </button>

        <!-- EXPORT PDF -->
        <a href="export_pdf.php?cari=<?= urlencode($cari) ?>&sort=<?= urlencode($sort) ?>"
           class="bg-[#1E293B] text-white px-5 py-2 rounded-lg font-semibold hover:bg-[#334155] text-center"
           onclick="window.open(this.href, '_blank'); return false;">
            → Export PDF
        </a>

        <!-- TAMBAH ALAT -->
        <a href="create.php"
           class="bg-green-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-green-700 text-center">
            + Tambah Alat
        </a>

    </form>

    <!-- TABEL DATA ALAT -->
    <table class="w-full border-collapse shadow-sm rounded-lg overflow-hidden">
        <thead>
            <tr class="bg-[#FF6B2C] text-white font-semibold">
                <th class="p-3">ID</th>
                <th class="p-3">Nama Alat</th>
                <th class="p-3">Kategori</th>
                <th class="p-3">Labor</th>
                <th class="p-3">Stok</th>
                <th class="p-3">Kondisi</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>

        <tbody class="text-gray-700">
        <?php while ($row = mysqli_fetch_assoc($q)): ?>
            <tr class="hover:bg-orange-50">
                <td class="border p-3"><?= $row['id'] ?></td>
                <td class="border p-3"><?= $row['nama_alat'] ?></td>
                <td class="border p-3"><?= $row['nama_kategori'] ?></td>
                <td class="border p-3"><?= $row['nama_lab'] ?></td>
                <td class="border p-3 font-semibold"><?= $row['stok'] ?></td>
                <td class="border p-3"><?= ucfirst(strtolower($row['kondisi'])) ?></td>

                <td class="border p-3">
                    <a href="edit.php?id=<?= $row['id'] ?>"
                       class="text-blue-600 font-semibold hover:underline">Edit</a>
                    <span> | </span>
                    <a href="delete.php?id=<?= $row['id'] ?>"
                       onclick="return confirm('Yakin ingin menghapus?')"
                       class="text-red-600 font-semibold hover:underline">Hapus</a>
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