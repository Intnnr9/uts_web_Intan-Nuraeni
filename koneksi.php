<?php
// Pengaturan kredensial database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "data_mahasiswa";

// Melakukan koneksi ke MySQL menggunakan mysqli
$conn = mysqli_connect($host, $user, $pass, $db);

// Periksa apakah koneksi berhasil
if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Inisialisasi folder untuk penyimpanan foto 
if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}
?>