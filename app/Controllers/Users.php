<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Users extends ResourceController
{
    protected $modelName = 'App\Models\UserModel';
    protected $format    = 'json';

    /**
     * GET /api/users
     * Returns all users.
     */
    public function index()
    {
        return $this->respond([
            'status' => 'success',
            'data'   => $this->model->findAll(),
        ]);
    }

    /**
     * GET /api/users/{id}
     * Returns a single user by ID.
     */
    public function show($id = null)
    {
        $user = $this->model->find($id);
        if ($user) {
            return $this->respond(['status' => 'success', 'data' => $user]);
        }
        return $this->failNotFound('User not found with id: ' . $id);
    }

    /**
     * POST /api/users
     * Create a new user (called after Firebase signup to store user data).
     * Body: { id, email, display_name }
     */
    public function create()
    {
        helper('uuid');
        $data = $this->request->getJSON(true);

        if (empty($data['id'])) {
            $data['id'] = generate_uuid();
        }

        if (!$this->model->insert($data)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respondCreated([
            'status'  => 'created',
            'data'    => $this->model->find($data['id']),
        ]);
    }

    /**
     * PUT /api/users/{id}
     * Update user profile fields.
     */
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);

        if (!$this->model->find($id)) {
            return $this->failNotFound('User not found with id: ' . $id);
        }

        if (!$this->model->update($id, $data)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respond([
            'status' => 'success',
            'data'   => $this->model->find($id),
        ]);
    }

    /**
     * DELETE /api/users/{id}
     */
    public function delete($id = null)
    {
        if (!$this->model->find($id)) {
            return $this->failNotFound('User not found with id: ' . $id);
        }

        $this->model->delete($id);
        return $this->respondDeleted(['status' => 'deleted', 'id' => $id]);
    }
}
