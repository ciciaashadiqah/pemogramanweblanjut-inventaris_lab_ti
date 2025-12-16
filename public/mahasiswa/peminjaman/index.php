<?php
include "../../includes/auth.php";
mahasiswa_only();

include "../../../app/config.php";
include "../../includes/header.php";

$q = mysqli_query($conn, "
    SELECT 
        a.id,
        a.nama_alat,
        k.nama_kategori,
        l.nama_lab,
        a.stok
    FROM alat a
    JOIN kategori k ON k.id = a.kategori_id
    JOIN lab l ON l.id = a.lab_id
    WHERE a.stok > 0
");
?>

<div class="max-w-7xl mx-auto bg-white rounded-2xl
            shadow-[0_5px_30px_rgba(255,140,0,0.15)]
            mt-8 mb-8 p-12">

    <h1 class="text-3xl font-extrabold text-[#FF6B2C] mb-10">
        Daftar Alat yang Bisa Dipinjam
    </h1>

    <table class="w-full border-collapse shadow-sm rounded-lg overflow-hidden">
        <thead>
            <tr class="bg-[#FF6B2C] text-white font-semibold text-center">
                <th class="p-3">No</th>
                <th class="p-3">Nama Alat</th>
                <th class="p-3">Kategori</th>
                <th class="p-3">Labor</th>
                <th class="p-3">Stok</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-gray-700 text-center">
        <?php $no=1; while($row=mysqli_fetch_assoc($q)): ?>
            <tr class="hover:bg-orange-50">
                <td class="border p-3"><?= $no++ ?></td>
                <td class="border p-3"><?= htmlspecialchars($row['nama_alat']) ?></td>
                <td class="border p-3"><?= htmlspecialchars($row['nama_kategori']) ?></td>
                <td class="border p-3"><?= htmlspecialchars($row['nama_lab']) ?></td>
                <td class="border p-3 font-semibold"><?= $row['stok'] ?></td>
                <td class="border p-3">
                    <a href="pinjam.php?id=<?= $row['id'] ?>"
                       class="text-blue-600 font-semibold hover:underline">
                        Pinjam
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <div class="text-right mt-10">
        <a href="../dashboard.php"
           class="text-[#FF6B2C] font-semibold hover:underline text-lg">
            ← Kembali
        </a>
    </div>

</div>

<?php include "../../includes/footer.php"; ?>
