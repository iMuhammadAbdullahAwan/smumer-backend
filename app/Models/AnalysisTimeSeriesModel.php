<?php

namespace App\Models;

use CodeIgniter\Model;

class AnalysisTimeSeriesModel extends Model
{
    protected $table            = 'analysis_time_series';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id', 'analysis_id', 'year', 'cover', 'ndvi'
    ];

    protected $useTimestamps = false;
}
