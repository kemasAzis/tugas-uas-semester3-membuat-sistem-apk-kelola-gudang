<?php require '../app/Views/layout/header.php'; ?>
<?php require '../app/Views/layout/sidebar.php'; ?>

<div class="container-fluid">
<h3>Edit Barang</h3>

<form method="POST" action="/barang/update">
    <input type="hidden" name="id" value="<?= $barang['id'] ?>">

    <div class="form-group">
        <label>Nama Barang</label>
        <input name="nama" class="form-control"
               value="<?= htmlspecialchars($barang['nama']) ?>">
    </div>

    <div class="form-group">
        <label>Stok</label>
        <input name="stok" type="number" class="form-control"
               value="<?= $barang['stok'] ?>">
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="/barang" class="btn btn-secondary">Kembali</a>
</form>
</div>

<?php require '../app/Views/layout/footer.php'; ?>
