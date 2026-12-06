<?php

namespace Modules\Outreach\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class OutreachContact extends Model
{
    use SoftDeletes;

    protected $fillable = ['company_id', 'name', 'email', 'is_primary'];

    protected function casts(): array
    {
        return ['is_primary' => 'boolean'];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(OutreachCompany::class, 'company_id');
    }
}
