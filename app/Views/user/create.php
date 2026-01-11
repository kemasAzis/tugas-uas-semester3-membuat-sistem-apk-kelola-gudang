<form method="POST" action="/user/store">
    <div class="form-group">
        <label>Username</label>
        <input name="username" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Password</label>
        <input name="password" type="password" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Role</label>
        <select name="role" class="form-control">
            <option value="admin">Admin</option>
            <option value="petugas">Petugas</option>
        </select>
    </div>

    <button class="btn btn-success">Simpan</button>
</form>
