<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class MonitoringHistory extends ResourceController
{
    protected $modelName = 'App\Models\MonitoringHistoryModel';
    protected $format    = 'json';

    /**
     * GET /api/history?area_id={areaId}&user_id={userId}
     * Returns monitoring history logs with optional filters.
     */
    public function index()
    {
        $areaId = $this->request->getVar('area_id');
        $userId = $this->request->getVar('user_id');
        $query  = $this->model;

        if ($areaId) {
            $query = $query->where('area_id', $areaId);
        }
        if ($userId) {
            $query = $query->where('user_id', $userId);
        }

        $records = $query->orderBy('date', 'DESC')->findAll();
        foreach ($records as &$record) {
            $record['recommendations'] = json_decode($record['recommendations'] ?? '[]', true);
        }

        return $this->respond(['status' => 'success', 'data' => $records]);
    }

    /**
     * GET /api/history/{id}
     */
    public function show($id = null)
    {
        $history = $this->model->find($id);
        if (!$history) {
            return $this->failNotFound('Monitoring history not found with id: ' . $id);
        }

        $history['recommendations'] = json_decode($history['recommendations'] ?? '[]', true);
        return $this->respond(['status' => 'success', 'data' => $history]);
    }

    /**
     * POST /api/history
     * Create a new monitoring history log.
     * Body: { id?, area_id, user_id, date, cover, ndvi, summary, risk_level, recommendations[] }
     */
    public function create()
    {
        helper('uuid');
        $data = $this->request->getJSON(true);

        if (empty($data['id'])) {
            $data['id'] = generate_uuid();
        }
        if (isset($data['recommendations']) && is_array($data['recommendations'])) {
            $data['recommendations'] = json_encode($data['recommendations']);
        }

        if (!$this->model->insert($data)) {
            return $this->failValidationErrors($this->model->errors());
        }

        $created = $this->model->find($data['id']);
        $created['recommendations'] = json_decode($created['recommendations'] ?? '[]', true);

        return $this->respondCreated(['status' => 'created', 'data' => $created]);
    }

    /**
     * DELETE /api/history/{id}
     */
    public function delete($id = null)
    {
        if (!$this->model->find($id)) {
            return $this->failNotFound('Monitoring history not found with id: ' . $id);
        }

        $this->model->delete($id);
        return $this->respondDeleted(['status' => 'deleted', 'id' => $id]);
    }
}
