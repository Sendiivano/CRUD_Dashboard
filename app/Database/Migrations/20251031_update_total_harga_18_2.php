<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateTotalHarga18_2 extends Migration
{
    public function up()
    {
        // Increase precision to 18,2 to allow very large IDR totals (up to 10^(18-2)-1 = 10^16-1)
        $fields = [
            'total_harga' => [
                'name'       => 'total_harga',
                'type'       => 'DECIMAL',
                'constraint' => '18,2',
                'null'       => false,
                'default'    => 0,
            ],
        ];

        // Modify the column on the transaksi table
        $this->forge->modifyColumn('transaksi', $fields);
    }

    public function down()
    {
        // Revert back to 11,2 (previous default in this project) if needed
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
