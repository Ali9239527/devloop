<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class ResumeRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'image' => 'required',
            'designation' => 'required|string|max:255',
            'description'=>'required',
            'phone1' => 'required|max:15',
            'email' => 'required|email|max:255',
            'address' => 'required',
            'phone2' => 'nullable|max:15',
            'languages' => 'nullable|array',
            'certificates' => 'nullable|array',
            'education' => 'nullable|array',
            'experience' => 'nullable|array',
            'skills' => 'nullable|array',
            'linkedin'=>'nullable|url',
            'instagram'=>'nullable|url',
            'facebook' =>'nullable|url',
        ];
    }
}