<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PlanRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'name'=>'required|string|max:225',
            'price'=>'required',
            'features'=>'required|array',
        ];
    }
}