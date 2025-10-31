<?php

namespace App\Models;
use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table = 'transaksi';      // Nama tabel
    protected $primaryKey = 'id';        // Primary key
    protected $allowedFields = [         // Kolom yang boleh diisi
        'id_konsumen', 'id_barang', 'jumlah', 'total_harga', 'tanggal_transaksi'
    ];
}
