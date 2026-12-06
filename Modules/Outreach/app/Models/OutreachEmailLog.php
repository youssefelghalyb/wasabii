<?php

namespace Modules\Outreach\Models;

use Illuminate\Database\Eloquent\Model;

class OutreachEmailLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['email_id', 'event', 'message', 'meta'];

    protected function casts(): array
    {
        return ['meta' => 'array', 'created_at' => 'datetime'];
    }
}
