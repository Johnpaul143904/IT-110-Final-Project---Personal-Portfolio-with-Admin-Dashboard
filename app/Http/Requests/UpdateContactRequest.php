<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_owner === true;
    }

    public function rules(): array
    {
        return [
            'address' => [
                'required',
                'string',
                'max:500',
            ],

            'phone' => [
                'required',
                'string',
                'max:30',
                'regex:/^[0-9+() -]+$/',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'facebook' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }
}