<?php
include "../includes/auth.php";
admin_only();
include "../../app/config.php";
include "../includes/header.php";

// SEARCH
$cari = isset($_GET['cari'])
    ? trim(mysqli_real_escape_string($conn, $_GET['cari']))
    : '';

// SORT
$sort = $_GET['sort'] ?? '';

$allowed_sorts = [
    'id_desc'   => 'id DESC',
    'id_asc'    => 'id ASC',
    'nama_asc'  => 'nama_lab ASC',
    'nama_desc' => 'nama_lab DESC'
];

$order_by = $allowed_sorts[$sort] ?? 'id ASC';

// QUERY
$sql = "SELECT * FROM lab
        WHERE nama_lab LIKE '%$cari%'
        ORDER BY $order_by";

$q = mysqli_query($conn, $sql);
?>

<div class="min-h-screen flex justify-center items-start bg-orange-50 py-20">

<div class="w-full max-w-7xl bg-white rounded-2xl
            shadow-[0_5px_30px_rgba(255,140,0,0.15)]
            p-12">

    <h1 class="text-3xl font-extrabold text-[#FF6B2C] mb-10">
        Admin – Kelola Ruangan / Laboratorium
    </h1>

    <!-- SEARCH + SORT + TAMBAH -->
    <form method="GET" class="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-10 items-center">

        <input type="text"
               name="cari"
               value="<?= htmlspecialchars($cari) ?>"
               placeholder="Cari Nama Lab..."
               required
               class="border border-orange-300 px-4 py-2 rounded-lg">

        <select name="sort"
                required
                class="border border-orange-300 px-4 py-2 rounded-lg">
            <option value="" disabled <?= $sort==""?"selected":"" ?>>
                -- Pilih Urutan --
            </option>
            <option value="id_desc"   <?= $sort=='id_desc'?'selected':'' ?>>Terbaru</option>
            <option value="id_asc"    <?= $sort=='id_asc'?'selected':'' ?>>Terlama</option>
            <option value="nama_asc"  <?= $sort=='nama_asc'?'selected':'' ?>>Nama A-Z</option>
            <option value="nama_desc" <?= $sort=='nama_desc'?'selected':'' ?>>Nama Z-A</option>
        </select>

        <button class="bg-[#FF6B2C] text-white rounded-lg px-4 py-2 font-semibold hover:bg-[#FF864F]">
            Terapkan
        </button>

        <a href="create.php"
           class="bg-green-600 text-white px-5 py-2 rounded-lg font-semibold
                  text-center hover:bg-green-700">
            + Tambah Lab
        </a>
    </form>

    <!-- TABEL -->
    <div class="overflow-x-auto">
    <table class="w-full border-collapse shadow-sm rounded-lg overflow-hidden">
        <thead>
            <tr class="bg-[#FF6B2C] text-white font-semibold">
                <th class="p-3 w-16">ID</th>
                <th class="p-3">Nama Laboratorium</th>
                <th class="p-3">Lokasi</th>
                <th class="p-3 w-40">Aksi</th>
            </tr>
        </thead>

        <tbody class="text-gray-700">
        <?php if (mysqli_num_rows($q) == 0): ?>
            <tr>
                <td colspan="5" class="border p-4 text-center text-gray-500">
                    Belum ada data lab.
                </td>
            </tr>
        <?php else: ?>
            <?php while ($row = mysqli_fetch_assoc($q)): ?>
            <tr class="hover:bg-orange-50">
                <td class="border p-3 text-center"><?= $row['id'] ?></td>
                <td class="border p-3"><?= htmlspecialchars($row['nama_lab']) ?></td>
                <td class="border p-3"><?= htmlspecialchars($row['lokasi'] ?? '-') ?></td>
                <td class="border p-3 text-center">
                    <a href="edit.php?id=<?= $row['id'] ?>"
                       class="text-blue-600 font-semibold hover:underline">Edit</a>
                    <span class="mx-1">|</span>
                    <a href="delete.php?id=<?= $row['id'] ?>"
                       onclick="return confirm('Yakin ingin menghapus lab ini?')"
                       class="text-red-600 font-semibold hover:underline">
                        Hapus
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
    </table>
    </div>

    <div class="text-right mt-10">
        <a href="../dashboard.php"
           class="text-[#FF6B2C] font-semibold hover:underline text-lg">
            ← Kembali
        </a>
    </div>

</div>
</div>

<?php include "../includes/footer.php"; ?>