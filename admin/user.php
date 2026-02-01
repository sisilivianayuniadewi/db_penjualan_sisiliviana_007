<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <div class="col-md-10 col-md-offset-1">
        <div class="panel panel-default" style="margin-top: 20px;">
            <div class="panel-heading">
                <h4><b>Data User / Pengguna</b></h4>
            </div>

            <div class="panel-body">
                <a href="user_tambah.php" class="btn btn-primary btn-sm">
                    <i class="glyphicon glyphicon-plus"></i> Tambah User Baru
                </a>

                <br><br>

                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr class="info">
                            <th width="1%">No</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th class="text-center">Status</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $data = mysqli_query($koneksi,"SELECT * FROM user ORDER BY user_id DESC");
                        while ($d = mysqli_fetch_array($data)) {
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $d['username']; ?></td>
                            <td><?= $d['user_nama']; ?></td>
                            <td class="text-center">
                                <?php if($d['user_status'] == 1): ?>
                                    <span class="label label-success">Admin</span>
                                <?php else: ?>
                                    <span class="label label-warning">Kasir</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="user_edit.php?id=<?= $d['user_id']; ?>" 
                                   class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-edit"></i></a>

                                <a href="user_hapus.php?id=<?= $d['user_id']; ?>" 
                                   onclick="return confirm('Yakin ingin menghapus user ini?')" 
                                   class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i></a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
