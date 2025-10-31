<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateTotalHarga18 extends Migration
{
    public function up()
    {
        $fields = [
            'total_harga' => [
                'name'       => 'total_harga',
                'type'       => 'DECIMAL',
                'constraint' => '18,2',
                'null'       => false,
                'default'    => 0,
            ],
        ];

        $this->forge->modifyColumn('transaksi', $fields);
    }

    public function down()
    {
        $fields = [
            'total_harga' => [
                'name'       => 'total_harga',
                'type'       => 'DECIMAL',
                'constraint' => '11,2',
                'null'       => false,
                'default'    => 0,
            ],
        ];

        $this->forge->modifyColumn('transaksi', $fields);
    }
}
