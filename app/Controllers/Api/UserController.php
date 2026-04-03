<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;


class UserController extends ResourceController
{
   protected $modelName = 'App\Models\UsersModel';
   protected $format    = 'json';


   // https://codeigniter.com/user_guide/incoming/restful.html# Reference

    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    public function show($id = null)
    {
        $user = $this->model->find($id);

        if (!$user) {
            return $this->failNotFound('User not found');
        }

        return $this->respond($user);
    }

    public function create()
    {
        $rules = [
            'name'   => 'required',
            'email'  => 'required|valid_email|is_unique[users.email]',
            'mobile' => 'required|is_unique[users.mobile]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $file = $this->request->getFile('profile_pic');
        $fileName = null;

        if ($file && $file->isValid()) {
            $fileName = $file->getRandomName();
            $file->move('uploads/', $fileName);
        }

        $this->model->save([
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'mobile' => $this->request->getPost('mobile'),
            'profile_pic' => $fileName
        ]);

        return $this->respondCreated(['message' => 'User Created']);
    }

    public function update($id = null)
    {
        $user = $this->model->find($id);

        if (!$user) {
            return $this->failNotFound('User not found ');
        }

        $data = $this->request->getPost();

        $file = $this->request->getFile('profile_pic');

        if ($file && $file->isValid()) {
            $fileName = $file->getRandomName();
            $file->move('uploads/', $fileName);
            $data['profile_pic'] = $fileName;
        }

        $this->model->update($id, $data);

        return $this->respond(['message' => 'User Updated']);
    }

    public function delete($id = null)
    {
        $user = $this->model->find($id);

        if (!$user) {
            return $this->failNotFound('User not found');
        }

        if ($user['profile_pic'] && file_exists('uploads/' . $user['profile_pic'])) {
            unlink('uploads/' . $user['profile_pic']);
        }

        $this->model->delete($id);

        return $this->respondDeleted(['message' => 'User Deleted']);
    }
}
