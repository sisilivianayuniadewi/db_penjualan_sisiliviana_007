<?php
    include '../koneksi.php';
    $harga = $_POST['harga'];

    mysqli_query($koneksi, "UPDATE harga SET harga_per_kilo='$harga'");

    echo "<script>
        alert('Data Telah Diubah');
        window.location.href='harga.php';
    </script>";
?>