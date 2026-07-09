<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDescriptionAndImagesToMenus extends Migration
{
    public function up()
    {
        $this->forge->addColumn('menus', [
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'images' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);

        $db = db_connect();
        $existing = $db->query("SELECT id, image FROM menus WHERE image IS NOT NULL AND image != ''")->getResult();

        foreach ($existing as $row) {
            $images = json_encode([$row->image]);
            $db->query("UPDATE menus SET images = ? WHERE id = ?", [$images, $row->id]);
        }

        $this->forge->dropColumn('menus', 'image');
    }

    public function down()
    {
        $this->forge->addColumn('menus', [
            'image' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'images',
            ],
        ]);

        $db = db_connect();
        $existing = $db->query("SELECT id, images FROM menus WHERE images IS NOT NULL")->getResult();

        foreach ($existing as $row) {
            $imgs = json_decode($row->images, true);
            $first = is_array($imgs) ? $imgs[0] : null;
            if ($first) {
                $db->query("UPDATE menus SET image = ? WHERE id = ?", [$first, $row->id]);
            }
        }

        $this->forge->dropColumn('menus', 'images');
        $this->forge->dropColumn('menus', 'description');
    }
}
