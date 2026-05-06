<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MajorSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'major_name' => 'Sistem Informasi',
            ],
            [
                'major_name' => 'Teknik Informatika',
            ],
            [
                'major_name' => 'Rekayasa Komputer',
            ],
        ];

        // Memasukkan data ke tabel majors
        $this->db->table('majors')->insertBatch($data);
    }
}