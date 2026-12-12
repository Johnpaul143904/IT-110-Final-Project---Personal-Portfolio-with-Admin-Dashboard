<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_owner === true;
    }

    public function rules(): array
    {
        $valueRules = match ($this->input('platform')) {
            'email' => ['email', 'max:255'],

            'phone' => [
                'max:30',
                'regex:/^[0-9+\s().-]+$/',
            ],

            'location' => ['max:500'],

            default => ['url:http,https', 'max:2048'],
        };

        return [
            'platform' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9_-]+$/',
            ],

            'label' => [
                'required',
                'string',
                'max:255',
            ],

            'value' => [
                'required',
                'string',
                ...$valueRules,
            ],

            'icon' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
                'max:9999',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'platform.required' => 'Please select a platform.',
            'label.required' => 'Please enter a display label.',
            'value.required' => 'Please enter the contact information.',
            'value.email' => 'Please enter a valid email address.',
            'value.url' => 'Please enter a valid HTTP or HTTPS URL.',
            'value.regex' => 'Please enter a valid phone number.',
            'sort_order.min' => 'Sort order cannot be negative.',
        ];
    }
}