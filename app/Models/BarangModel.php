<?php

namespace App\Models;
use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table = 'barang';       // Nama tabel di database
    protected $primaryKey = 'id';      // Primary key tabel
    protected $allowedFields = [       // Kolom yang boleh diisi
        'nama_barang', 'kategori', 'stok', 'harga'
    ];
}
