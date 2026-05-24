<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        helper('uuid');

        $userId = generate_uuid();
        $areaId1 = generate_uuid();
        $areaId2 = generate_uuid();
        $analysisId1 = generate_uuid();
        
        $now = date('Y-m-d H:i:s');

        // 1. Users
        $this->db->table('users')->insert([
            'id'           => $userId,
            'email'        => 'testuser@smumer.local',
            'display_name' => 'Demo User',
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);

        // 2. Monitored Areas
        $this->db->table('monitored_areas')->insertBatch([
            [
                'id'                 => $areaId1,
                'user_id'            => $userId,
                'name'               => 'Amazon Sector Alpha',
                'lat'                => -3.46530000,
                'lng'                => -62.21590000,
                'bounds'             => json_encode([[-3.45, -62.20], [-3.48, -62.22]]),
                'status'             => 'active',
                'start_date'         => date('Y-m-d H:i:s', strtotime('-60 days')),
                'last_analysis_date' => date('Y-m-d H:i:s', strtotime('-20 days')),
                'next_analysis_date' => $now,
                'created_at'         => $now,
                'updated_at'         => $now,
            ],
            [
                'id'                 => $areaId2,
                'user_id'            => $userId,
                'name'               => 'Congo Basin Beta',
                'lat'                => 0.22800000,
                'lng'                => 22.28850000,
                'bounds'             => json_encode([[0.20, 22.25], [0.25, 22.30]]),
                'status'             => 'paused',
                'start_date'         => date('Y-m-d H:i:s', strtotime('-120 days')),
                'last_analysis_date' => date('Y-m-d H:i:s', strtotime('-40 days')),
                'next_analysis_date' => date('Y-m-d H:i:s', strtotime('-20 days')),
                'created_at'         => $now,
                'updated_at'         => $now,
            ]
        ]);

        // 3. Analyses
        $this->db->table('analyses')->insert([
            'id'                  => $analysisId1,
            'user_id'             => $userId,
            'area_id'             => $areaId1,
            'area_name'           => 'Amazon Sector Alpha',
            'bounds'              => json_encode([[-3.45, -62.20], [-3.48, -62.22]]),
            'saved_by_user'       => 1,
            'saved_at'            => $now,
            'gee_source'          => 'Landsat-8',
            'ai_summary'          => 'Slight decrease in vegetation cover detected.',
            'ai_risk_level'       => 'Medium',
            'ai_causes'           => json_encode(['Drought', 'Logging']),
            'ai_recommendations'  => json_encode(['Increase monitoring frequency']),
            'metadata_resolution' => '30m',
            'metadata_source'     => 'USGS',
            'created_at'          => $now,
            'updated_at'          => $now,
        ]);

        // 4. Analysis Time Series
        $this->db->table('analysis_time_series')->insertBatch([
            [
                'id'          => generate_uuid(),
                'analysis_id' => $analysisId1,
                'year'        => 2021,
                'cover'       => 92.50,
                'ndvi'        => 0.8120,
            ],
            [
                'id'          => generate_uuid(),
                'analysis_id' => $analysisId1,
                'year'        => 2022,
                'cover'       => 88.00,
                'ndvi'        => 0.7600,
            ],
            [
                'id'          => generate_uuid(),
                'analysis_id' => $analysisId1,
                'year'        => 2023,
                'cover'       => 85.20,
                'ndvi'        => 0.7100,
            ]
        ]);

        // 5. Monitoring History
        $this->db->table('monitoring_history')->insertBatch([
            [
                'id'              => generate_uuid(),
                'area_id'         => $areaId1,
                'user_id'         => $userId,
                'date'            => date('Y-m-d H:i:s', strtotime('-40 days')),
                'cover'           => 86.50,
                'ndvi'            => 0.7200,
                'summary'         => 'Stable conditions.',
                'risk_level'      => 'Low',
                'recommendations' => json_encode(['Continue normal monitoring']),
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'id'              => generate_uuid(),
                'area_id'         => $areaId1,
                'user_id'         => $userId,
                'date'            => date('Y-m-d H:i:s', strtotime('-20 days')),
                'cover'           => 85.20,
                'ndvi'            => 0.7100,
                'summary'         => 'Slight decrease in vegetation cover detected.',
                'risk_level'      => 'Medium',
                'recommendations' => json_encode(['Increase monitoring frequency']),
                'created_at'      => $now,
                'updated_at'      => $now,
            ]
        ]);
        
        echo "Dummy data seeded successfully!\n";
    }
}
