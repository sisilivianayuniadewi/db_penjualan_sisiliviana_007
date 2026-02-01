<?php
include '../koneksi.php';

// validasi wajib
if (!isset($_POST['user_id'])) {
    header("Location: user.php");
    exit;
}

$user_id     = intval($_POST['user_id']);
$username    = mysqli_real_escape_string($koneksi, $_POST['username']);
$password    = $_POST['password'];
$user_nama   = mysqli_real_escape_string($koneksi, $_POST['user_nama']);
$user_status = intval($_POST['user_status']);

// cek username dipakai user lain
$cek = mysqli_query(
    $koneksi,
    "SELECT user_id FROM user 
     WHERE username = '$username' 
     AND user_id != $user_id"
);

if (mysqli_num_rows($cek) > 0) {
    header("Location: user_edit.php?id=$user_id&pesan=gagal");
    exit;
}

// jika password diisi
if ($password != "") {

    $password_hash = md5($password);

    $update = mysqli_query($koneksi,
        "UPDATE user SET
            username = '$username',
            password = '$password_hash',
            user_nama = '$user_nama',
            user_status = $user_status
         WHERE user_id = $user_id"
    );

} else {

    // password tidak diubah
    $update = mysqli_query($koneksi,
        "UPDATE user SET
            username = '$username',
            user_nama = '$user_nama',
            user_status = $user_status
         WHERE user_id = $user_id"
    );
}

// redirect FINAL
if ($update) {
    header("Location: user.php?pesan=update_sukses");
} else {
    header("Location: user.php?pesan=update_gagal");
}
exit;
