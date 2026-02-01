<?php
    include 'header.php';
    ?>
    <div class="container">
        <br><br><br>
        <div class="col-md-5 col-md-offset-3">
           <div class="panel">
                <div class="panel-heading">
                   <h4>Pengaturan Harga Laundry</h4>
                </div>
                <?php
                    include '../koneksi.php';
                    $data = mysqli_query($koneksi,"SELECT harga_per_kilo FROM harga LIMIT 1");
                    while ($d=mysqli_fetch_array($data))
                    {
                ?>
                    <form method="POST" action="harga_update.php">
                        <div class="form-group">
                            <label>Harga per kilo</label>
                            <input type="number" name="harga" class="form-control" value="<?php
                                echo $d['harga_per_kilo']?>">
                        </div>
                        <br>
                    <input type="submit" class="btn btn-primary" value="Ubah Harga">
                    </form>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>
