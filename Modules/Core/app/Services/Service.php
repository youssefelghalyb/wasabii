<?php

namespace Modules\Core\Services;

use Closure;
use Illuminate\Support\Facades\DB;

/**
 * Base class for the application's service layer. Controllers stay thin and
 * delegate business rules (persistence, notifications, side effects) to services.
 */
abstract class Service
{
    protected function transaction(Closure $callback): mixed
    {
        return DB::transaction($callback);
    }
}
