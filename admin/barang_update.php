<?php
include '../koneksi.php';

// Ambil data dari form
$id     = $_POST['id'];
$nama   = $_POST['nama_barang'];
$harga  = $_POST['harga_jual']; // sesuaikan dengan input & kolom db
$stok   = $_POST['stok'];

// Update ke database
mysqli_query($koneksi, "
    UPDATE barang 
    SET 
        nama_barang = '$nama',
        harga_jual = '$harga',
        stok = '$stok'
    WHERE id_barang = '$id'
");

// Redirect dengan pesan
echo "<script>
    alert('Data barang berhasil diupdate');
    window.location.href='barang.php';
</script>";
?>
