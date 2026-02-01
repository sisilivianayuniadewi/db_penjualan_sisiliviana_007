<?php
include 'header.php';
include '../koneksi.php';

// cek id user
if (!isset($_GET['id'])) {
    header("Location: user.php");
    exit;
}

$id = intval($_GET['id']);

// ambil data user
$data = mysqli_query($koneksi, "SELECT * FROM user WHERE user_id = $id");
$d = mysqli_fetch_assoc($data);

if (!$d) {
    header("Location: user.php");
    exit;
}
?>

<div class="container">
    <br><br><br>
    <div class="col-md-6 col-md-offset-3">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4>Edit User</h4>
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
                                User berhasil diupdate
                              </div>";
                    }
                }
                ?>

                <form action="user_update.php" method="post">

                    <input type="hidden" name="user_id" value="<?= $d['user_id']; ?>">

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username"
                               value="<?= $d['username']; ?>"
                               class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Password <small>(kosongkan jika tidak diubah)</small></label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="user_nama"
                               value="<?= $d['user_nama']; ?>"
                               class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="user_status" class="form-control" required>
                            <option value="1" <?= ($d['user_status'] == 1) ? 'selected' : ''; ?>>Admin</option>
                            <option value="2" <?= ($d['user_status'] == 2) ? 'selected' : ''; ?>>Kasir</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="glyphicon glyphicon-floppy-disk"></i> Update
                        </button>
                        <a href="user.php" class="btn btn-default btn-sm">Kembali</a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
