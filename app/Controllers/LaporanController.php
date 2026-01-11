<?php

class LaporanController extends Controller {
    public function index() {
        $data = (new Transaksi)->laporan();
        $this->view('laporan/index', compact('data'));
    }

    // tambah laporan
    public function pdf()
{
    $data = (new Transaksi)->laporan();

    require_once __DIR__ . '/../../vendor/mpdf/autoload.php';

    $mpdf = new \Mpdf\Mpdf([
        'format' => 'A4'
    ]);

    ob_start();
    require '../app/Views/laporan/pdf.php';
    $html = ob_get_clean();

    $mpdf->WriteHTML($html);
    $mpdf->Output('laporan-transaksi.pdf', 'I');
}


}
