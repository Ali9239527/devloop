<?php

namespace App\Repositories\User;

use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use App\Helper\UploadFiles;
use App\Models\ProjectImage;

class ProjectRepository
{
    private $model;

    public function __construct(Project $model)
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

        if (isset($data['banner_image'])) {
            $imagePath = UploadFiles::upload($data['banner_image'], 'project');
            $data['banner_image'] = $imagePath;
        }
        $data['user_id']=auth()->id();
        $project = $this->model->create($data);

        if (isset($data['images']) && is_array($data['images'])) {
            foreach ($data['images'] as $image) {
                $imagePath = UploadFiles::upload($image, 'project');
                ProjectImage::create([
                    'project_id' => $project->id,
                    'image' => $imagePath,
                ]);
            }
        }

        return $project;
    }


   public function update($id, $data)
{

    $project = $this->model->findOrFail($id);

    if (isset($data['banner_image'])) {
        if ($project->banner_image) {
            UploadFiles::delete($project->banner_image,'project');
        }

        $imagePath = UploadFiles::upload($data['banner_image'], 'project');
        $data['banner_image'] = $imagePath;
    }

    $project->update($data);
    return $project;
}


    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        if ($model->banner_image) {
            UploadFiles::delete($model->banner_image,'project');
        }
        $images=ProjectImage::where('project_id',$model->id)->get();
        foreach($images as $image)
        {
            UploadFiles::delete($image->image,'project');
        }

        return $model->delete();
    }

    public function images($id)
    {
        return ProjectImage::where('project_id',$id)->get();

    }

    public function imageDelete($id)
    {
       $image=ProjectImage::findOrFail($id);
       UploadFiles::delete($image->image,'project');
       $image->delete();
    }
    public function imageAdd($data,$id)
    {
        if(isset($data['image']))
        {
            $imagePath = UploadFiles::upload($data['image'], 'project');
            ProjectImage::create([
                'project_id' => $id,
                'image' => $imagePath,
            ]);
        }
        return true;
    }
}
