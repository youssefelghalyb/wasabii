<?php

namespace Modules\Outreach\Models;

use Illuminate\Database\Eloquent\Model;

class AiRequest extends Model
{
    protected $table = 'outreach_ai_requests';

    public $timestamps = false;

    protected $fillable = ['provider', 'model', 'purpose', 'status', 'http_status', 'error'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }
}
