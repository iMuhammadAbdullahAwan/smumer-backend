<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class MonitoredAreas extends ResourceController
{
    protected $modelName = 'App\Models\MonitoredAreaModel';
    protected $format    = 'json';

    /**
     * GET /api/areas?user_id={userId}
     * Returns all monitored areas (optionally filtered by user_id).
     */
    public function index()
    {
        $userId = $this->request->getVar('user_id');
        $query  = $this->model;

        if ($userId) {
            $query = $query->where('user_id', $userId);
        }

        $areas = $query->findAll();
        foreach ($areas as &$area) {
            $area['bounds'] = json_decode($area['bounds'], true);
        }

        return $this->respond(['status' => 'success', 'data' => $areas]);
    }

    /**
     * GET /api/areas/{id}
     */
    public function show($id = null)
    {
        $area = $this->model->find($id);
        if (!$area) {
            return $this->failNotFound('Monitored area not found with id: ' . $id);
        }

        $area['bounds'] = json_decode($area['bounds'], true);
        return $this->respond(['status' => 'success', 'data' => $area]);
    }

    /**
     * POST /api/areas
     * Create a new monitored area.
     * Body: { id, user_id, name, lat, lng, bounds[], status, start_date }
     */
    public function create()
    {
        helper('uuid');
        $data = $this->request->getJSON(true);

        if (empty($data['id'])) {
            $data['id'] = generate_uuid();
        }
        if (isset($data['bounds']) && is_array($data['bounds'])) {
            $data['bounds'] = json_encode($data['bounds']);
        }

        if (!$this->model->insert($data)) {
            return $this->failValidationErrors($this->model->errors());
        }

        $created         = $this->model->find($data['id']);
        $created['bounds'] = json_decode($created['bounds'], true);

        return $this->respondCreated(['status' => 'created', 'data' => $created]);
    }

    /**
     * PUT /api/areas/{id}
     * Update area details or status (active/paused).
     */
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);

        if (!$this->model->find($id)) {
            return $this->failNotFound('Monitored area not found with id: ' . $id);
        }
        if (isset($data['bounds']) && is_array($data['bounds'])) {
            $data['bounds'] = json_encode($data['bounds']);
        }

        if (!$this->model->update($id, $data)) {
            return $this->failValidationErrors($this->model->errors());
        }

        $updated         = $this->model->find($id);
        $updated['bounds'] = json_decode($updated['bounds'], true);

        return $this->respond(['status' => 'success', 'data' => $updated]);
    }

    /**
     * DELETE /api/areas/{id}
     */
    public function delete($id = null)
    {
        if (!$this->model->find($id)) {
            return $this->failNotFound('Monitored area not found with id: ' . $id);
        }

        $this->model->delete($id);
        return $this->respondDeleted(['status' => 'deleted', 'id' => $id]);
    }
}
