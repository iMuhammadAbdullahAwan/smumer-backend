<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AnalysisTimeSeries extends Migration
{
    public function up()
    {
        $sql = "CREATE TABLE IF NOT EXISTS `analysis_time_series` (
            `id`          VARCHAR(36)   NOT NULL,
            `analysis_id` VARCHAR(36)   NOT NULL,
            `year`        SMALLINT      NOT NULL,
            `cover`       DECIMAL(5,2)  NOT NULL DEFAULT 0.00,
            `ndvi`        DECIMAL(6,4)  NOT NULL DEFAULT 0.0000,
            PRIMARY KEY (`id`),
            KEY `ats_analysis_id_idx` (`analysis_id`),
            CONSTRAINT `fk_ats_analysis_id`
                FOREIGN KEY (`analysis_id`) REFERENCES `analyses` (`id`)
                ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        $this->db->query($sql);
    }

    public function down()
    {
        $this->db->query('DROP TABLE IF EXISTS `analysis_time_series`;');
    }
}
