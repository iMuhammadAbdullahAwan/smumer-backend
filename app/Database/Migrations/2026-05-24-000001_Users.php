<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Users extends Migration
{
    public function up()
    {
        $sql = "CREATE TABLE IF NOT EXISTS `users` (
            `id`           VARCHAR(36)  NOT NULL,
            `email`        VARCHAR(255) NOT NULL,
            `display_name` VARCHAR(255) NULL,
            `created_at`   DATETIME     NULL,
            `updated_at`   DATETIME     NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `users_email_unique` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        $this->db->query($sql);
    }

    public function down()
    {
        $this->db->query('DROP TABLE IF EXISTS `users`;');
    }
}
