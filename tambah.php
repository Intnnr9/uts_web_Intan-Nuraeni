<?php
include 'koneksi.php';

$edit_data = null;
if (isset($_GET['edit'])) { 
    $id_edit = mysqli_real_escape_string($conn, $_GET['edit']); // Ambil data mahasiswa yang akan diedit berdasarkan ID
    $res_edit = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id = '$id_edit'"); // Query untuk mengambil data mahasiswa berdasarkan ID
    $edit_data = mysqli_fetch_assoc($res_edit);// $edit_data akan berisi data mahasiswa yang akan diedit, atau null jika tidak ditemukan
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $edit_data ? 'Edit' : 'Tambah' ?> Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4 md:p-10">

    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md border-t-4 border-pink-600">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-bold text-gray-800">
                <?= $edit_data ? '📝 Edit Data Mahasiswa' : '➕ Tambah Mahasiswa Baru' ?>
            </h1>
            <a href="index.php" class="text-pink-600 hover:underline text-sm font-medium">&larr; Kembali ke Daftar</a>
        </div>

        <form action="proses.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
            <input type="hidden" name="id" value="<?= $edit_data['id'] ?? '' ?>">
            
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">NIM (Nomor Induk Mahasiswa)</label>
                    <input type="text" name="nim" id="nim" value="<?= $edit_data['nim'] ?? '' ?>" class="w-full border rounded-md p-3 focus:ring-2 focus:ring-pink-500 outline-none transition" placeholder="Contoh: 2024001" required>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" value="<?= $edit_data['nama_lengkap'] ?? '' ?>" class="w-full border rounded-md p-3 focus:ring-2 focus:ring-pink-500 outline-none transition" placeholder="Masukkan nama lengkap sesuai ijazah" required>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Jurusan</label>
                    <select name="jurusan" id="jurusan" class="w-full border rounded-md p-3 focus:ring-2 focus:ring-pink-500 outline-none transition" required>
                        <option value="">-- Pilih Jurusan --</option>
                        <?php 
                            $jurusans = ["Teknik Informatika", "Sistem Informasi", "Manajemen Informatika", "Teknik Elektro"];
                            foreach($jurusans as $j):
                                $selected = (isset($edit_data['jurusan']) && $edit_data['jurusan'] == $j) ? 'selected' : '';
                                echo "<option value='$j' $selected>$j</option>";
                            endforeach;
                        ?>
                    </select>
                </div>
                
                <div class="p-4 bg-pink-50 rounded-lg border border-pink-100">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Foto Profil</label>
                    <input type="file" name="foto" id="foto" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-pink-600 file:text-white hover:file:bg-pink-700" <?= $edit_data ? '' : 'required' ?>>
                    <p class="text-xs text-gray-500 mt-2 italic">Format: JPG/PNG, Maksimal: 2MB.</p>
                    <?php if($edit_data): ?>
                        <div class="mt-3 flex items-center gap-3">
                            <span class="text-xs font-medium text-gray-600">Foto saat ini:</span>
                            <img src="uploads/<?= $edit_data['foto'] ?>" class="h-10 w-10 rounded-full border">
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-8 flex gap-3">
                <button type="submit" name="simpan" class="flex-1 bg-pink-600 text-white px-6 py-3 rounded-md shadow hover:bg-pink-700 transition font-bold">
                    <?= $edit_data ? 'Update Perubahan' : 'Simpan Mahasiswa' ?>
                </button>
                <a href="index.php" class="bg-gray-100 text-gray-700 px-6 py-3 rounded-md border hover:bg-gray-200 transition font-medium">Batal</a>
            </div>
        </form>
    </div>

    <script>
        function validateForm() { // Validasi form sebelum submit
            const nim = document.getElementById('nim').value.trim();
            const nama = document.getElementById('nama_lengkap').value.trim();
            const jurusan = document.getElementById('jurusan').value;
            const foto = document.getElementById('foto');

            if (!nim || !nama || !jurusan) {
                alert("Semua kolom bertanda wajib harus diisi!");
                return false;
            }

            if (foto.files.length > 0) { 
                const file = foto.files[0];
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                if (!validTypes.includes(file.type)) {
                    alert("Format file tidak valid! Gunakan JPG atau PNG.");
                    return false;
                }
                if (file.size > 2 * 1024 * 1024) {
                    alert("File terlalu besar! Maksimal 2MB.");
                    return false;
                }
            }
            return true;
        }
    </script>
</body>
</html>