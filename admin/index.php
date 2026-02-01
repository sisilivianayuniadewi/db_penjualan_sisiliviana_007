<?php
include 'header.php';
include '../koneksi.php';

// Ambil level user
$level = $_SESSION['level'] ?? 2; // 1=Admin, 2=Kasir
$username = $_SESSION['username'] ?? 'Guest';

// Ambil data untuk panel
$jumlah_user = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM user"));
$jumlah_barang = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM barang"));
$jumlah_transaksi = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM penjualan"));
$total_pendapatan_data = mysqli_query($koneksi,"SELECT SUM(total_harga) AS total FROM penjualan");
$total_pendapatan = mysqli_fetch_assoc($total_pendapatan_data)['total'] ?? 0;
?>

<div class="container">

    <!-- SELAMAT DATANG -->
    <div class="alert alert-info text-center" style="border-radius:15px;">
        <h3><b>Selamat Datang!</b></h3>
        <h4>Sistem Informasi Penjualan</h4>
        <img src="https://i.pinimg.com/736x/96/8c/6c/968c6c587dc84a59be47d1923a98a988.jpg"
             alt="Kasir"
             style="width:250px;margin-top:15px;border-radius:15px;box-shadow:0 6px 15px rgba(0,0,0,0.3);">
        <p style="margin-top:10px;font-size:16px;">
            <b><?= ($level==1)?'Admin':'Kasir'; ?></b>
        </p>
    </div>

    <!-- INFO BOX -->
    <div class="row">

        <!-- Jumlah User (Admin saja) -->
        <?php if($level==1){ ?>
        <div class="col-md-3">
            <div class="panel panel-primary text-center">
                <div class="panel-heading">
                    <h2>
                        <i class="glyphicon glyphicon-user"></i><br>
                        <?= $jumlah_user; ?>
                    </h2>
                    Jumlah User
                </div>
            </div>
        </div>
        <?php } ?>

         <!-- USER -->
        <div class="col-md-3">
            <div class="panel panel-primary text-center">
                <div class="panel-heading">
                    <h2>
                        <i class="glyphicon glyphicon-user"></i><br>
                        <?php
                        $user = mysqli_query($koneksi,"SELECT * FROM user");
                        echo mysqli_num_rows($user);
                        ?>
                    </h2>
                    Jumlah User
                </div>
            </div>
        </div>


        <!-- Jumlah Barang -->
        <div class="col-md-3">
            <div class="panel panel-info text-center">
                <div class="panel-heading">
                    <h2>
                        <i class="glyphicon glyphicon-th-large"></i><br>
                        <?= $jumlah_barang; ?>
                    </h2>
                    Jumlah Barang
                </div>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="col-md-3">
            <div class="panel panel-warning text-center">
                <div class="panel-heading">
                    <h2>
                        <i class="glyphicon glyphicon-shopping-cart"></i><br>
                        <?= $jumlah_transaksi; ?>
                    </h2>
                    Total Transaksi
                </div>
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="col-md-3">
            <div class="panel panel-success text-center">
                <div class="panel-heading">
                    <h2>
                        <i class="glyphicon glyphicon-usd"></i><br>
                        <?= "Rp ".number_format($total_pendapatan); ?>
                    </h2>
                    Total Pendapatan
                </div>
            </div>
        </div>

    </div>

    <!-- RIWAYAT PENJUALAN TERAKHIR -->
    <div class="panel panel-primary" style="margin-top:20px;">
        <div class="panel-heading"><h4><b>Riwayat Penjualan Terakhir</b></h4></div>
        <div class="panel-body">
            <table class="table table-bordered table-striped">
                <tr class="info">
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Kasir</th>
                    <th>Total Harga</th>
                </tr>

                <?php
                $no = 1;
                $data = mysqli_query($koneksi,"
                    SELECT p.tgl_jual, p.total_harga, b.nama_barang, u.user_nama
                    FROM penjualan p
                    LEFT JOIN barang b ON p.id_barang = b.id_barang
                    LEFT JOIN user u ON p.user_id = u.user_id
                    ORDER BY p.id_jual DESC LIMIT 10
                ");

                if(mysqli_num_rows($data) > 0){
                    while($d = mysqli_fetch_assoc($data)){
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= date('d-m-Y', strtotime($d['tgl_jual'])); ?></td>
                    <td><?= $d['nama_barang'] ?? '-'; ?></td>
                    <td><?= $d['user_nama'] ?? '-'; ?></td>
                    <td>Rp <?= number_format($d['total_harga']); ?></td>
                </tr>
                <?php
                    }
                } else { ?>
                <tr>
                    <td colspan="5" class="text-center"><i>Belum ada transaksi</i></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</div> 
