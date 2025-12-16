<?php
include "../includes/auth.php";
admin_only();

include "../../app/config.php";
include "../includes/header.php";

// ===============================
// QUERY PEMINJAMAN MENUNGGU
// ===============================
$q = mysqli_query($conn, "
    SELECT 
        p.id,
        m.nama AS nama_mahasiswa,
        a.nama_alat,
        p.tanggal_pinjam,
        p.jam_pinjam,
        p.status
    FROM peminjaman p
    JOIN mahasiswa m ON m.id = p.mahasiswa_id
    JOIN alat a ON a.id = p.alat_id
    WHERE p.status = 'menunggu'
    ORDER BY p.id DESC
");
?>

<!-- WRAPPER PUTIH -->
<div class="max-w-7xl mx-auto bg-white rounded-2xl
            shadow-[0_5px_30px_rgba(255,140,0,0.15)]
            mt-20 mb-20 p-12">

    <!-- JUDUL -->
    <h1 class="text-3xl font-extrabold text-[#FF6B2C] mb-12">
        Verifikasi Peminjaman Alat
    </h1>

    <!-- TABEL -->
    <table class="w-full border-collapse shadow-sm rounded-lg overflow-hidden">
        <thead>
            <tr class="bg-[#FF6B2C] text-white font-semibold">
                <th class="p-3">No</th>
                <th class="p-3">Mahasiswa</th>
                <th class="p-3">Nama Alat</th>
                <th class="p-3">Tanggal</th>
                <th class="p-3">Status</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>

        <tbody class="text-gray-700">
        <?php $no = 1; ?>
        <?php while ($r = mysqli_fetch_assoc($q)) : ?>
            <tr class="hover:bg-orange-50">

                <td class="border p-3 text-center">
                    <?= $no++ ?>
                </td>

                <td class="border p-3 text-center">
                    <?= htmlspecialchars($r['nama_mahasiswa']) ?>
                </td>

                <td class="border p-3">
                    <?= htmlspecialchars($r['nama_alat']) ?>
                </td>

                <!-- TANGGAL + JAM -->
                <td class="border p-3 text-center">
                    <?= $r['tanggal_pinjam'] ?><br>
                    <?php if (!empty($r['jam_pinjam'])): ?>
                        <span class="text-sm text-gray-500">
                            <?= substr($r['jam_pinjam'], 0, 5) ?>
                        </span>
                    <?php endif; ?>
                </td>

                <td class="border p-3 text-center font-semibold text-orange-600">
                    <?= $r['status'] ?>
                </td>

                <td class="border p-3 text-center">
                    <a href="setujui.php?id=<?= $r['id'] ?>"
                       class="bg-green-600 hover:bg-green-700
                              text-white px-4 py-2 rounded-lg
                              font-semibold transition">
                        Setujui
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

<?php include "../includes/footer.php"; ?>
