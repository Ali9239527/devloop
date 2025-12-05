<?php

namespace App\Repositories\Admin;

use App\Models\Plan;
use Illuminate\Support\Facades\Storage;
use App\Helpers\UploadFiles;
use App\Models\PlanFeature;

class PlanRepository
{
    private $model;

    public function __construct(Plan $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->all();
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        $plan= $this->model->create($data);
        if(isset($data['features']) && is_array($data['features']))
        {
            foreach($data['features'] as $feature)
            {
                PlanFeature::create([
                    'plan_id'=>$plan->id,
                    'name'=>$feature,
                ]);
            }

        }
        return $plan;
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $model->update($data);
        if(isset($data['features']) && is_array($data['features']))
        {
            $model->features()->delete();
            foreach($data['features'] as $feature)
            {
                PlanFeature::create([
                    'plan_id'=>$model->id,
                    'name'=>$feature,
                ]);
            }

        }

        return $model;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        return $model->delete();
    }
}