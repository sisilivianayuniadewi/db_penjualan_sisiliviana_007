<?php
include '../koneksi.php';

// cek apakah id user dikirim
if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    // cek apakah user masih dipakai di tabel penjualan
    $cek = mysqli_query($koneksi, "SELECT user_id FROM penjualan WHERE user_id = $id");

    if (mysqli_num_rows($cek) > 0) {
        // user masih digunakan
        header("Location: user.php?pesan=user_digunakan");
        exit;
    }

    // hapus user jika tidak digunakan
    $hapus = mysqli_query($koneksi, "DELETE FROM user WHERE user_id = $id");

    if ($hapus) {
        header("Location: user.php?pesan=hapus_sukses");
        exit;
    } else {
        header("Location: user.php?pesan=hapus_gagal");
        exit;
    }

} else {
    // jika id tidak ada
    header("Location: user.php");
    exit;
}
