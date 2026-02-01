<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <br><br><br>
    <div class="col-md-6 col-md-offset-3">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Tambah Data Barang</h4>
            </div>

            <div class="panel-body">
                <a href="barang.php" class="btn btn-sm btn-info pull-right">Kembali</a>
                <br><br>

                <form method="POST" action="barang_aksi.php">

                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control"
                               placeholder="Masukkan nama barang" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Beli</label>
                        <input type="number" name="harga_beli" class="form-control"
                               placeholder="Masukkan harga beli" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Jual</label>
                        <input type="number" name="harga_jual" class="form-control"
                               placeholder="Masukkan harga jual" required>
                    </div>

                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control"
                               placeholder="Masukkan stok" required>
                    </div>

                    <br>
                    <input type="submit" class="btn btn-primary" value="Simpan">

                </form>
            </div>
        </div>
    </div>
</div>

