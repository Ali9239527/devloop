<?php

namespace App\Repositories\User;

use App\Models\ContactUs;
use Illuminate\Support\Facades\Storage;
use App\Helpers\UploadFiles;

class ContactUsRepository
{
    private $model;

    public function __construct(ContactUs $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->where('user_id',auth()->id())->paginate(6);
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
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
    public function deleteMany(array $ids)
    {
        return $this->model->where('user_id', auth()->id())->whereIn('id', $ids)->delete();
    }
}
