<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddQcRoleToUsers extends Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE users MODIFY COLUMN role ENUM('admin','kasir','kitchen','barista','qc') DEFAULT 'kasir'");
    }

    public function down()
    {
        $this->db->query("ALTER TABLE users MODIFY COLUMN role ENUM('admin','kasir','kitchen','barista') DEFAULT 'kasir'");
    }
}
