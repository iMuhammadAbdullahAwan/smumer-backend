<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\AnalysisTimeSeriesModel;

class Analyses extends ResourceController
{
    protected $modelName = 'App\Models\AnalysisModel';
    protected $format    = 'json';

    /**
     * GET /api/analyses?user_id={userId}&saved=1
     * Returns all analyses, optionally filtered by user_id and/or saved_by_user.
     */
    public function index()
    {
        $userId = $this->request->getVar('user_id');
        $saved  = $this->request->getVar('saved');
        $query  = $this->model;

        if ($userId) {
            $query = $query->where('user_id', $userId);
        }
        if ($saved === '1') {
            $query = $query->where('saved_by_user', 1);
        }

        $analyses = $query->findAll();
        foreach ($analyses as &$a) {
            $a = $this->decodeFields($a);
        }

        return $this->respond(['status' => 'success', 'data' => $analyses]);
    }

    /**
     * GET /api/analyses/{id}
     * Returns a single analysis with its time-series data.
     */
    public function show($id = null)
    {
        $analysis = $this->model->find($id);
        if (!$analysis) {
            return $this->failNotFound('Analysis not found with id: ' . $id);
        }

        $analysis = $this->decodeFields($analysis);

        $tsModel              = new AnalysisTimeSeriesModel();
        $analysis['time_series'] = $tsModel->where('analysis_id', $id)->orderBy('year', 'ASC')->findAll();

        return $this->respond(['status' => 'success', 'data' => $analysis]);
    }

    /**
     * POST /api/analyses
     * Create a new analysis with optional time-series data.
     * Body: { id?, user_id, area_id?, area_name, bounds[], saved_by_user, gee_source,
     *         ai_summary, ai_risk_level, ai_causes[], ai_recommendations[],
     *         metadata_resolution, metadata_source, time_series[] }
     */
    public function create()
    {
        helper('uuid');
        $data = $this->request->getJSON(true);

        if (empty($data['id'])) {
            $data['id'] = generate_uuid();
        }

        // Extract time_series before saving analysis
        $timeSeries = $data['time_series'] ?? [];
        unset($data['time_series']);

        // Encode JSON fields
        if (isset($data['bounds']))           $data['bounds']           = json_encode($data['bounds']);
        if (isset($data['ai_causes']))        $data['ai_causes']        = json_encode($data['ai_causes']);
        if (isset($data['ai_recommendations'])) $data['ai_recommendations'] = json_encode($data['ai_recommendations']);

        $db = \Config\Database::connect();
        $db->transStart();

        if (!$this->model->insert($data)) {
            $db->transRollback();
            return $this->failValidationErrors($this->model->errors());
        }

        if (!empty($timeSeries)) {
            $tsModel = new AnalysisTimeSeriesModel();
            foreach ($timeSeries as $ts) {
                $ts['id']          = generate_uuid();
                $ts['analysis_id'] = $data['id'];
                if (!$tsModel->insert($ts)) {
                    $db->transRollback();
                    return $this->failServerError('Failed to save time series data.');
                }
            }
        }

        $db->transComplete();

        if (!$db->transStatus()) {
            return $this->failServerError('Transaction failed. Analysis not saved.');
        }

        // Return full analysis with time_series
        $created = $this->decodeFields($this->model->find($data['id']));
        $tsModel = new AnalysisTimeSeriesModel();
        $created['time_series'] = $tsModel->where('analysis_id', $data['id'])->findAll();

        return $this->respondCreated(['status' => 'created', 'data' => $created]);
    }

    /**
     * PUT /api/analyses/{id}
     * Update an existing analysis (e.g. mark as saved/unsaved).
     */
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);

        if (!$this->model->find($id)) {
            return $this->failNotFound('Analysis not found with id: ' . $id);
        }

        if (isset($data['bounds']))           $data['bounds']           = json_encode($data['bounds']);
        if (isset($data['ai_causes']))        $data['ai_causes']        = json_encode($data['ai_causes']);
        if (isset($data['ai_recommendations'])) $data['ai_recommendations'] = json_encode($data['ai_recommendations']);

        if (!$this->model->update($id, $data)) {
            return $this->failValidationErrors($this->model->errors());
        }

        $updated = $this->decodeFields($this->model->find($id));
        $tsModel = new AnalysisTimeSeriesModel();
        $updated['time_series'] = $tsModel->where('analysis_id', $id)->findAll();

        return $this->respond(['status' => 'success', 'data' => $updated]);
    }

    /**
     * DELETE /api/analyses/{id}
     */
    public function delete($id = null)
    {
        if (!$this->model->find($id)) {
            return $this->failNotFound('Analysis not found with id: ' . $id);
        }

        $this->model->delete($id);
        return $this->respondDeleted(['status' => 'deleted', 'id' => $id]);
    }

    // ---------------------
    // Private helpers
    // ---------------------

    private function decodeFields(array $a): array
    {
        $a['bounds']             = json_decode($a['bounds'] ?? '[]', true);
        $a['ai_causes']          = json_decode($a['ai_causes'] ?? '[]', true);
        $a['ai_recommendations'] = json_decode($a['ai_recommendations'] ?? '[]', true);
        return $a;
    }
}
