<?php
include 'header.php';
include '../koneksi.php';

$dari   = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';
?>

<div class="container">
    <br><br>

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4><b>Laporan Penjualan</b></h4>
        </div>

        <div class="panel-body">

            <!-- FILTER -->
            <form method="GET">
                <div class="row">
                    <div class="col-md-3">
                        <label>Dari Tanggal</label>
                        <input type="date" name="dari" class="form-control" value="<?= $dari ?>">
                    </div>
                    <div class="col-md-3">
                        <label>Sampai Tanggal</label>
                        <input type="date" name="sampai" class="form-control" value="<?= $sampai ?>">
                    </div>
                    <div class="col-md-4" style="margin-top:25px">
                        <button class="btn btn-primary">
                            <i class="glyphicon glyphicon-search"></i> Tampilkan
                        </button>

                        <?php if($dari && $sampai){ ?>
                        <a href="laporan_cetak.php?dari=<?= $dari ?>&sampai=<?= $sampai ?>"
                           target="_blank"
                           class="btn btn-success">
                           <i class="glyphicon glyphicon-print"></i> Cetak
                        </a>
                        <?php } ?>
                    </div>
                </div>
            </form>

            <hr>

            <!-- TABEL -->
            <table class="table table-bordered table-striped">
                <thead>
                    <tr class="info">
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Barang</th>
                        <th>Kasir</th>
                        <th>Total Harga</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $no = 1;
                $total = 0;

                $where = "";
                if($dari && $sampai){
                    $where = "WHERE p.tgl_jual BETWEEN '$dari' AND '$sampai'";
                }

                $data = mysqli_query($koneksi,"
                    SELECT 
                        p.tgl_jual,
                        p.total_harga,
                        b.nama_barang,
                        u.user_nama
                    FROM penjualan p
                    JOIN barang b ON p.id_barang = b.id_barang
                    JOIN user u ON p.user_id = u.user_id
                    $where
                    ORDER BY p.id_jual DESC
                ");

                if(mysqli_num_rows($data) > 0){
                    while($d = mysqli_fetch_assoc($data)){
                        $total += $d['total_harga'];
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d-m-Y', strtotime($d['tgl_jual'])) ?></td>
                    <td><?= $d['nama_barang'] ?></td>
                    <td><?= $d['user_nama'] ?></td>
                    <td>Rp <?= number_format($d['total_harga']) ?></td>
                </tr>
                <?php
                    }
                } else {
                ?>
                <tr>
                    <td colspan="5" class="text-center">
                        <i>Data tidak ditemukan</i>
                    </td>
                </tr>
                <?php } ?>
                </tbody>

                <tfoot>
                    <tr class="success">
                        <th colspan="4" class="text-right">Total Pendapatan</th>
                        <th>Rp <?= number_format($total) ?></th>
                    </tr>
                </tfoot>
            </table>

        </div>
    </div>
</div>
