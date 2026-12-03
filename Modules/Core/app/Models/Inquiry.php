<?php

namespace Modules\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\Enums\InquiryStatus;

class Inquiry extends Model
{
    protected $fillable = ['name', 'email', 'need', 'details', 'status', 'ip_address'];

    protected function casts(): array
    {
        return ['status' => InquiryStatus::class];
    }
}
