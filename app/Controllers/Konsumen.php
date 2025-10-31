<?php

namespace App\Controllers;
use App\Models\KonsumenModel;
use App\Models\TransaksiModel;

class Konsumen extends BaseController
{
    protected $konsumen;

    public function __construct()
    {
        // Inisialisasi model agar bisa dipakai di semua method
        $this->konsumen = new KonsumenModel();
    }

   // 🔹 Tampilkan semua data konsumen
public function index()
{
    $data = [
        'title' => 'Data Konsumen',
        'active_menu' => 'konsumen',
        'konsumens' => $this->konsumen->findAll()
    ];
    return view('konsumen/index', $data);
}

    // 🔹 Tampilkan form tambah data
   public function create()
{
    $data = [
        'title' => 'Tambah Konsumen',
        'active_menu' => 'konsumen'
    ];
    return view('konsumen/create', $data);
}

    // 🔹 Simpan data baru
    public function store()
    {
        // Validasi input sederhana
        if (!$this->validate([
            'nama' => 'required|min_length[3]',
            'email' => 'required|valid_email'
        ])) {
           // Jika gagal, kirim pesan error ke view
        session()->setFlashdata('error', 'Format email salah dan nama tidak boleh kurang dari 3 huruf! Mohon isi dengan benar.');
        return redirect()->back()->withInput();
        }

        // Simpan data ke database
        $this->konsumen->insert([
            'nama' => $this->request->getPost('nama'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('no_hp'),
            'email' => $this->request->getPost('email'),
            'tanggal_daftar' => date('Y-m-d')
        ]);

        // Kembali ke halaman utama
        session()->setFlashdata('success', 'Data konsumen berhasil disimpan!');
        return redirect()->to('/konsumen');
    }

    // 🔹 Tampilkan form edit data
 public function edit($id)
{
    $data = [
        'title' => 'Edit Konsumen',
        'active_menu' => 'konsumen',
        'konsumen' => $this->konsumen->find($id)
    ];
    return view('konsumen/edit', $data);
}

    // 🔹 Update data ke database
    public function update($id)
    {
        // Validasi format email
        if (!$this->validate([
            'nama' => 'required|min_length[3]',
            'email' => 'required|valid_email'
    ])) {
        session()->setFlashdata('error', 'Format email salah! Mohon isi dengan benar.');
        return redirect()->back()->withInput();
    }

    // Update data
    $this->konsumen->update($id, [
        'nama' => $this->request->getPost('nama'),
        'alamat' => $this->request->getPost('alamat'),
        'no_hp' => $this->request->getPost('no_hp'),
        'email' => $this->request->getPost('email'),
    ]);
    // 🔹 Tampilkan form edit data
    session()->setFlashdata('success', 'Data konsumen berhasil diperbarui!');
    return redirect()->to('/konsumen');
}
    

    // 🔹 Hapus data

public function delete($id)
{
    // Cek apakah ada transaksi yang menggunakan konsumen ini
    $transaksiModel = new TransaksiModel();
    $cekTransaksi = $transaksiModel->where('id_konsumen', $id)->findAll();

    if (count($cekTransaksi) > 0) {
        session()->setFlashdata('error', 'Tidak dapat menghapus konsumen! Masih ada ' . count($cekTransaksi) . ' transaksi terkait.');
        return redirect()->to('/konsumen');
    }

    // Check if the konsumen exists before attempting to delete
    $konsumen = $this->konsumen->find($id);
    if (!$konsumen) {
        session()->setFlashdata('error', 'Data konsumen tidak ditemukan atau sudah dihapus.');
        return redirect()->to('/konsumen');
    }

    try {
        if ($this->konsumen->delete($id)) {
            session()->setFlashdata('success', 'Data konsumen berhasil dihapus!');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus data konsumen.');
        }
    } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
        // Log the detailed DB error and show a friendly message to user
        log_message('error', $e->getMessage());
        session()->setFlashdata('error', 'Gagal menghapus data konsumen karena masih ada relasi pada tabel transaksi.');
    }

    return redirect()->to('/konsumen');
}
}
