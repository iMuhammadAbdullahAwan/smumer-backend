<?php

namespace App\Models;

use CodeIgniter\Model;

class AnalysisModel extends Model
{
    protected $table            = 'analyses';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id', 'user_id', 'area_id', 'area_name', 'bounds', 'saved_by_user', 
        'saved_at', 'gee_source', 'ai_summary', 'ai_risk_level', 'ai_causes', 
        'ai_recommendations', 'metadata_resolution', 'metadata_source'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
