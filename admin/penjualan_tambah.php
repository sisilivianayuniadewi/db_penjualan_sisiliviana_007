<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <br><br><br>
    <div class="panel panel-primary">
        <div class="panel-heading"><h4><b>Transaksi Penjualan Baru (Multi-Item)</b></h4></div>
        <div class="panel-body">
            <form method="POST" action="penjualan_aksi.php">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="date" name="tgl_jual" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Nama Kasir</label>
                            <select name="user_id" class="form-control" required>
                                <?php
                                $u = mysqli_query($koneksi, "SELECT * FROM user WHERE user_status=2");
                                while($user = mysqli_fetch_array($u)){
                                    echo "<option value='".$user['user_id']."'>".$user['user_nama']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>

                <hr>
                <table class="table table-bordered" id="tabelBarang">
                    <thead>
                        <tr class="active">
                            <th>Nama Barang</th>
                            <th width="15%">Harga Satuan</th>
                            <th width="10%">Jumlah</th>
                            <th width="20%">Subtotal</th>
                            <th width="5%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="itemlist">
                        <tr>
                            <td>
                                <select name="id_barang[]" class="form-control barang-pilih" required>
                                    <option value="" data-harga="0">-- Pilih Barang --</option>
                                    <?php
                                    $b = mysqli_query($koneksi, "SELECT * FROM barang WHERE stok > 0");
                                    while($brg = mysqli_fetch_array($b)){
                                        echo "<option value='".$brg['id_barang']."' data-harga='".$brg['harga_jual']."'>".$brg['nama_barang']." (Stok: ".$brg['stok'].")</option>";
                                    }
                                    ?>
                                </select>
                            </td>
                            <td><input type="number" class="form-control harga" readonly></td>
                            <td><input type="number" name="jumlah_jual[]" class="form-control jumlah" min="1" value="1"></td>
                            <td><input type="number" name="subtotal[]" class="form-control subtotal" readonly></td>
                            <td></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-right">Total Seluruh Item</th>
                            <th><input type="number" name="total_harga" id="total_akhir" class="form-control" readonly></th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
                <button type="button" class="btn btn-info btn-sm" onclick="tambahBaris()"><i class="glyphicon glyphicon-plus"></i> Tambah Barang</button>
                <hr>
                <button type="submit" class="btn btn-success btn-block">Simpan Transaksi</button>
            </form>
        </div>
    </div>
</div>

<script>
function hitungRow(element) {
    let row = element.closest('tr');
    let harga = row.querySelector('.barang-pilih').selectedOptions[0].getAttribute('data-harga');
    let jumlah = row.querySelector('.jumlah').value;
    row.querySelector('.harga').value = harga;
    row.querySelector('.subtotal').value = harga * jumlah;
    hitungGrandTotal();
}

function hitungGrandTotal() {
    let subtotals = document.querySelectorAll('.subtotal');
    let grandTotal = 0;
    subtotals.forEach(s => grandTotal += parseFloat(s.value || 0));
    document.getElementById('total_akhir').value = grandTotal;
}

document.addEventListener('change', function(e) {
    if (e.target.classList.contains('barang-pilih') || e.target.classList.contains('jumlah')) {
        hitungRow(e.target);
    }
});

function tambahBaris() {
    let tbody = document.getElementById('itemlist');
    let firstRow = tbody.querySelector('tr').innerHTML;
    let newRow = document.createElement('tr');
    newRow.innerHTML = firstRow;
    // Beri tombol hapus untuk baris baru
    newRow.lastElementChild.innerHTML = '<button type="button" class="btn btn-danger btn-xs" onclick="this.closest(\'tr\').remove(); hitungGrandTotal();">X</button>';
    tbody.appendChild(newRow);
}
</script>