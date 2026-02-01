<?php 
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$login = mysqli_query($koneksi, "select * from user where username='$username' and password='$password'");
$cek = mysqli_num_rows($login);

if($cek > 0){
    $data = mysqli_fetch_assoc($login);
    $_SESSION['username'] = $username;
    $_SESSION['status'] = "login";
    
    // TAMBAHKAN BARIS INI (Sangat Penting):
    $_SESSION['user_status'] = $data['user_status']; 
    
    header("location:admin/index.php");
} else {
    header("location:index.php?pesan=gagal");
}
?>