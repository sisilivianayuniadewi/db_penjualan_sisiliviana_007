<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <br><br><br>
    <div class="col-md-10 col-md-offset-1">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Data Penjualan</h4>
            </div>

            <div class="panel-body">
                <a href="penjualan_tambah.php" class="btn btn-primary btn-sm">
                    <i class="glyphicon glyphicon-plus"></i> Tambah Penjualan
                </a>
                <br><br>

                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr class="info">
                            <th width="1%">No</th>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th class="text-center">Jumlah</th>
                            <th>Total Harga</th>
                            <th>Kasir</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $data = mysqli_query($koneksi,"
                            SELECT p.*, b.nama_barang, u.user_nama 
                            FROM penjualan p
                            LEFT JOIN barang b ON p.id_barang = b.id_barang
                            LEFT JOIN user u ON p.user_id = u.user_id
                            ORDER BY p.id_jual DESC
                        ");

                        while($d = mysqli_fetch_array($data)){
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= date('d-m-Y', strtotime($d['tgl_jual'])); ?></td>
                            <td><?= $d['nama_barang'] ?? 'Barang Terhapus'; ?></td>
                            <td class="text-center"><?= $d['jumlah_jual']; ?></td>
                            <td>Rp <?= number_format($d['total_harga']); ?></td>
                            <td><?= $d['user_nama'] ?? 'System'; ?></td>
                            <td class="text-center">
                                <a href="penjualan_edit.php?id=<?= $d['id_jual']; ?>" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-edit"></i></a>
                                <a href="penjualan_hapus.php?id=<?= $d['id_jual']; ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i></a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>