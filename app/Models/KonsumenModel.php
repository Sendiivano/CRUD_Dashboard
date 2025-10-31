<?php

namespace App\Models;
use CodeIgniter\Model;

class KonsumenModel extends Model
{
    protected $table = 'konsumen';       // Nama tabel di database
    protected $primaryKey = 'id';        // Primary key
    protected $allowedFields = [         // Kolom yang bisa diisi massal
        'nama', 'alamat', 'no_hp', 'email', 'tanggal_daftar'
    ];
}
