<a href="/laporan/pdf" class="btn btn-danger mb-3">
    Export PDF
</a>

<h2>Laporan Transaksi</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>Barang</th>
        <th>Jumlah</th>
        <th>Jenis</th>
        <th>Tanggal</th>
    </tr>
    <?php foreach ($data as $d): ?>
    <tr>
        <td><?= $d['nama'] ?></td>
        <td><?= $d['jumlah'] ?></td>
        <td><?= $d['jenis'] ?></td>
        <td><?= $d['created_at'] ?></td>
    </tr>
    <?php endforeach ?>
</table>
