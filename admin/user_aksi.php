<?php
include '../koneksi.php';

$username    = $_POST['username'];
$password    = $_POST['password'];
$user_nama   = $_POST['user_nama'];
$user_status = $_POST['user_status'];

// cek username
$cek = mysqli_query($koneksi, "SELECT username FROM user WHERE username='$username'");
if (mysqli_num_rows($cek) > 0) {
    header("location:user_tambah.php?pesan=gagal");
    exit;
}

// hash password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// simpan
mysqli_query($koneksi, "
    INSERT INTO user (username, password, user_nama, user_status)
    VALUES ('$username', '$password_hash', '$user_nama', '$user_status')
");

header("location:user.php");
