<?php

namespace App\Models;

use CodeIgniter\Model;

class MonitoredAreaModel extends Model
{
    protected $table            = 'monitored_areas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id', 'user_id', 'name', 'lat', 'lng', 'bounds', 'status', 
        'start_date', 'last_analysis_date', 'next_analysis_date'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
