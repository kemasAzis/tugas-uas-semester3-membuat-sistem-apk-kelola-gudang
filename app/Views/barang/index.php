<?php require '../app/Views/layout/header.php'; ?>
<?php require '../app/Views/layout/sidebar.php'; ?>

<div class="container-fluid">
<h3>Data Barang</h3>

<form method="POST" action="/barang/store">
    <input name="nama" placeholder="Nama Barang">
    <input name="stok" placeholder="Stok">
    <button class="btn btn-primary">Simpan</button>
</form>

<table class="table mt-3">
<tr>
    <th>Nama</th>
    <th>Stok</th>
    <th>Aksi</th></tr>
<?php foreach ($barang as $b): ?>
<tr>
<td><?= htmlspecialchars($b['nama']) ?></td>
<td><?= $b['stok'] ?></td>
<td>
    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
<a href="/barang/delete?id=<?= $b['id'] ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('Hapus data?')">
   Hapus
</a>

<a href="/barang/edit?id=<?= $b['id'] ?>"
   class="btn btn-warning btn-sm">
   Edit
</a>

<?php endif; ?>

</td>
</tr>
<?php endforeach ?>
</table>
</div>

<?php require '../app/Views/layout/footer.php'; ?>
