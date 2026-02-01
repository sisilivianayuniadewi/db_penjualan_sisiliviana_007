<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../koneksi.php';

$nama  = $_POST['nama_barang'];
$harga_beli = $_POST['harga_beli'];
$harga_jual = $_POST['harga_jual'];
$stok  = $_POST['stok'];

$query = mysqli_query($koneksi,
    "INSERT INTO barang 
    (nama_barang, harga_beli, harga_jual, stok)
    VALUES 
    ('$nama','$harga_beli','$harga_jual','$stok')"
);

if(!$query){
    die("GAGAL SIMPAN: " . mysqli_error($koneksi));
}

header("location:barang.php");
