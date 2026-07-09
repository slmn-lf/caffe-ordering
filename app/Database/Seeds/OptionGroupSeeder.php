<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OptionGroupSeeder extends Seeder
{
    public function run()
    {
        // Groups
        $groups = [
            [
                'name'        => 'Beans',
                'type'        => 'select',
                'is_required' => 1,
                'sort_order'  => 1,
            ],
            [
                'name'        => 'Ice Level',
                'type'        => 'select',
                'is_required' => 0,
                'sort_order'  => 2,
            ],
            [
                'name'        => 'Sugar Level',
                'type'        => 'select',
                'is_required' => 0,
                'sort_order'  => 3,
            ],
        ];

        foreach ($groups as $group) {
            $this->db->table('menu_option_groups')->insert($group);
        }

        // Values
        $values = [
            // Beans
            ['group_id' => 1, 'label' => 'Single Origin',   'price_modifier' => 5000,  'is_default' => 0, 'sort_order' => 1],
            ['group_id' => 1, 'label' => 'Blend',            'price_modifier' => 0,     'is_default' => 1, 'sort_order' => 2],
            ['group_id' => 1, 'label' => 'Decaf',            'price_modifier' => 3000,  'is_default' => 0, 'sort_order' => 3],
            // Ice Level
            ['group_id' => 2, 'label' => 'Regular Ice',      'price_modifier' => 0,     'is_default' => 1, 'sort_order' => 1],
            ['group_id' => 2, 'label' => 'Less Ice',         'price_modifier' => 0,     'is_default' => 0, 'sort_order' => 2],
            ['group_id' => 2, 'label' => 'No Ice',           'price_modifier' => 0,     'is_default' => 0, 'sort_order' => 3],
            // Sugar Level
            ['group_id' => 3, 'label' => 'Regular Sugar',    'price_modifier' => 0,     'is_default' => 1, 'sort_order' => 1],
            ['group_id' => 3, 'label' => 'Less Sugar',       'price_modifier' => 0,     'is_default' => 0, 'sort_order' => 2],
            ['group_id' => 3, 'label' => 'No Sugar',         'price_modifier' => 0,     'is_default' => 0, 'sort_order' => 3],
        ];

        $this->db->table('menu_option_values')->insertBatch($values);
    }
}
