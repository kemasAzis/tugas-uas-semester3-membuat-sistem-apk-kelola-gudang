<?php require '../app/Views/layout/header.php'; ?>
<?php require '../app/Views/layout/sidebar.php'; ?>

<div class="container-fluid">
<h3>Manajemen User</h3>

<form method="POST" action="/user/store">
    <input name="username" placeholder="Username" required>
    <input name="password" type="password" placeholder="Password" required>
    <select name="role">
        <option value="admin">Admin</option>
        <option value="petugas">Petugas</option>
    </select>
    <button class="btn btn-primary">Tambah User</button>
</form>

<table class="table mt-3">
<tr>
    <th>Username</th>
    <th>Role</th>
</tr>
<?php foreach ($users as $u): ?>
<tr>
    <td><?= htmlspecialchars($u['username']) ?></td>
    <td><?= $u['role'] ?></td>
</tr>
<?php endforeach ?>
</table>
</div>

<?php require '../app/Views/layout/footer.php'; ?>
