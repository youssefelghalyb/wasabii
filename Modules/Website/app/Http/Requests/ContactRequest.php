<?php

namespace Modules\Website\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'need' => ['required', Rule::in(['Software', 'Studio', 'Software and Studio'])],
            'details' => ['required', 'string', 'min:10', 'max:5000'],
            'website' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return ['details.required' => 'Tell us a little about the project.', 'details.min' => 'Add a few more words so we can help.'];
    }
}
