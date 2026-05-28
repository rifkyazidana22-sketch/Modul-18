<?php
session_start();
include 'koneksi.php';

// Proteksi: Hanya admin yang boleh akses file proses ini [cite: 217]
if ($_SESSION['level'] != 'admin') {
    die("Akses dilarang! Anda bukan admin.");
}

$aksi = $_GET['aksi'];

if ($aksi == 'tambah') {
    $judul   = $_POST['judul'];
    $isi     = $_POST['isi'];
    $tanggal = $_POST['tanggal'];

    $query = mysqli_query($conn, "INSERT INTO tb_berita (judul, isi, tanggal) VALUES ('$judul', '$isi', '$tanggal')");
    
    if ($query) {
        header("location: index.php?page=berita");
    }
} 

elseif ($aksi == 'hapus') {
    $id = $_GET['id'];
    $query = mysqli_query($conn, "DELETE FROM tb_berita WHERE id_berita = '$id'");
    
    if ($query) {
        header("location: index.php?page=berita");
    }
}
?>