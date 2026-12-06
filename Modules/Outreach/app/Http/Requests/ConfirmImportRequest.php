<?php

namespace Modules\Outreach\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmImportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    public function rules(): array
    {
        return [
            'campaign_id' => ['nullable', 'integer', 'exists:outreach_campaigns,id'],
            'name' => ['required_without:campaign_id', 'nullable', 'string', 'max:120'],
            'rows' => ['required', 'array', 'min:1'],
            'rows.*' => ['integer'],
        ];
    }
}
