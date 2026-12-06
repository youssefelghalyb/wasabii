<?php

namespace Modules\Outreach\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    public function rules(): array
    {
        return ['subject' => ['required', 'string', 'max:150'], 'body' => ['required', 'string', 'max:5000']];
    }
}
