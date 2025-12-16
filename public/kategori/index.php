<?php
session_start();
include "../includes/auth.php";
admin_only();

include "../../app/config.php";

/* ===============================
   SEARCH
================================ */
$cari = "";
if (isset($_GET['cari'])) {
    $cari = trim(mysqli_real_escape_string($conn, $_GET['cari']));
}

/* ===============================
   SORTING
================================ */
$sort = $_GET['sort'] ?? '';

$allowed_sorts = [
    'id_asc'    => 'k.id ASC',
    'id_desc'   => 'k.id DESC',
    'nama_asc'  => 'k.nama_kategori ASC',
    'nama_desc' => 'k.nama_kategori DESC'
];

$order_by = $allowed_sorts[$sort] ?? $allowed_sorts['id_asc'];

/* ===============================
   QUERY DATA
================================ */
$sql = "SELECT k.*
        FROM kategori k
        WHERE k.nama_kategori LIKE '%$cari%'
        ORDER BY $order_by";

$q = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin – Kategori Alat Laboratorium</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50">

<div class="max-w-7xl mx-auto bg-white rounded-2xl
            shadow-[0_5px_30px_rgba(255,140,0,0.15)]
            mt-20 mb-20 p-12">

    <h1 class="text-3xl font-extrabold text-[#FF6B2C] mb-12">
        Admin – Kategori Alat Laboratorium
    </h1>

    <!-- FORM -->
    <form method="GET"
          class="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-10 items-center">

        <!-- SEARCH -->
        <input type="text"
               name="cari"
               value="<?= htmlspecialchars($cari) ?>"
               placeholder="Cari Nama Kategori..."
               required
               class="border border-orange-300 px-4 py-2 rounded-lg">

        <!-- SORT -->
        <select name="sort"
                required
                class="border border-orange-300 px-4 py-2 rounded-lg">
            <option value="" disabled selected>
                -- Pilih Urutan --
            </option>
            <option value="id_desc"   <?= $sort=='id_desc'?'selected':'' ?>>Terbaru</option>
            <option value="id_asc"    <?= $sort=='id_asc'?'selected':'' ?>>Terlama</option>
            <option value="nama_asc"  <?= $sort=='nama_asc'?'selected':'' ?>>Nama A-Z</option>
            <option value="nama_desc" <?= $sort=='nama_desc'?'selected':'' ?>>Nama Z-A</option>
        </select>

        <!-- SUBMIT -->
        <button type="submit"
                class="w-full bg-[#FF6B2C] text-white rounded-lg px-4 py-2
                       font-semibold hover:bg-[#FF864F]">
            Terapkan
        </button>

        <!-- TAMBAH -->
        <a href="create.php"
           class="bg-green-600 text-white px-5 py-2 rounded-lg font-semibold
                  text-center hover:bg-green-700">
            + Tambah Kategori
        </a>

    </form>

    <!-- TABEL -->
    <table class="w-full border-collapse shadow-sm rounded-lg overflow-hidden">
        <thead>
            <tr class="bg-[#FF6B2C] text-white font-semibold">
                <th class="p-3 w-16">ID</th>
                <th class="p-3">Nama Kategori</th>
                <th class="p-3 w-40">Aksi</th>
            </tr>
        </thead>

        <tbody class="text-gray-700">
        <?php if (mysqli_num_rows($q) == 0): ?>
            <tr>
                <td colspan="3" class="border p-4 text-center text-gray-500">
                    Belum ada data kategori.
                </td>
            </tr>
        <?php else: ?>
            <?php while ($row = mysqli_fetch_assoc($q)): ?>
                <tr class="hover:bg-orange-50">
                    <td class="border p-3 text-center"><?= $row['id'] ?></td>
                    <td class="border p-3"><?= htmlspecialchars($row['nama_kategori']) ?></td>
                    <td class="border p-3 text-center">
                        <a href="edit.php?id=<?= $row['id'] ?>"
                           class="text-blue-600 font-semibold hover:underline">Edit</a>
                        <span class="mx-1">|</span>
                        <a href="delete.php?id=<?= $row['id'] ?>"
                           onclick="return confirm('Yakin ingin menghapus kategori ini?')"
                           class="text-red-600 font-semibold hover:underline">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <div class="text-right mt-12">
        <a href="../dashboard.php"
           class="text-[#FF6B2C] font-semibold hover:underline text-lg">
            ← Kembali
        </a>
    </div>

</div>

</body>
</html>