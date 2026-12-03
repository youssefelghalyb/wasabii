<?php

namespace Modules\Core\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Core\Models\Client;

/**
 * For models owned by a client. Gives portal queries a single, safe scope.
 */
trait BelongsToClient
{
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function scopeForClient(Builder $query, Client|int|null $client): Builder
    {
        return $query->where($this->getTable().'.client_id', $client instanceof Client ? $client->id : $client);
    }
}
