<?php 
include '../koneksi.php';

if(!isset($_GET['dari']) || !isset($_GET['sampai'])){
    echo "Parameter tanggal tidak ditemukan!";
    exit;
}

$dari   = $_GET['dari'];
$sampai = $_GET['sampai'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cetak Laporan Penjualan</title>
    <link rel="stylesheet" href="../asset/css/bootstrap.css">
    <style>
        body{
            font-size:13px;
        }
        .header-box{
            border-bottom:3px solid #2ecc71;
            margin-bottom:20px;
            padding-bottom:10px;
        }
        .table th{
            background:#2ecc71;
            color:white;
            text-align:center;
        }
        .footer{
            margin-top:50px;
            text-align:right;
        }
    </style>
</head>
<body onload="window.print()">

<div class="container">

    <!-- HEADER -->
    <div class="row header-box">
        <div class="col-xs-8">
            <h3><b>SISTEM INFORMASI PENJUALAN</b></h3>
            <small>Laporan Penjualan</small>
        </div>
        <div class="col-xs-4 text-right">
            <small>
                Periode <br>
                <b><?= date('d-m-Y', strtotime($dari)) ?></b> s/d  
                <b><?= date('d-m-Y', strtotime($sampai)) ?></b>
            </small>
        </div>
    </div>

    <!-- TABEL -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th width="5%">No</th>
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

        $data = mysqli_query($koneksi,"
            SELECT 
                p.tgl_jual,
                p.total_harga,
                b.nama_barang,
                u.user_nama
            FROM penjualan p
            JOIN barang b ON p.id_barang = b.id_barang
            JOIN user u ON p.user_id = u.user_id
            WHERE p.tgl_jual BETWEEN '$dari' AND '$sampai'
            ORDER BY p.id_jual DESC
        ");

        if(mysqli_num_rows($data) > 0){
            while($d = mysqli_fetch_assoc($data)){
                $total += $d['total_harga'];
        ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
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
            <tr>
                <th colspan="4" class="text-right">Total Pendapatan</th>
                <th>Rp <?= number_format($total) ?></th>
            </tr>
        </tfoot>
    </table>

    <!-- FOOTER -->
    <div class="row footer">
        <div class="col-xs-12">
            <p>
                Dicetak pada : <?= date('d-m-Y H:i') ?><br>
                <b>Admin</b>
            </p>
        </div>
    </div>

</div>

</body>
</html>

