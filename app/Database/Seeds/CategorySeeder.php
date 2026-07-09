<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Coffee',       'type' => 'minuman'],
            ['name' => 'Non Coffee',   'type' => 'minuman'],
            ['name' => 'Snacks',       'type' => 'makanan'],
            ['name' => 'Pastry',       'type' => 'makanan'],
        ];

        $this->db->table('categories')->insertBatch($categories);
    }
}
