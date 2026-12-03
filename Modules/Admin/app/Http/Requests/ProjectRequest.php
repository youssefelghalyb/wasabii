<?php

namespace Modules\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Core\Enums\ProjectStatus;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => ['required', 'exists:clients,id'],
            'manager_id' => ['nullable', 'exists:users,id'],
            'title' => ['required', 'max:180'],
            'type' => ['required', Rule::in(['software', 'studio'])],
            'status' => ['required', Rule::enum(ProjectStatus::class)],
            'description' => ['nullable', 'max:8000'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'use_template' => ['nullable', 'boolean'],
            'notify_client' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['budget' => $this->budget ?: 0]);
    }
}
