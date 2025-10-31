<?php

namespace App\Controllers;
use App\Models\KonsumenModel;
use App\Models\BarangModel;
use App\Models\TransaksiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // Buat instance model
        $konsumen = new KonsumenModel();
        $barang = new BarangModel();
        $transaksi = new TransaksiModel();

        // Hitung jumlah data dari tiap tabel
        $data = [
            'title' => 'Dashboard',
            'active_menu' => 'dashboard',
            'totalKonsumen' => $konsumen->countAllResults(),
            'totalBarang' => $barang->countAllResults(),
            'totalTransaksi' => $transaksi->countAllResults(),
        ];

        // Kirim data ke view
        return view('dashboard', $data);
    }
}