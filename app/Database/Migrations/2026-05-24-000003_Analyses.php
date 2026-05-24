<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Analyses extends Migration
{
    public function up()
    {
        $sql = "CREATE TABLE IF NOT EXISTS `analyses` (
            `id`                  VARCHAR(36)  NOT NULL,
            `user_id`             VARCHAR(36)  NOT NULL,
            `area_id`             VARCHAR(36)  NULL,
            `area_name`           VARCHAR(255) NOT NULL,
            `bounds`              JSON         NULL,
            `saved_by_user`       TINYINT(1)   NOT NULL DEFAULT 0,
            `saved_at`            DATETIME     NULL,
            `gee_source`          VARCHAR(255) NULL,
            `ai_summary`          TEXT         NULL,
            `ai_risk_level`       VARCHAR(50)  NULL,
            `ai_causes`           JSON         NULL,
            `ai_recommendations`  JSON         NULL,
            `metadata_resolution` VARCHAR(100) NULL,
            `metadata_source`     VARCHAR(100) NULL,
            `created_at`          DATETIME     NULL,
            `updated_at`          DATETIME     NULL,
            PRIMARY KEY (`id`),
            KEY `analyses_user_id_idx` (`user_id`),
            KEY `analyses_area_id_idx` (`area_id`),
            CONSTRAINT `fk_analyses_user_id`
                FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
                ON DELETE CASCADE ON UPDATE CASCADE,
            CONSTRAINT `fk_analyses_area_id`
                FOREIGN KEY (`area_id`) REFERENCES `monitored_areas` (`id`)
                ON DELETE SET NULL ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        $this->db->query($sql);
    }

    public function down()
    {
        $this->db->query('DROP TABLE IF EXISTS `analyses`;');
    }
}
