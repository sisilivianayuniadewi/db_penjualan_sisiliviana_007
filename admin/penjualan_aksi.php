<?php 
include '../koneksi.php';

$tgl_jual    = $_POST['tgl_jual'];
$user_id     = $_POST['user_id'];
$total_harga = $_POST['total_harga']; // Total seluruh item

// Ambil array barang
$barang_array = $_POST['id_barang'];
$jumlah_array = $_POST['jumlah_jual'];
$subtotal_array = $_POST['subtotal'];

// 1. Simpan Header Penjualan (Opsional: Jika tabelmu didesain per item, kita skip header)
// Tapi di sini kita asumsikan simpan satu-satu ke tabel penjualan agar stok berkurang
for($i = 0; $i < count($barang_array); $i++){
    $id_brg = $barang_array[$i];
    $qty    = $jumlah_array[$i];
    $sub    = $subtotal_array[$i];

    // Cek Stok Gudang
    $cek_stok = mysqli_query($koneksi, "SELECT stok FROM barang WHERE id_barang='$id_brg'");
    $s = mysqli_fetch_array($cek_stok);
    
    if($s['stok'] >= $qty){
        // A. Masukkan ke tabel penjualan
        mysqli_query($koneksi, "INSERT INTO penjualan (tgl_jual, id_barang, jumlah_jual, total_harga, user_id) 
                               VALUES ('$tgl_jual', '$id_brg', '$qty', '$sub', '$user_id')");
        
        // B. Kurangi Stok
        mysqli_query($koneksi, "UPDATE barang SET stok = stok - $qty WHERE id_barang='$id_brg'");
    }
}

header("location:penjualan.php?pesan=sukses");
?>6