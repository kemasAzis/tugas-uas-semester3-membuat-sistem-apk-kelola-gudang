<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial }
        table { border-collapse: collapse; width: 100% }
        th, td { border: 1px solid #000; padding: 6px }
        th { background: #eee }
    </style>
</head>
<body>

<h2 align="center">Laporan Transaksi Gudang</h2>

<table>
<tr>
    <th>No</th>
    <th>Nama Barang</th>
    <th>Jumlah</th>
    <th>Jenis</th>
    <th>Tanggal</th>
</tr>

<?php $no = 1; foreach ($data as $d): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($d['nama']) ?></td>
    <td><?= $d['jumlah'] ?></td>
    <td><?= $d['jenis'] ?></td>
    <td><?= $d['created_at'] ?></td>
</tr>
<?php endforeach ?>

</table>

</body>
</html>
