<?php
include '../koneksi.php';

// Cek apakah ada id_jual yang dikirim lewat URL
if(isset($_GET['id'])){
    $id = intval($_GET['id']); // pastikan angka

    // Hapus data dari tabel penjualan berdasarkan id_jual
    $hapus = mysqli_query($koneksi, "DELETE FROM penjualan WHERE id_jual = $id");

    if($hapus){
        // Jika berhasil, redirect ke halaman penjualan dengan pesan sukses
        header("Location: penjualan.php?pesan=hapus_sukses");
        exit;
    } else {
        // Jika gagal, redirect dengan pesan error
        header("Location: penjualan.php?pesan=hapus_gagal");
        exit;
    }

} else {
    // Jika tidak ada id dikirim, redirect ke halaman penjualan
    header("Location: penjualan.php");
    exit;
}

