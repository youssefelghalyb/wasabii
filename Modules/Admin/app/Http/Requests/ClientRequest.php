<?php

namespace Modules\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Core\Enums\ClientStatus;
use Modules\Core\Enums\ServiceType;

class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company' => ['required', 'max:160'],
            'contact_name' => ['required', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'max:40'],
            'website' => ['nullable', 'url', 'max:190'],
            'address' => ['nullable', 'max:500'],
            'service_type' => ['required', Rule::enum(ServiceType::class)],
            'status' => ['required', Rule::enum(ClientStatus::class)],
            'contract_reference' => ['nullable', 'max:80'],
            'contract_signed_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'max:5000'],
            'open_portal' => ['nullable', 'boolean'],
        ];
    }
}
