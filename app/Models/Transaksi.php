<?php

class Transaksi extends Model {

    public function store($barang_id, $jumlah, $jenis) {

        // Ambil stok barang
        $barang = $this->db->query(
            "SELECT stok FROM barang WHERE id=$barang_id"
        )->fetch_assoc();

        if ($jenis === 'keluar' && $barang['stok'] < $jumlah) {
            die("Stok tidak mencukupi");
        }

        // Simpan transaksi
        $stmt = $this->db->prepare(
            "INSERT INTO transaksi (barang_id, jumlah, jenis, created_at)
             VALUES (?, ?, ?, NOW())"
        );
        $stmt->bind_param("iis", $barang_id, $jumlah, $jenis);
        $stmt->execute();

        // Update stok
        if ($jenis === 'masuk') {
            $this->db->query(
                "UPDATE barang SET stok = stok + $jumlah WHERE id=$barang_id"
            );
        } else {
            $this->db->query(
                "UPDATE barang SET stok = stok - $jumlah WHERE id=$barang_id"
            );
        }
    }

    public function laporan() {
        return $this->db->query(
            "SELECT transaksi.*, barang.nama
             FROM transaksi
             JOIN barang ON transaksi.barang_id = barang.id
             ORDER BY created_at DESC"
        )->fetch_all(MYSQLI_ASSOC);
    }
}
