<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'name'=>'required|string|max:225',
            'description'=>'required|max:225',
            'image'=>'required',
        ];
    }
}