<?php

namespace Modules\Outreach\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'preview_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'auto_send' => ['nullable', 'boolean'],
        ];
    }
}
