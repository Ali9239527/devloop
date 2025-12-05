<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name'=>'required|string|max:225',
            'email'=>'required|email|unique:users,email',
            'password'=>'required',
        ];
    }
}