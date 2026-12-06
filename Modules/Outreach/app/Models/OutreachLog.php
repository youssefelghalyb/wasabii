<?php

namespace Modules\Outreach\Models;

use Illuminate\Database\Eloquent\Model;

class OutreachLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['campaign_id', 'company_id', 'stage', 'level', 'message'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }
}
