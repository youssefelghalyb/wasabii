<?php

namespace Modules\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShowcaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'max:160'],
            'category' => ['required', Rule::in(['software', 'studio'])],
            'summary' => ['required', 'max:500'],
            'description' => ['nullable', 'max:5000'],
            'client_name' => ['nullable', 'max:160'],
            'scene' => ['nullable', Rule::in(['app', 'erp', 'web', 'studio'])],
            'url' => ['nullable', 'url', 'max:255'],
            'tags' => ['nullable', 'string', 'max:255'],
            'disclaimer' => ['nullable', 'max:300'],
            'position' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
        ];
    }

    public function payload(): array
    {
        return $this->safe()->except('image') + [
            'is_published' => $this->boolean('is_published'),
            'is_featured' => $this->boolean('is_featured'),
        ];
    }
}
