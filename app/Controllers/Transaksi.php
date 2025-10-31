<?php

namespace App\Controllers;
use App\Models\TransaksiModel;
use App\Models\KonsumenModel;
use App\Models\BarangModel;

class Transaksi extends BaseController
{
    protected $transaksi;
    protected $konsumen;
    protected $barang;

    public function __construct()
    {
        $this->transaksi = new TransaksiModel();
        $this->konsumen = new KonsumenModel();
        $this->barang = new BarangModel();
    }

    // 🔹 Tampilkan semua transaksi
    public function index()
    {
        $data = [
            'title' => 'Data Transaksi',
            'active_menu' => 'transaksi',
            'transaksis' => $this->transaksi
                ->select('transaksi.*, konsumen.nama as nama_konsumen, barang.nama_barang as nama_barang')
                ->join('konsumen', 'konsumen.id = transaksi.id_konsumen')
                ->join('barang', 'barang.id = transaksi.id_barang')
                ->findAll()
        ];

        return view('transaksi/index', $data);
    }

    // 🔹 Form transaksi
    public function create()
    {
        $data = [
            'title' => 'Tambah Transaksi',
            'active_menu' => 'transaksi',
            'konsumens' => $this->konsumen->findAll(),
            'barangs' => $this->barang->findAll()
        ];
        return view('transaksi/create', $data);
    }

    // 🔹 Simpan transaksi baru
    public function store()
    {
        $post = [
            'id_konsumen' => $this->request->getPost('id_konsumen'),
            'id_barang' => $this->request->getPost('id_barang'),
            'jumlah' => (int) $this->request->getPost('jumlah'),
            'total_harga' => $this->request->getPost('total_harga'),
            'tanggal_transaksi' => date('Y-m-d')
        ];

        // Transaction: insert transaksi and decrement stok
        $db = \Config\Database::connect();
        $db->transStart();

        // Check barang stok
        $barang = $this->barang->find($post['id_barang']);
        if (!$barang) {
            $db->transComplete();
            session()->setFlashdata('error', 'Barang tidak ditemukan.');
            return redirect()->back()->withInput();
        }

        if ((int) $barang['stok'] < $post['jumlah']) {
            $db->transComplete();
            session()->setFlashdata('error', 'Stok barang tidak cukup.');
            return redirect()->back()->withInput();
        }

        // Insert transaksi
        $this->transaksi->insert($post);

        // Decrement stok
        $newStok = (int) $barang['stok'] - $post['jumlah'];
        $this->barang->update($post['id_barang'], ['stok' => $newStok]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            session()->setFlashdata('error', 'Gagal menyimpan transaksi.');
        } else {
            session()->setFlashdata('success', 'Transaksi berhasil disimpan.');
        }

        return redirect()->to('/transaksi');
    }

    // 🔹 Edit transaksi
    public function edit($id)
    {
        $data = [
            'title' => 'Edit Transaksi',
            'active_menu' => 'transaksi',
            'transaksi' => $this->transaksi->find($id),
            'konsumens' => $this->konsumen->findAll(),
            'barangs' => $this->barang->findAll()
        ];
        return view('transaksi/edit', $data);
    }

    // 🔹 Update data
    public function update($id)
    {
        $post = [
            'id_konsumen' => $this->request->getPost('id_konsumen'),
            'id_barang' => $this->request->getPost('id_barang'),
            'jumlah' => (int) $this->request->getPost('jumlah'),
            'total_harga' => $this->request->getPost('total_harga'),
        ];

        // adjust stok if barang or jumlah changed
        $db = \Config\Database::connect();
        $db->transStart();

        $old = $this->transaksi->find($id);
        if (!$old) {
            $db->transComplete();
            session()->setFlashdata('error', 'Transaksi tidak ditemukan.');
            return redirect()->to('/transaksi');
        }

        // If barang changed, restore stok to old barang, then decrement new barang
        if ($old['id_barang'] != $post['id_barang']) {
            // restore old barang stok
            $oldBarang = $this->barang->find($old['id_barang']);
            if ($oldBarang) {
                $this->barang->update($old['id_barang'], ['stok' => (int)$oldBarang['stok'] + (int)$old['jumlah']]);
            }

            // decrement new barang stok
            $newBarang = $this->barang->find($post['id_barang']);
            if (!$newBarang || (int)$newBarang['stok'] < $post['jumlah']) {
                $db->transComplete();
                session()->setFlashdata('error', 'Stok barang tidak cukup atau barang baru tidak ditemukan.');
                return redirect()->back()->withInput();
            }
            $this->barang->update($post['id_barang'], ['stok' => (int)$newBarang['stok'] - $post['jumlah']]);
        } else {
            // same barang: adjust stok by difference
            $diff = $post['jumlah'] - (int)$old['jumlah'];
            if ($diff > 0) {
                // need to reduce stok
                $barang = $this->barang->find($post['id_barang']);
                if (!$barang || (int)$barang['stok'] < $diff) {
                    $db->transComplete();
                    session()->setFlashdata('error', 'Stok barang tidak cukup untuk penambahan jumlah.');
                    return redirect()->back()->withInput();
                }
                $this->barang->update($post['id_barang'], ['stok' => (int)$barang['stok'] - $diff]);
            } elseif ($diff < 0) {
                // increase stok (user reduced jumlah)
                $barang = $this->barang->find($post['id_barang']);
                if ($barang) {
                    $this->barang->update($post['id_barang'], ['stok' => (int)$barang['stok'] + abs($diff)]);
                }
            }
        }

        $this->transaksi->update($id, $post);

        $db->transComplete();

        if ($db->transStatus() === false) {
            session()->setFlashdata('error', 'Gagal memperbarui transaksi.');
        } else {
            session()->setFlashdata('success', 'Transaksi berhasil diperbarui.');
        }

        return redirect()->to('/transaksi');
    }

    // 🔹 Hapus data
    public function delete($id)
    {
        // restore stok and delete transaksi inside a transaction
        $db = \Config\Database::connect();
        $db->transStart();

        $trans = $this->transaksi->find($id);
        if (!$trans) {
            $db->transComplete();
            session()->setFlashdata('error', 'Transaksi tidak ditemukan.');
            return redirect()->to('/transaksi');
        }

        // restore stok
        $barang = $this->barang->find($trans['id_barang']);
        if ($barang) {
            $this->barang->update($trans['id_barang'], ['stok' => (int)$barang['stok'] + (int)$trans['jumlah']]);
        }

        $this->transaksi->delete($id);

        $db->transComplete();

        if ($db->transStatus() === false) {
            session()->setFlashdata('error', 'Gagal menghapus transaksi.');
        } else {
            session()->setFlashdata('success', 'Transaksi berhasil dihapus dan stok dikembalikan.');
        }

        return redirect()->to('/transaksi');
    }
}