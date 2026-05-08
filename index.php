<?php
include 'koneksi.php';

// Ambil semua data mahasiswa untuk ditampilkan di tabel
$result = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id DESC"); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .thumbnail { width: 50px; height: 50px; object-fit: cover; border-radius: 50%; }
    </style>
</head>
<body class="bg-gray-100 p-4 md:p-10">

    <div class="max-w-5xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-pink-600">Data Mahasiswa</h1>
            <a href="tambah.php" class="bg-pink-600 text-white px-5 py-2 rounded-md hover:bg-pink-700 transition shadow-sm font-medium">
                + Tambah Mahasiswa
            </a>
        </div>

        <!-- Notifikasi Status Operasi -->
        <?php if(isset($_GET['status'])): ?> 
            <div id="alert-status" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
                <strong class="font-bold">Berhasil!</strong>
                <span class="block sm:inline">
                    <?php 
                        if($_GET['status'] == 'success') echo " Data mahasiswa baru telah berhasil disimpan.";
                        if($_GET['status'] == 'updated') echo " Perubahan data mahasiswa telah berhasil diperbarui.";
                        if($_GET['status'] == 'deleted') echo " Data mahasiswa telah berhasil dihapus.";
                    ?>
                </span>
                <button onclick="this.parentElement.style.display='none'" class="absolute top-0 bottom-0 right-0 px-4 py-3">
                    <span class="text-2xl">&times;</span>
                </button>
            </div>
            <script>
                setTimeout(() => { 
                    const alert = document.getElementById('alert-status');
                    if(alert) alert.style.display = 'none';
                }, 4000);
            </script>
        <?php endif; ?>

        <!-- TABEL DAFTAR MAHASISWA -->
        <div class="flex items-center mb-4">
            <h3 class="text-lg font-bold text-gray-700 border-l-4 border-pink-500 pl-3">Daftar Mahasiswa</h3>
        </div>
        
        <div class="overflow-x-auto shadow-sm rounded-lg border">
            <table class="min-w-full bg-white border-collapse">
                <thead>
                    <tr class="bg-pink-500 text-white uppercase text-xs">
                        <th class="py-3 px-6 text-left">Foto</th>
                        <th class="py-3 px-6 text-left">NIM</th>
                        <th class="py-3 px-6 text-left">Nama</th>
                        <th class="py-3 px-6 text-left">Jurusan</th>
                        <th class="py-3 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm">
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr class="border-b border-gray-100 hover:bg-pink-50 transition">
                        <td class="py-3 px-6 text-left">
                            <img src="uploads/<?= $row['foto'] ?>" alt="Profile" class="thumbnail border shadow-sm" onerror="this.src='https://via.placeholder.com/50'">
                        </td>
                        <td class="py-3 px-6 text-left font-semibold"><?= htmlspecialchars($row['nim']) ?></td>
                        <td class="py-3 px-6 text-left"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td class="py-3 px-6 text-left">
                            <span class="bg-pink-100 text-pink-700 px-2 py-1 rounded-full text-xs font-medium"><?= $row['jurusan'] ?></span>
                        </td>
                        <td class="py-3 px-6 text-center">
                            <div class="flex item-center justify-center gap-4">
                                <a href="tambah.php?edit=<?= $row['id'] ?>" class="text-yellow-600 hover:text-yellow-700 font-medium">Edit</a>
                                <span class="text-gray-300">|</span>
                                <a href="javascript:void(0)" onclick="confirmDelete(<?= $row['id'] ?>)" class="text-red-500 hover:text-red-700 font-medium">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($result) == 0): ?>
                    <tr>
                        <td colspan="5" class="py-10 text-center text-gray-400 italic">Belum ada data mahasiswa yang tersimpan.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function confirmDelete(id) { // Fungsi untuk menampilkan konfirmasi sebelum menghapus data
            if (confirm("Apakah Anda yakin ingin menghapus data ini secara permanen?")) {
                window.location.href = "proses.php?hapus=" + id;
            }
        }
    </script>
</body>
</html>