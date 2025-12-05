<?php

namespace App\Repositories\User;

use App\Models\Service;
use Illuminate\Support\Facades\Storage;
use App\Helper\UploadFiles;

class ServiceRepository
{
    private $model;

    public function __construct(Service $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->where('user_id',auth()->id())->paginate(3);
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        $data['user_id']=auth()->id();
        if (isset($data['image'])) {
            $imagePath = UploadFiles::upload($data['image'], 'service');
            $data['image'] = $imagePath;
        }

        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        if (isset($data['image'])) {
            if ($model->image) {
                UploadFiles::delete($model->image,'service');
            }
            $data['image'] = UploadFiles::upload($data['image'], 'service');
        }
        $model->update($data);

        return $model;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        if ($model->image) {
            UploadFiles::delete($model->image,'service');
        }

        return $model->delete();
    }
}