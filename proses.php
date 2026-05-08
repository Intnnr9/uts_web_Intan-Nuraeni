<?php
include 'koneksi.php';

// LOGIKA HAPUS DATA
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    
    // Ambil nama file foto dari DB untuk dihapus dari folder fisik
    $query_foto = mysqli_query($conn, "SELECT foto FROM mahasiswa WHERE id = '$id'");
    $data_foto = mysqli_fetch_assoc($query_foto);
    
    if ($data_foto && file_exists("uploads/" . $data_foto['foto'])) {
        unlink("uploads/" . $data_foto['foto']); // Hapus file dari server
    }

    $delete = mysqli_query($conn, "DELETE FROM mahasiswa WHERE id = '$id'"); // Hapus data dari database
    header("Location: index.php?status=deleted");
    exit;
}

// LOGIKA TAMBAH & EDIT DATA
if (isset($_POST['simpan'])) { // Cek apakah form disubmit untuk simpan data
    $id           = $_POST['id'];
    $nim          = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $jurusan      = mysqli_real_escape_string($conn, $_POST['jurusan']);
    
    $foto_name = $_FILES['foto']['name'];
    $foto_tmp  = $_FILES['foto']['tmp_name'];
    $foto_size = $_FILES['foto']['size'];
    
    $new_foto_name = ""; // Variabel untuk menyimpan nama file foto baru

    // Proses Upload Foto jika user memilih file
    if ($foto_name != "") { // Cek apakah ada file yang diupload
        $ext = strtolower(pathinfo($foto_name, PATHINFO_EXTENSION)); // Ambil ekstensi file
        $new_foto_name = uniqid() . "." . $ext; // Buat nama file baru yang unik
        move_uploaded_file($foto_tmp, "uploads/" . $new_foto_name); // Pindahkan file ke folder uploads
        
        // Jika mode EDIT, hapus foto yang lama
        if (!empty($id)) { 
            $old_query = mysqli_query($conn, "SELECT foto FROM mahasiswa WHERE id = '$id'");
            $old_data = mysqli_fetch_assoc($old_query);
            if (!empty($old_data['foto']) && file_exists("uploads/" . $old_data['foto'])) {
                unlink("uploads/" . $old_data['foto']);
            }
        }
    }

    if (empty($id)) { 
        // Mode: INSERT (Tambah Data Baru)
        $sql = "INSERT INTO mahasiswa (nim, nama_lengkap, jurusan, foto) VALUES ('$nim', '$nama_lengkap', '$jurusan', '$new_foto_name')";
        mysqli_query($conn, $sql); // Simpan data baru ke database
        header("Location: index.php?status=success");
    } else {
        // Mode: UPDATE (Edit Data)
        if ($new_foto_name != "") {
            $sql = "UPDATE mahasiswa SET nim='$nim', nama_lengkap='$nama_lengkap', jurusan='$jurusan', foto='$new_foto_name' WHERE id='$id'";
        } else {
            $sql = "UPDATE mahasiswa SET nim='$nim', nama_lengkap='$nama_lengkap', jurusan='$jurusan' WHERE id='$id'";
        }
        mysqli_query($conn, $sql);
        header("Location: index.php?status=updated");
    }
}
?>