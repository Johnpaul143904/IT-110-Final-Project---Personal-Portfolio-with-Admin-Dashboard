<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'category' => ['required', 'string', 'max:255'],
            'project_url' => ['nullable', 'url', 'max:2048'],
        ];
    }

     public function messages(): array
    {
        return [
            'title.required' => 'Please enter a project title.',
            'description.required' => 'Please enter a project description.',
            'category.required' => 'Please enter a project category.',
            'project_url.url' => 'Please enter a valid URL for the project.',
        ];
    }

}
