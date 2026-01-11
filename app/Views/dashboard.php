<?php require '../app/Views/layout/header.php'; ?>
<?php require '../app/Views/layout/sidebar.php'; ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">
        Selamat datang, <?= $_SESSION['user']['username'] ?>
    </h1>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow p-3">
                <h5>Menu</h5>
                <a href="/barang" class="btn btn-primary btn-sm">Data Barang</a>
                <a href="/transaksi" class="btn btn-success btn-sm">Transaksi</a>
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="/laporan" class="btn btn-warning btn-sm">Laporan</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require '../app/Views/layout/footer.php'; ?>
