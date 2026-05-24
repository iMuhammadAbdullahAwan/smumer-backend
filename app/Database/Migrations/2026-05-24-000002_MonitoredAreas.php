<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MonitoredAreas extends Migration
{
    public function up()
    {
        $sql = "CREATE TABLE IF NOT EXISTS `monitored_areas` (
            `id`                 VARCHAR(36)           NOT NULL,
            `user_id`            VARCHAR(36)           NOT NULL,
            `name`               VARCHAR(255)          NOT NULL,
            `lat`                DECIMAL(10,8)         NOT NULL,
            `lng`                DECIMAL(11,8)         NOT NULL,
            `bounds`             JSON                  NULL,
            `status`             ENUM('active','paused') NOT NULL DEFAULT 'active',
            `start_date`         DATETIME              NULL,
            `last_analysis_date` DATETIME              NULL,
            `next_analysis_date` DATETIME              NULL,
            `created_at`         DATETIME              NULL,
            `updated_at`         DATETIME              NULL,
            PRIMARY KEY (`id`),
            KEY `monitored_areas_user_id_idx` (`user_id`),
            CONSTRAINT `fk_ma_user_id`
                FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
                ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        $this->db->query($sql);
    }

    public function down()
    {
        $this->db->query('DROP TABLE IF EXISTS `monitored_areas`;');
    }
}
