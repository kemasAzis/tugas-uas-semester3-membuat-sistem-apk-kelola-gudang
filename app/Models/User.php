<?php

class User extends Model {
    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function all() {
    return $this->db->query(
        "SELECT id, username, role FROM users"
    )->fetch_all(MYSQLI_ASSOC);
}

public function store($username, $password, $role) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $this->db->prepare(
        "INSERT INTO users (username,password,role)
         VALUES (?,?,?)"
    );
    $stmt->bind_param("sss", $username, $hash, $role);
    return $stmt->execute();
}

}
