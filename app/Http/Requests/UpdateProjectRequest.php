<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    /**
     * Only the portfolio owner can send this request.
     */
    public function authorize(): bool
    {
        return $this->user()->is_owner;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'category' => ['required', 'string', 'max:100'],
            'technologies' => ['nullable', 'string', 'max:255'],
            'project_url' => ['nullable', 'url:http,https', 'max:255'],
            'image' => ['nullable', 'string', 'max:255', 'regex:/^(\/images\/|https?:\/\/)/'],
        ];
    }

    /**
     * Get the custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a project title.',
            'project_url.url' => 'Enter a full link that starts with http:// or https://.',
            'image.regex' => 'Start the image with /images/ or a full https:// link.',
        ];
    }
}
