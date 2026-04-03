<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class TasksController extends ResourceController
{
   protected $modelName = 'App\Models\TasksModel';
    protected $format    = 'json';

    public function index()
    {
         return $this->respond($this->model->findAll());
    }

    public function show($id = null)
    {
        $task = $this->model->find($id);

        if (!$task) {
            return $this->failNotFound('Task not found');
        }

        return $this->respond($task);
    }

    public function create()
    {
        $rules = [
            'user_id' => 'required',
            'task_name' => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->model->save($this->request->getJSON(true));

        return $this->respondCreated(['message' => 'Task Created']);
    }

   public function update($id = null)
        {
            $data = $this->request->getJSON(true); 

            if (empty($data)) {
                return $this->fail('No data received');
            }

            $this->model->update($id, $data);

            return $this->respond(['message' => 'Task Updated Sucessfully']);
        }               

    public function delete($id = null)
    {
        $this->model->delete($id);

        return $this->respondDeleted(['message' => 'Task Deleted']);
    }
}
