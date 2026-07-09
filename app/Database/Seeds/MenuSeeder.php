<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run()
    {
        $menus = [
            // Coffee (category_id = 1)
            ['category_id' => 1, 'name' => 'Espresso',           'price' => 20000, 'description' => 'Espresso murni pilihan, strong & bold.'],
            ['category_id' => 1, 'name' => 'Americano',          'price' => 25000, 'description' => 'Espresso dengan tambahan air panas.'],
            ['category_id' => 1, 'name' => 'Cafe Latte',         'price' => 30000, 'description' => 'Espresso dengan steamed milk.'],
            ['category_id' => 1, 'name' => 'Cappuccino',         'price' => 30000, 'description' => 'Espresso dengan steamed milk & foam.'],
            ['category_id' => 1, 'name' => 'Caramel Macchiato',  'price' => 35000, 'description' => 'Perpaduan espresso, susu, dan saus karamel.'],
            ['category_id' => 1, 'name' => 'Mocha',              'price' => 35000, 'description' => 'Espresso dengan cokelat dan steamed milk.'],
            ['category_id' => 1, 'name' => 'Cold Brew',          'price' => 30000, 'description' => 'Kopi seduh dingin 12 jam, smooth & rendah asam.'],
            ['category_id' => 1, 'name' => 'Affogato',           'price' => 32000, 'description' => 'Espresso panas dituang di atas es krim vanila.'],

            // Non Coffee (category_id = 2)
            ['category_id' => 2, 'name' => 'Matcha Latte',       'price' => 30000, 'description' => 'Matcha asli Jepang dengan steamed milk.'],
            ['category_id' => 2, 'name' => 'Taro Latte',         'price' => 30000, 'description' => 'Minuman taro creamy dengan steamed milk.'],
            ['category_id' => 2, 'name' => 'Chocolate',          'price' => 28000, 'description' => 'Minuman cokelat panas/dingin pilihan.'],
            ['category_id' => 2, 'name' => 'Red Velvet',         'price' => 32000, 'description' => 'Red velvet latte dengan cream cheese foam.'],
            ['category_id' => 2, 'name' => 'Lemon Tea',          'price' => 18000, 'description' => 'Teh segar dengan perasan lemon asli.'],
            ['category_id' => 2, 'name' => 'Lychee Tea',         'price' => 22000, 'description' => 'Teh buah lychee dengan pearls.'],
            ['category_id' => 2, 'name' => 'Mango Smoothie',     'price' => 28000, 'description' => 'Smoothie mangga segar dengan yogurt.'],
            ['category_id' => 2, 'name' => 'Mineral Water',      'price' => 5000,  'description' => 'Air mineral kemasan.'],

            // Snacks (category_id = 3)
            ['category_id' => 3, 'name' => 'French Fries',       'price' => 22000, 'description' => 'Kentang goreng renyah dengan saus sambal & mayonaise.'],
            ['category_id' => 3, 'name' => 'Chicken Wings',      'price' => 32000, 'description' => 'Sayap ayam goreng dengan saus BBQ pedas manis.'],
            ['category_id' => 3, 'name' => 'Nachos',             'price' => 28000, 'description' => 'Nachos dengan keju leleh, salsa, dan guacamole.'],
            ['category_id' => 3, 'name' => 'Spring Rolls',       'price' => 20000, 'description' => 'Lumpia isi sayuran segar, crispy.'],
            ['category_id' => 3, 'name' => 'Cesar Salad',        'price' => 30000, 'description' => 'Selada segar dengan crouton, keju parmesan, dan dressing cesar.'],
            ['category_id' => 3, 'name' => 'Garlic Bread',       'price' => 20000, 'description' => 'Roti panggang dengan butter garlic & herbs.'],
            ['category_id' => 3, 'name' => 'Fish & Chips',       'price' => 35000, 'description' => 'Ikan fillet goreng tepung dengan kentang goreng & tartar sauce.'],

            // Pastry (category_id = 4)
            ['category_id' => 4, 'name' => 'Croissant',          'price' => 18000, 'description' => 'Croissant butter Prancis, flaky & buttery.'],
            ['category_id' => 4, 'name' => 'Banana Bread',       'price' => 16000, 'description' => 'Roti pisang moist dengan walnut.'],
            ['category_id' => 4, 'name' => 'Cheesecake',         'price' => 28000, 'description' => 'New York style cheesecake dengan berry sauce.'],
            ['category_id' => 4, 'name' => 'Brownies',           'price' => 20000, 'description' => 'Brownies cokelat fudgy dengan topping almond.'],
            ['category_id' => 4, 'name' => 'Danish Pastry',      'price' => 22000, 'description' => 'Pastry puff isi cream cheese & buah.'],
            ['category_id' => 4, 'name' => 'Muffin Blueberry',   'price' => 16000, 'description' => 'Muffin blueberry lembut dengan streusel topping.'],
            ['category_id' => 4, 'name' => 'Panna Cotta',        'price' => 25000, 'description' => 'Pudding Italia creamy dengan mango puree.'],
        ];

        foreach ($menus as $menu) {
            $this->db->table('menus')->insert([
                'category_id'  => $menu['category_id'],
                'name'         => $menu['name'],
                'price'        => $menu['price'],
                'description'  => $menu['description'],
                'is_active'    => 1,
                'images'       => null,
            ]);
        }

        echo count($menus) . " menu items seeded.\n";
    }
}
