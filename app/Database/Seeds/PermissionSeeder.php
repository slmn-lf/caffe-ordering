<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            ['name' => 'Table Management',     'slug' => 'tables', 'description' => 'Mengelola meja cafe'],
            ['name' => 'Area Management',       'slug' => 'areas',  'description' => 'Mengelola area/zona cafe'],
            ['name' => 'User Management',       'slug' => 'users',  'description' => 'Mengelola akun user'],
            ['name' => 'Menu Management',       'slug' => 'menus',  'description' => 'Mengelola menu makanan/minuman'],
            ['name' => 'Order Management',      'slug' => 'orders', 'description' => 'Mengelola pesanan pelanggan'],
            ['name' => 'Reports',               'slug' => 'reports','description' => 'Melihat laporan penjualan'],
        ];

        $this->db->table('permissions')->insertBatch($permissions);
    }
}
