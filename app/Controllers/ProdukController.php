<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MenuModel;
use Dompdf\Dompdf;

class ProdukController extends BaseController
{
    protected $menuModel;

    public function __construct()
    {
        $this->menuModel = new MenuModel();
    }

    public function index()
    {
        $data = [
            'title'      => 'Katalog Produk Burjo Kekinian',
            'semua_menu' => $this->menuModel->findAll()
        ];
        return view('v_produk', $data);
    }

    public function pdf()
    {
        $data = [
            'semua_menu' => $this->menuModel->findAll()
        ];

        // Render view HTML
        $html = view('v_produk_pdf', $data);

        // Inisialisasi Dompdf
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);

        // Atur ukuran kertas
        $dompdf->setPaper('A4', 'portrait');

        // Render HTML ke PDF
        $dompdf->render();

        // Stream PDF ke browser (tidak didownload otomatis jika Attachment false)
        $dompdf->stream("Daftar_Menu_Burjo.pdf", ["Attachment" => false]);
        exit;
    }
}
