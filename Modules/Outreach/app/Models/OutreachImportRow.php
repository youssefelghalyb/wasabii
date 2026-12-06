<?php

namespace Modules\Outreach\Models;

use Illuminate\Database\Eloquent\Model;

class OutreachImportRow extends Model
{
    protected $fillable = ['import_id', 'row_number', 'data', 'errors', 'is_valid', 'is_duplicate', 'duplicate_reason', 'selected'];

    protected function casts(): array
    {
        return ['data' => 'array', 'errors' => 'array', 'is_valid' => 'boolean', 'is_duplicate' => 'boolean', 'selected' => 'boolean'];
    }
}
