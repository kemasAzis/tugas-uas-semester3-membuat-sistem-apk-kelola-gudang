<?php

class BarangController extends Controller {
    public function index() {
        $barang = (new Barang)->all();
        $this->view('barang/index', compact('barang'));
    }

    public function store() {
        (new Barang)->store($_POST['nama'], $_POST['stok']);
        header("Location: /barang");
    }

//     public function delete($id) {
//     (new Barang)->delete($id);
//     header("Location: /barang");
// }
public function delete() {
    $id = $_GET['id'];
    (new Barang)->delete($id);
    header("Location: /barang");
    exit;
}

public function edit() {
    $id = $_GET['id'];
    $barang = (new Barang)->find($id);
    $this->view('barang/edit', compact('barang'));
}

public function update() {
    (new Barang)->update(
        $_POST['id'],
        $_POST['nama'],
        $_POST['stok']
    );
    header("Location: /barang");
    exit;
}


}