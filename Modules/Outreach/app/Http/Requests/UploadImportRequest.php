<?php

namespace Modules\Outreach\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadImportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'max:'.config('outreach.import.max_kb'), 'extensions:xlsx,xls,csv', 'mimetypes:text/csv,text/plain,application/csv,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/octet-stream,application/zip'],
            'campaign_id' => ['nullable', 'integer', 'exists:outreach_campaigns,id'],
        ];
    }
}
