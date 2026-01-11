<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark">
    <a class="sidebar-brand" href="/dashboard">Stok Gudang</a>

    <li class="nav-item"><a class="nav-link" href="/barang">Barang</a></li>
    <li class="nav-item"><a class="nav-link" href="/transaksi">Transaksi</a></li>

    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
    <li class="nav-item"><a class="nav-link" href="/laporan">Laporan</a></li>
    <?php endif; ?>

    <li class="nav-item"><a class="nav-link" href="/logout">Logout</a></li>
</ul>
