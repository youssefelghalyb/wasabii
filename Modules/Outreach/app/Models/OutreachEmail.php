<?php

namespace Modules\Outreach\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Outreach\Enums\EmailStatus;

class OutreachEmail extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'contact_id', 'landing_page_id', 'subject', 'body', 'status', 'intended_recipient', 'actual_recipient',
        'attempts', 'send_key', 'approved_at', 'sent_at', 'failure_message',
    ];

    protected function casts(): array
    {
        return ['status' => EmailStatus::class, 'approved_at' => 'datetime', 'sent_at' => 'datetime'];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(OutreachCompany::class, 'company_id');
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(OutreachContact::class, 'contact_id');
    }

    public function landingPage(): BelongsTo
    {
        return $this->belongsTo(GeneratedLandingPage::class, 'landing_page_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(OutreachEmailLog::class, 'email_id')->latest('id');
    }

    public function record(string $event, ?string $message = null, array $meta = []): void
    {
        OutreachEmailLog::create(['email_id' => $this->id, 'event' => $event, 'message' => $message ? mb_substr($message, 0, 1000) : null, 'meta' => $meta ?: null]);
    }
}
