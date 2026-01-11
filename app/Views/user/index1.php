<a href="/user/create" class="btn btn-primary mb-3">Tambah User</a>

<table class="table table-bordered">
<tr>
    <th>No</th>
    <th>Username</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>

<?php $no=1; foreach ($users as $u): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($u['username']) ?></td>
    <td><?= $u['role'] ?></td>
    <td>
        <a href="/user/edit?id=<?= $u['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="/user/delete?id=<?= $u['id'] ?>"
           onclick="return confirm('Hapus user?')"
           class="btn btn-danger btn-sm">
           Hapus
        </a>
    </td>
</tr>
<?php endforeach ?>
</table>
