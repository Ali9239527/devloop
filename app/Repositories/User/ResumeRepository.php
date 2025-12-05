<?php

namespace App\Repositories\User;

use App\Models\Resume;
use Illuminate\Support\Facades\Storage;
use App\Helper\UploadFiles;
use App\Models\Skill;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Language;
use App\Models\Certificate;

class ResumeRepository
{
    private $model;

    public function __construct(Resume $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->where('user_id',auth()->id())->first();
    }

    public function find($id)
    {
        return $this->model->with('skills','educations','experiences','languages','certificates')->findOrFail($id);
    }

    public function create(array $data)
    {
        // Handle profile image upload
        if (isset($data['image'])) {
            $imagePath = UploadFiles::upload($data['image'], 'resume');
            $data['image'] = $imagePath;
        }

        // Assign authenticated user ID
        $data['user_id'] = auth()->id();

        // Create the main model (resume)
        $resume = $this->model->create($data);

        // Handle skills
        if (isset($data['skills']['name']) && is_array($data['skills']['name']) && !empty($data['skills']['name'])) {
            foreach ($data['skills']['name'] as $index => $name) {
                if (!empty($name)) {
                    Skill::create([
                        'resume_id' => $resume->id,
                        'name' => $name,
                        'rating' => $data['skills']['rating'][$index] ?? null,
                    ]);
                }
            }
        }

        // Handle languages
        if (isset($data['languages']['language']) && is_array($data['languages']['language']) && !empty($data['languages']['language'])) {
            foreach ($data['languages']['language'] as $index => $language) {
                if (!empty($language)) {
                    Language::create([
                        'resume_id' => $resume->id,
                        'name' => $language,
                        'rating' => $data['languages']['rating'][$index] ?? null,
                    ]);
                }
            }
        }

        // Handle experience
        if (isset($data['experience']['company']) && is_array($data['experience']['company']) && !empty($data['experience']['company'])) {
            foreach ($data['experience']['company'] as $index => $company) {
                if (!empty($company)) {
                    if(isset($data['experience']['present'][$index]))
                        {
                            $data['experience']['present'][$index]=true;
                        }
                    Experience::create([
                        'resume_id' => $resume->id,
                        'company' => $company,
                        'role' => $data['experience']['role'][$index] ?? null,
                        'starting_date' => $data['experience']['starting_date'][$index] ?? null,
                        'ending_date' => $data['experience']['ending_date'][$index] ?? null,
                        'job_description' => $data['experience']['job_description'][$index] ?? null,
                        'present' => $data['experience']['present'][$index] ?? false,
                    ]);
                }
            }
        }

        // Handle education
        if (isset($data['education']['name']) && is_array($data['education']['name']) && !empty($data['education']['name'])) {
            foreach ($data['education']['name'] as $index => $name) {
                if (!empty($name)) {
                    if(isset($data['education']['present'][$index] ))
                        {
                            $data['education']['present'][$index] =true;
                        }
                    Education::create([
                        'resume_id' => $resume->id,
                        'name' => $name,
                        'school' => $data['education']['school'][$index] ?? null,
                        'starting_date' => $data['education']['starting_date'][$index] ?? null,
                        'ending_date' => $data['education']['ending_date'][$index] ?? null,
                        'present' => $data['education']['present'][$index] ?? false,
                    ]);
                }
            }
        }

        // Handle certificates
        if (isset($data['certificates']['name']) && is_array($data['certificates']['name']) && !empty($data['certificates']['name'])) {
            foreach ($data['certificates']['name'] as $index => $name) {
                if (!empty($name)) {
                    Certificate::create([
                        'resume_id' => $resume->id,
                        'name' => $name,
                        'organization' => $data['certificates']['organization'][$index] ?? null,
                        'description' => $data['certificates']['description'][$index] ?? null,
                        'complete_date' => $data['certificates']['complete_date'][$index] ?? null,
                    ]);
                }
            }
        }

        return $resume;
    }



    public function update($id, array $data)
    {
        // Retrieve the existing resume
        $resume = $this->model->findOrFail($id);

        // Update the main resume model (image and other details)
        if (isset($data['image'])) {
            if ($resume->image) {
                UploadFiles::delete($resume->image,'resume');
            }
            $imagePath = UploadFiles::upload($data['image'], 'resume');
            $data['image'] = $imagePath;
        }

        // Update the resume fields with new data
        $resume->update($data);

        // Handle skills - Update existing skills or create new ones
        if (isset($data['skills']['name']) && is_array($data['skills']['name']) && !empty($data['skills']['name'])) {
            // Delete existing skills before updating
            $resume->skills()->delete();

            foreach ($data['skills']['name'] as $index => $name) {
                if (!empty($name)) {
                    Skill::create([
                        'resume_id' => $resume->id,
                        'name' => $name,
                        'rating' => $data['skills']['rating'][$index] ?? null,
                    ]);
                }
            }
        }

        // Handle languages - Update existing languages or create new ones
        if (isset($data['languages']['language']) && is_array($data['languages']['language']) && !empty($data['languages']['language'])) {
            // Delete existing languages before updating
            $resume->languages()->delete();

            foreach ($data['languages']['language'] as $index => $language) {
                if (!empty($language)) {
                    Language::create([
                        'resume_id' => $resume->id,
                        'name' => $language,
                        'rating' => $data['languages']['rating'][$index] ?? null,
                    ]);
                }
            }
        }

        // Handle experience - Update existing experience or create new ones
        if (isset($data['experience']['company']) && is_array($data['experience']['company']) && !empty($data['experience']['company'])) {
            // Delete existing experiences before updating
            $resume->experiences()->delete();

            foreach ($data['experience']['company'] as $index => $company) {
                if (!empty($company)) {
                    if(isset($data['experience']['present'][$index]))
                    {
                        $data['experience']['present'][$index] =true;
                    }
                    Experience::create([
                        'resume_id' => $resume->id,
                        'company' => $company,
                        'role' => $data['experience']['role'][$index] ?? null,
                        'starting_date' => $data['experience']['starting_date'][$index] ?? null,
                        'ending_date' => $data['experience']['ending_date'][$index] ?? null,
                        'job_description' => $data['experience']['job_description'][$index] ?? null,
                        'present' => $data['experience']['present'][$index] ?? false,
                    ]);
                }
            }
        }

        // Handle education - Update existing education or create new ones
        if (isset($data['education']['name']) && is_array($data['education']['name']) && !empty($data['education']['name'])) {
            // Delete existing education before updating
            $resume->educations()->delete();

            foreach ($data['education']['name'] as $index => $name) {
                if (!empty($name)) {
                    if(isset($data['education']['present'][$index]))
                    {
                        $data['education']['present'][$index] =true;
                    }
                    Education::create([
                        'resume_id' => $resume->id,
                        'name' => $name,
                        'school' => $data['education']['school'][$index] ?? null,
                        'starting_date' => $data['education']['starting_date'][$index] ?? null,
                        'ending_date' => $data['education']['ending_date'][$index] ?? null,
                        'present' => $data['education']['present'][$index] ?? false,
                    ]);
                }
            }
        }

        // Handle certificates - Update existing certificates or create new ones
        if (isset($data['certificates']['name']) && is_array($data['certificates']['name']) && !empty($data['certificates']['name'])) {
            // Delete existing certificates before updating
            $resume->certificates()->delete();

            foreach ($data['certificates']['name'] as $index => $name) {
                if (!empty($name)) {
                    Certificate::create([
                        'resume_id' => $resume->id,
                        'name' => $name,
                        'organization' => $data['certificates']['organization'][$index] ?? null,
                        'description' => $data['certificates']['description'][$index] ?? null,
                        'complete_date' => $data['certificates']['complete_date'][$index] ?? null,
                    ]);
                }
            }
        }

        return $resume;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        if ($model->image) {
            UploadFiles::delete($model->image,'resume');
        }

        return $model->delete();
    }
}