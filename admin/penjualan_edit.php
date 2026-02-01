<?php
include 'header.php';
include '../koneksi.php';

// Ambil id_jual dari URL
if(!isset($_GET['id'])){
    header("Location: penjualan.php");
    exit;
}
$id_jual = intval($_GET['id']);

// Ambil data penjualan dari database
// Sesuaikan query agar mengambil jumlah_jual
$query = mysqli_query($koneksi, "SELECT * FROM penjualan WHERE id_jual = $id_jual");
if(!$query || mysqli_num_rows($query) == 0){
    die("Data penjualan tidak ditemukan");
}
$penjualan = mysqli_fetch_assoc($query);
?>

<div class="container">
    <br><br><br>
    <div class="row">
        <div class="col-md-6 col-md-offset-3">

            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h4><b>Edit Penjualan</b></h4>
                </div>

                <div class="panel-body">
                    <a href="penjualan.php" class="btn btn-sm btn-default pull-right">← Kembali</a>
                    <br><br>

                    <form method="POST" action="penjualan_update.php">
                        <input type="hidden" name="id_jual" value="<?= $penjualan['id_jual']; ?>">

                        <div class="form-group">
                            <label>Tanggal Penjualan</label>
                            <input type="date" name="tgl_jual" class="form-control" 
                                   value="<?= $penjualan['tgl_jual']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Pilih Barang</label>
                            <select id="barang" name="id_barang" class="form-control" required>
                                <option value="" data-harga="0" data-stok="0">-- Pilih Barang --</option>
                                <?php
                                $barang = mysqli_query($koneksi,"SELECT * FROM barang ORDER BY nama_barang ASC");
                                while($b = mysqli_fetch_array($barang)){
                                    $selected = ($b['id_barang'] == $penjualan['id_barang']) ? 'selected' : '';
                                ?>
                                    <option value="<?= $b['id_barang']; ?>" 
                                            data-harga="<?= $b['harga_jual']; ?>" 
                                            data-stok="<?= $b['stok']; ?>" <?= $selected; ?>>
                                        <?= $b['nama_barang']; ?> 
                                        (Stok Gudang: <?= $b['stok']; ?>, Harga: Rp <?= number_format($b['harga_jual']); ?>)
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Jumlah Barang</label>
                            <input type="number" id="jumlah" name="jumlah_jual" class="form-control" 
                                   value="<?= $penjualan['jumlah_jual']; ?>" min="1" required>
                        </div>

                        <div class="form-group">
                            <label>Total Harga</label>
                            <input type="number" id="total_harga" name="total_harga" class="form-control" 
                                   value="<?= $penjualan['total_harga']; ?>" readonly required>
                        </div>

                        <div class="form-group">
                            <label>Pilih Kasir</label>
                            <select name="user_id" class="form-control" required>
                                <option value="">-- Pilih Kasir --</option>
                                <?php
                                $users = mysqli_query($koneksi,"SELECT * FROM user WHERE user_status=2 ORDER BY user_nama ASC");
                                while($u = mysqli_fetch_array($users)){
                                    $selected = ($u['user_id'] == $penjualan['user_id']) ? 'selected' : '';
                                ?>
                                    <option value="<?= $u['user_id']; ?>" <?= $selected; ?>>
                                        <?= $u['user_nama']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <br>
                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">
                                <i class="glyphicon glyphicon-save"></i> Update Penjualan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const barangSelect = document.getElementById('barang');
const jumlahInput = document.getElementById('jumlah');
const totalHargaInput = document.getElementById('total_harga');

function hitungTotal() {
    const selectedOption = barangSelect.selectedOptions[0];
    const harga = parseFloat(selectedOption.dataset.harga || 0);
    const stokGudang = parseInt(selectedOption.dataset.stok || 0);
    let jumlahBeli = parseInt(jumlahInput.value) || 0;

    // Catatan: Dalam mode edit, pengecekan stok agak rumit karena stok barang 
    // sebenarnya sudah berkurang oleh transaksi ini sebelumnya.
    // Kode ini hanya mengecek stok sisa di gudang.
    if(jumlahBeli > (stokGudang + <?= $penjualan['jumlah_jual']; ?>)){
        alert('Jumlah melebihi stok tersedia!');
        jumlahBeli = stokGudang + <?= $penjualan['jumlah_jual']; ?>;
        jumlahInput.value = jumlahBeli;
    }

    totalHargaInput.value = harga * jumlahBeli;
}

barangSelect.addEventListener('change', hitungTotal);
jumlahInput.addEventListener('input', hitungTotal);

// Langsung hitung saat halaman terbuka
window.onload = hitungTotal;
</script>
