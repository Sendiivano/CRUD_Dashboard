<?php

namespace App\Controllers;
use App\Models\BarangModel;
use App\Models\TransaksiModel;

class Barang extends BaseController
{
    protected $barang;

    public function __construct()
    {
        // Inisialisasi model agar bisa dipakai di semua method
        $this->barang = new BarangModel();
    }

    // 🔹 Tampilkan semua data barang
    public function index()
{
    $data = [
        'title' => 'Data Barang',
        'active_menu' => 'barang',
        'barangs' => $this->barang->findAll()
    ];
    return view('barang/index', $data);
}
    // 🔹 Tampilkan form tambah data
 public function create()
{
    $data = [
        'title' => 'Tambah Barang',
        'active_menu' => 'barang'
    ];
    return view('barang/create', $data);
}

    // 🔹 Simpan data baru
    public function store()
    {
        // Validasi input
        if (!$this->validate([
            'nama_barang' => 'required|min_length[3]',
            'kategori' => 'required',
            'stok' => 'required|integer',
            'harga' => 'required|decimal'
        ])) {
            session()->setFlashdata('error', 'Format input salah! Pastikan semua kolom terisi benar.');
            return redirect()->back()->withInput();
        }

        // Simpan ke database
        $this->barang->insert([
            'nama_barang' => $this->request->getPost('nama_barang'),
            'kategori' => $this->request->getPost('kategori'),
            'stok' => $this->request->getPost('stok'),
            'harga' => $this->request->getPost('harga'),
        ]);

        session()->setFlashdata('success', 'Data barang berhasil disimpan!');
        return redirect()->to('/barang');
    }

    // 🔹 Tampilkan form edit
   public function edit($id)
{
    $data['barang'] = $this->barang->find($id);

    if (!$data['barang']) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException("Data barang dengan ID $id tidak ditemukan");
    }

    // Tambahkan ini
    $data['title'] = 'Edit Barang';
    $data['active_menu'] = 'barang';

    return view('barang/edit', $data);
}
    // 🔹 Update data
    public function update($id)
    {
        if (!$this->validate([
            'nama_barang' => 'required|min_length[3]',
            'kategori' => 'required',
            'stok' => 'required|integer',
            'harga' => 'required|decimal'
        ])) {
            session()->setFlashdata('error', 'Format input salah! Pastikan semua kolom terisi benar.');
            return redirect()->back()->withInput();
        }

        $this->barang->update($id, [
            'nama_barang' => $this->request->getPost('nama_barang'),
            'kategori' => $this->request->getPost('kategori'),
            'stok' => $this->request->getPost('stok'),
            'harga' => $this->request->getPost('harga'),
        ]);

        session()->setFlashdata('success', 'Data barang berhasil diperbarui!');
        return redirect()->to('/barang');
    }

    // 🔹 Hapus data
public function delete($id)
{
    $transaksiModel = new TransaksiModel();
    $cekTransaksi = $transaksiModel->where('id_barang', $id)->findAll();

    if (count($cekTransaksi) > 0) {
        session()->setFlashdata('error', 'Tidak dapat menghapus barang! Masih ada ' . count($cekTransaksi) . ' transaksi terkait.');
        return redirect()->to('/barang');
    }

    // Check if the item exists before attempting to delete
    $barang = $this->barang->find($id);
    if (!$barang) {
        session()->setFlashdata('error', 'Data barang tidak ditemukan atau sudah dihapus.');
        return redirect()->to('/barang');
    }

    try {
        if ($this->barang->delete($id)) {
            session()->setFlashdata('success', 'Data barang berhasil dihapus!');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus data barang.');
        }
    } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
        // Log the detailed DB error and show a friendly message to user
        log_message('error', $e->getMessage());
        session()->setFlashdata('error', 'Gagal menghapus data barang karena masih ada relasi pada tabel transaksi.');
    }
    return redirect()->to('/barang');
}
}
