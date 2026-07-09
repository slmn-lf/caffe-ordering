<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TableSeeder extends Seeder
{
    public function run()
    {
        $areas = $this->db->table('areas')->where('is_active', true)->get()->getResult();

        if (empty($areas)) {
            echo "Tidak ada area aktif. Jalankan AreaSeeder terlebih dahulu.\n";
            return;
        }

        $data = [];

        foreach ($areas as $area) {
            $count = match ($area->name) {
                'Indoor'   => 5,
                'Outdoor'  => 3,
                'VIP Room' => 2,
                'Rooftop'  => 2,
                default    => 2,
            };

            for ($i = 1; $i <= $count; $i++) {
                $prefix = $area->name === 'VIP Room' ? 'VIP' : 'Meja';
                $data[] = [
                    'area_id'    => $area->id,
                    'table_name' => "{$prefix} {$i}",
                    'token'      => bin2hex(random_bytes(32)),
                    'is_active'  => true,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
            }
        }

        $this->db->table('tables')->insertBatch($data);
    }
}
