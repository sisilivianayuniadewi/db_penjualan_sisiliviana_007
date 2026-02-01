<?php
include 'header.php';
?>

<div class="container">
    <br><br><br>
    <div class="col-md-6 col-md-offset-3">
        <div class="panel panel-default">
            <div class="panel--heading">
                <h4>Tambah User</h4>
            </div>

            <div class="panel-body">

                <?php
                if (isset($_GET['pesan'])) {
                    if ($_GET['pesan'] == 'gagal') {
                        echo "<div class='alert alert-danger'>
                                Username sudah digunakan!
                              </div>";
                    } elseif ($_GET['pesan'] == 'sukses') {
                        echo "<div class='alert alert-success'>
                                User berhasil ditambahkan
                              </div>";
                    }
                }
                ?>

                <form action="user_aksi.php" method="post">

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="user_nama" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="user_status" class="form-control" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="1">Admin</option>
                            <option value="2">Kasir</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="glyphicon glyphicon-floppy-disk"></i> Simpan
                        </button>
                        <a href="user.php" class="btn btn-default btn-sm">Kembali</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

