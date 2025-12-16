<?php
include "../../includes/auth.php";
mahasiswa_only();

include "../../../app/config.php";
include "../../includes/header.php";

$mhs_id = $_SESSION['mhs_id'];

// ===============================
// QUERY RIWAYAT PEMINJAMAN (DENGAN JAM)
// ===============================
$q = mysqli_query($conn, "
    SELECT 
        p.id,
        a.nama_alat,
        p.tanggal_pinjam,
        p.jam_pinjam,
        p.status
    FROM peminjaman p
    JOIN alat a ON a.id = p.alat_id
    WHERE p.mahasiswa_id = $mhs_id
    ORDER BY p.id DESC
");
?>

<!-- WRAPPER PUTIH -->
<div class="max-w-7xl mx-auto bg-white rounded-2xl
            shadow-[0_5px_30px_rgba(255,140,0,0.15)]
            mt-20 mb-20 p-12">

    <!-- JUDUL -->
    <h1 class="text-3xl font-extrabold text-[#FF6B2C] mb-12">
        Status & Riwayat Peminjaman
    </h1>

    <!-- TABEL -->
    <table class="w-full border-collapse shadow-sm rounded-lg overflow-hidden">
        <thead>
            <tr class="bg-[#FF6B2C] text-white font-semibold">
                <th class="p-3">No</th>
                <th class="p-3">Nama Alat</th>
                <th class="p-3">Tanggal</th>
                <th class="p-3">Status</th>
                <th class="p-3">Keterangan</th>
            </tr>
        </thead>

        <tbody class="text-gray-700">
        <?php $no = 1; ?>
        <?php while ($r = mysqli_fetch_assoc($q)) : ?>
            <tr class="hover:bg-orange-50">

                <!-- NO -->
                <td class="border p-3 text-center">
                    <?= $no++ ?>
                </td>

                <!-- NAMA ALAT -->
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

                <!-- STATUS (DISPLAY ONLY) -->
                <td class="border p-3 text-center font-semibold">
                    <?php
                    if ($r['status'] == 'menunggu' || $r['status'] == 'menunggu_kembali') {
                        echo 'menunggu';
                    } elseif ($r['status'] == 'dipinjam') {
                        echo 'dipinjam';
                    } else {
                        echo 'selesai';
                    }
                    ?>
                </td>

                <!-- KETERANGAN -->
                <td class="border p-3 text-center">
                    <?php if ($r['status'] == 'menunggu'): ?>
                        <span class="text-gray-600">
                            Menunggu persetujuan admin
                        </span>

                    <?php elseif ($r['status'] == 'dipinjam'): ?>
                        <a href="ajukan.php?id=<?= $r['id'] ?>"
                           class="text-blue-600 font-semibold hover:underline">
                            Ajukan Pengembalian
                        </a>

                    <?php elseif ($r['status'] == 'menunggu_kembali'): ?>
                        <span class="text-orange-600 font-semibold">
                            Menunggu konfirmasi admin
                        </span>

                    <?php else: ?>
                        <span class="text-green-600 font-semibold">
                            Selesai
                        </span>
                    <?php endif; ?>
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

<?php include "../../includes/footer.php"; ?>
