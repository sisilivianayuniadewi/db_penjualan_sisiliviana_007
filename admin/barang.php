<?php
include 'header.php';
include '../koneksi.php';

// Proteksi agar Kasir tidak bisa masuk ke menu Barang
$level = $_SESSION['user_status'] ?? $_SESSION['level'] ?? 2;
?>

<div class="container">
    <br><br><br>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4><i class="glyphicon glyphicon-th-list"></i> Data Barang (Stok Gudang)</h4>
        </div>

        <div class="panel-body">
            <!-- Tombol Tambah hanya untuk Admin -->
            <?php if($level == 1){ ?>
            <a href="barang_tambah.php" class="btn btn-primary btn-sm">
                <i class="glyphicon glyphicon-plus"></i> Data Barang (Stok Gudang)
            </a>
            <br><br>
            <?php } ?>

            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr class="info">
                        <th width="5%">No</th>
                        <th>Nama Barang</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th width="10%">Stok</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                $data = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang ASC");

                if(mysqli_num_rows($data) > 0){
                    while($d = mysqli_fetch_array($data)){
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><b><?= $d['nama_barang']; ?></b></td>
                        <td>Rp <?= number_format($d['harga_beli']); ?></td>
                        <td class="text-success"><b>Rp <?= number_format($d['harga_jual']); ?></b></td>
                        <td class="text-center">
                            <?php 
                            if($d['stok'] <= 0){
                                echo '<span class="label label-default">Habis</span>';
                            } elseif($d['stok'] <= 5){
                                echo '<span class="label label-danger">'.$d['stok'].' (Kritis)</span>';
                            } else {
                                echo '<span class="label label-success">'.$d['stok'].'</span>';
                            }
                            ?>
                        </td>
                        <td class="text-center">
                            <a href="barang_edit.php?id=<?= $d['id_barang']; ?>" class="btn btn-warning btn-xs">
                                <i class="glyphicon glyphicon-edit"></i>
                            </a>
                            <a href="barang_hapus.php?id=<?= $d['id_barang']; ?>" 
                               onclick="return confirm('Yakin ingin menghapus barang ini?')" 
                               class="btn btn-danger btn-xs">
                                <i class="glyphicon glyphicon-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'><i>Data barang belum tersedia</i></td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
