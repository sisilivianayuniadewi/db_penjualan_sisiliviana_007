<?php
include '../koneksi.php';

$id = $_GET['id'];

// hapus data barang
$query = mysqli_query($koneksi,
    "DELETE FROM barang WHERE id_barang='$id'"
);

if ($query) {
    echo "<script>
        alert('Data barang berhasil dihapus');
        window.location.href='barang.php';
    </script>";
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}
?>
