<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class HomeContentRequest extends FormRequest
{
    public function authorize()
    {
        // présuppose que tu as un middleware is_admin
        return auth()->check() && auth()->user()->is_admin;
    }

    public function rules()
    {
        return [
            'title'   => ['nullable','string','max:255'],
            'content' => ['nullable','string'],
            'image'   => ['nullable','image','max:2048'], // <= 2MB
            'order'   => ['nullable','integer'],
            'active'  => ['nullable','boolean'],
        ];
    }
}
