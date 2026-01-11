<?php require '../app/Views/layout/header.php'; ?>
<?php require '../app/Views/layout/sidebar.php'; ?>

<div class="container-fluid">
<h3>Transaksi Barang</h3>

<form method="POST" action="/transaksi/store">
    <select name="barang_id" required>
        <option value="">Pilih Barang</option>
        <?php foreach ($barang as $b): ?>
        <option value="<?= $b['id'] ?>">
            <?= $b['nama'] ?> (stok: <?= $b['stok'] ?>)
        </option>
        <?php endforeach ?>
    </select>

    <input type="number" name="jumlah" placeholder="Jumlah" required>
    <select name="jenis" required>
        <option value="masuk">Barang Masuk</option>
        <option value="keluar">Barang Keluar</option>
    </select>

    <button class="btn btn-primary">Simpan</button>
</form>
</div>

<?php require '../app/Views/layout/footer.php'; ?>
