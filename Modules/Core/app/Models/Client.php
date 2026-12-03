<?php

namespace Modules\Core\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Core\Enums\ClientStatus;
use Modules\Core\Enums\ServiceType;
use Modules\Core\Traits\LogsActivity;

class Client extends Model
{
    use LogsActivity, SoftDeletes;

    protected $fillable = [
        'company', 'contact_name', 'email', 'phone', 'website', 'address', 'service_type',
        'status', 'contract_reference', 'contract_signed_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'service_type' => ServiceType::class,
            'status' => ClientStatus::class,
            'contract_signed_at' => 'date',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments()
    {
        return $this->hasManyThrough(Payment::class, Invoice::class);
    }

    public function getInitialsAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->company, 0, 2));
    }

    public function outstandingBalance(): float
    {
        return (float) $this->invoices()
            ->whereIn('status', ['sent', 'partial', 'overdue'])
            ->selectRaw('COALESCE(SUM(total - amount_paid), 0) as due')->value('due');
    }
}
