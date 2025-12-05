<?php

namespace App\Repositories\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use App\Helpers\UploadFiles;

class UserRepository
{
    private $model;

    public function __construct(User $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->whereDoesntHave('roles', function ($query) {
            $query->where('name', 'admin');
        })->get();
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        $data['role']='user';
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $model->update($data);

        return $model;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        return $model->delete();
    }
}