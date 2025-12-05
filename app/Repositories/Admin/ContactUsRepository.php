<?php

namespace App\Repositories\Admin;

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


}