<?php

class Barang extends Model {
    public function all() {
        return $this->db->query("SELECT * FROM barang")->fetch_all(MYSQLI_ASSOC);
    }

    public function store($nama, $stok) {
        $stmt = $this->db->prepare("INSERT INTO barang VALUES(NULL, ?, ?)");
        $stmt->bind_param("si", $nama, $stok);
        return $stmt->execute();
    }

    public function delete($id) {
    return $this->db->query("DELETE FROM barang WHERE id=$id");
}

public function find($id) {
    return $this->db->query(
        "SELECT * FROM barang WHERE id=$id"
    )->fetch_assoc();
}

public function update($id, $nama, $stok) {
    $stmt = $this->db->prepare(
        "UPDATE barang SET nama=?, stok=? WHERE id=?"
    );
    $stmt->bind_param("sii", $nama, $stok, $id);
    return $stmt->execute();
}

}
