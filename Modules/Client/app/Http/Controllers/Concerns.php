<?php

namespace Modules\Client\Http\Controllers;

use Modules\Core\Models\ChangeRequest;
use Modules\Core\Models\Invoice;
use Modules\Core\Models\Project;

/** Every portal query is scoped to the signed-in user's client. */
trait Concerns
{
    protected function clientId(): int
    {
        return (int) auth()->user()->client_id;
    }

    protected function projectBySlug(string $slug): Project
    {
        return Project::forClient($this->clientId())->where('slug', $slug)->firstOrFail();
    }

    protected function invoiceById(int|string $id): Invoice
    {
        return Invoice::forClient($this->clientId())->visibleToClient()->findOrFail($id);
    }

    protected function requestById(int|string $id): ChangeRequest
    {
        return ChangeRequest::whereIn('project_id', Project::forClient($this->clientId())->select('id'))->findOrFail($id);
    }
}
