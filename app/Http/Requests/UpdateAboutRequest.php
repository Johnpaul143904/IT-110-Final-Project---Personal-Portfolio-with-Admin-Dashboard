<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAboutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_owner === true;
    }

    public function rules(): array
    {
        return [
            'about_me' => [
                'required',
                'string',
                'max:5000',
            ],

            'goals' => [
                'required',
                'string',
                'max:5000',
            ],

            'personal_background' => [
                'required',
                'string',
                'max:5000',
            ],
        ];
    }
}