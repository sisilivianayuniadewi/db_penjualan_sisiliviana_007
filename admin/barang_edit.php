<?php
include 'header.php';
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi,
    "SELECT * FROM barang WHERE id_barang='$id'"
);
$d = mysqli_fetch_array($data);
?>

<div class="container">
    <br><br><br>

    <div class="col-md-6 col-md-offset-3">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Edit Data Barang</h4>
            </div>

            <div class="panel-body">
                <a href="barang.php" class="btn btn-info btn-sm pull-right">Kembali</a>
                <br><br>

                <form method="POST" action="barang_update.php">

                    <input type="hidden" name="id" value="<?= $d['id_barang']; ?>">

                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang"
                               value="<?= $d['nama_barang']; ?>"
                               class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Beli</label>
                        <input type="number" name="harga_beli"
                               value="<?= $d['harga_beli']; ?>"
                               class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Jual</label>
                        <input type="number" name="harga_jual"
                               value="<?= $d['harga_jual']; ?>"
                               class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok"
                               value="<?= $d['stok']; ?>"
                               class="form-control" required>
                    </div>

                    <br>
                    <input type="submit" value="Update" class="btn btn-primary">
                </form>
