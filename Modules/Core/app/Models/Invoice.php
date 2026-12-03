<?php

namespace Modules\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Core\Enums\InvoiceStatus;
use Modules\Core\Traits\BelongsToClient;
use Modules\Core\Traits\LogsActivity;

class Invoice extends Model
{
    use BelongsToClient, LogsActivity;

    protected $fillable = [
        'client_id', 'project_id', 'number', 'status', 'issue_date', 'due_date', 'subtotal', 'tax_rate',
        'tax_amount', 'total', 'amount_paid', 'notes', 'sent_at', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => InvoiceStatus::class,
            'issue_date' => 'date',
            'due_date' => 'date',
            'subtotal' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'sent_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('position');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest('paid_at');
    }

    public function getBalanceAttribute(): float
    {
        return max(0, round((float) $this->total - (float) $this->amount_paid, 2));
    }

    public function scopeVisibleToClient($query)
    {
        return $query->where('status', '!=', InvoiceStatus::Draft->value);
    }

    public function isPastDue(): bool
    {
        return $this->status->isPayable() && $this->due_date->isPast();
    }
}
