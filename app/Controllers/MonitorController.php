<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\MonitoredAreaModel;
use App\Models\MonitoringHistoryModel;
use App\Models\AnalysisModel;
use App\Models\AnalysisTimeSeriesModel;

class MonitorController extends ResourceController
{
    protected $format = 'json';

    public function __construct()
    {
        helper('uuid');
    }

    /**
     * GET /api/monitor/list
     */
    public function list()
    {
        $areaModel = new MonitoredAreaModel();
        // Assuming we return all areas for now, or filter by a default user if needed
        $areas = $areaModel->findAll();
        
        foreach ($areas as &$area) {
            $area['bounds'] = json_decode($area['bounds'], true);
        }

        return $this->respond($areas); // The mobile app expects the direct array
    }

    /**
     * GET /api/monitor/history/{id}
     */
    public function history($id = null)
    {
        if (!$id) return $this->failValidationError('Missing area ID');

        $historyModel = new MonitoringHistoryModel();
        $history = $historyModel->where('area_id', $id)->orderBy('date', 'DESC')->findAll();

        foreach ($history as &$entry) {
            $entry['recommendations'] = json_decode($entry['recommendations'], true);
            // The frontend expects the data object inside history
            $entry['data'] = [
                'cover' => $entry['cover'],
                'ndvi'  => $entry['ndvi']
            ];
        }

        return $this->respond($history);
    }

    /**
     * DELETE /api/monitor/delete/{id}
     */
    public function deleteArea($id = null)
    {
        if (!$id) return $this->failValidationError('Missing area ID');

        $areaModel = new MonitoredAreaModel();
        if ($areaModel->delete($id)) {
            return $this->respondDeleted(['status' => 'success']);
        }
        return $this->failNotFound('Area not found');
    }

    /**
     * POST /api/monitor/simulate-data
     */
    public function simulateData()
    {
        $data = $this->request->getJSON(true);
        $id = $data['id'] ?? null;

        if (!$id) return $this->failValidationError('Missing area ID');

        $areaModel = new MonitoredAreaModel();
        $area = $areaModel->find($id);

        if (!$area) return $this->failNotFound('Area not found');

        $area['bounds'] = json_decode($area['bounds'], true);

        // Simulate some random realistic variations
        $simulatedData = [
            'cover' => round(rand(700, 950) / 10, 2), // 70.0 to 95.0
            'ndvi'  => round(rand(5000, 8500) / 10000, 4) // 0.5000 to 0.8500
        ];

        return $this->respond([
            'area' => $area,
            'data' => $simulatedData,
            'date' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * POST /api/monitor/save-analysis
     */
    public function saveAnalysis()
    {
        $payload = $this->request->getJSON(true);
        $id = $payload['id'] ?? null;
        $analysis = $payload['analysis'] ?? null;
        $data = $payload['data'] ?? null;
        $date = $payload['date'] ?? date('Y-m-d H:i:s');

        if (!$id || !$analysis || !$data) {
            return $this->failValidationError('Missing required fields');
        }

        $areaModel = new MonitoredAreaModel();
        $area = $areaModel->find($id);

        if (!$area) return $this->failNotFound('Area not found');

        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Update Area last/next dates
        $areaModel->update($id, [
            'last_analysis_date' => $date,
            'next_analysis_date' => date('Y-m-d H:i:s', strtotime($date . ' + 20 days'))
        ]);

        // 2. Save Monitoring History
        $historyModel = new MonitoringHistoryModel();
        $historyId = generate_uuid();
        $historyModel->insert([
            'id'              => $historyId,
            'area_id'         => $id,
            'user_id'         => $area['user_id'],
            'date'            => $date,
            'cover'           => $data['cover'],
            'ndvi'            => $data['ndvi'],
            'summary'         => $analysis['summary'] ?? null,
            'risk_level'      => $analysis['riskLevel'] ?? null, // Note: frontend sends camelCase
            'recommendations' => isset($analysis['recommendations']) ? json_encode($analysis['recommendations']) : null,
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->failServerError('Failed to save analysis');
        }

        return $this->respondCreated(['status' => 'success', 'history_id' => $historyId]);
    }
}
