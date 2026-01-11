<?php

class TransaksiController extends Controller {
    public function index() {
        $this->view('transaksi/index');
    }

    public function store() {
        (new Transaksi)->store($_POST['barang_id'], $_POST['jumlah'], $_POST['jenis']);
        header("Location: /transaksi");
    }
}
