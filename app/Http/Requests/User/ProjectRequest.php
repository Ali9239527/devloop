<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;


class ProjectRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name'=>'required|string|max:225',
            'description'=>'required',
            'banner_image'=>'required',
            'images'=>'required',
            'link'=>'nullable|url',
        ];
    }
}