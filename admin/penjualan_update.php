<?php
include '../koneksi.php';

$id             = $_POST['id_jual'];
$id_barang      = $_POST['id_barang'];
$user_id        = $_POST['user_id'];
$tgl_jual       = $_POST['tgl_jual'];
$jumlah_jual    = $_POST['jumlah_jual']; // Sesuai dengan name baru di form
$total_harga    = $_POST['total_harga'];

// Update ke database
$query = "UPDATE penjualan SET
            id_barang   = '$id_barang',
            user_id     = '$user_id',
            tgl_jual    = '$tgl_jual',
            jumlah_jual = '$jumlah_jual', 
            total_harga = '$total_harga'
          WHERE id_jual = '$id'";

if(mysqli_query($koneksi, $query)){
    echo "<script>alert('Data penjualan berhasil diupdate!'); window.location='penjualan.php';</script>";
} else {
    echo "Eror: " . mysqli_error($koneksi);
}
?>