<form method="POST" action="/user/update">
<input type="hidden" name="id" value="<?= $user['id'] ?>">

<div class="form-group">
    <label>Username</label>
    <input name="username"
           value="<?= htmlspecialchars($user['username']) ?>"
           class="form-control">
</div>

<div class="form-group">
    <label>Role</label>
    <select name="role" class="form-control">
        <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
        <option value="petugas" <?= $user['role']=='petugas'?'selected':'' ?>>Petugas</option>
    </select>
</div>

<button class="btn btn-primary">Update</button>
</form>
