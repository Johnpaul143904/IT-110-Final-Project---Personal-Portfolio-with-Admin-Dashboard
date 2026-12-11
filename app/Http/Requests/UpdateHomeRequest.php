<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHomeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_owner === true;
    }

    public function rules(): array
    {
        return [
            'full_name' => [
                'required',
                'string',
                'max:255'
            ],

            'professional_title' => [
                'required',
                'string',
                'max:255'
            ],

            'introduction' => [
                'required',
                'string',
                'max:5000'
            ],

            'profile_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120'
            ],
        ];
    }

}