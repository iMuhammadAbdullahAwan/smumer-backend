<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MonitoringHistory extends Migration
{
    public function up()
    {
        $sql = "CREATE TABLE IF NOT EXISTS `monitoring_history` (
            `id`              VARCHAR(36)  NOT NULL,
            `area_id`         VARCHAR(36)  NOT NULL,
            `user_id`         VARCHAR(36)  NOT NULL,
            `date`            DATETIME     NOT NULL,
            `cover`           DECIMAL(5,2) NOT NULL DEFAULT 0.00,
            `ndvi`            DECIMAL(6,4) NOT NULL DEFAULT 0.0000,
            `summary`         TEXT         NULL,
            `risk_level`      VARCHAR(50)  NULL,
            `recommendations` JSON         NULL,
            `created_at`      DATETIME     NULL,
            `updated_at`      DATETIME     NULL,
            PRIMARY KEY (`id`),
            KEY `mh_area_id_idx`  (`area_id`),
            KEY `mh_user_id_idx`  (`user_id`),
            CONSTRAINT `fk_mh_area_id`
                FOREIGN KEY (`area_id`) REFERENCES `monitored_areas` (`id`)
                ON DELETE CASCADE ON UPDATE CASCADE,
            CONSTRAINT `fk_mh_user_id`
                FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
                ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        $this->db->query($sql);
    }

    public function down()
    {
        $this->db->query('DROP TABLE IF EXISTS `monitoring_history`;');
    }
}
