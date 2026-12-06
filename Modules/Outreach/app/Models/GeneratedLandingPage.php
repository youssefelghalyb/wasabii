<?php

namespace Modules\Outreach\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Modules\Outreach\Enums\PageStatus;

class GeneratedLandingPage extends Model
{
    use SoftDeletes;

    protected $table = 'outreach_landing_pages';

    protected $fillable = [
        'company_id', 'config', 'status', 'preview_token', 'preview_expires_at', 'preview_revoked_at', 'preview_views',
        'first_viewed_at', 'last_viewed_at', 'generated_at', 'approved_at', 'version', 'ai_model',
    ];

    protected $hidden = ['preview_token'];

    protected function casts(): array
    {
        return [
            'config' => 'array', 'status' => PageStatus::class,
            'preview_expires_at' => 'datetime', 'preview_revoked_at' => 'datetime',
            'first_viewed_at' => 'datetime', 'last_viewed_at' => 'datetime', 'generated_at' => 'datetime', 'approved_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(OutreachCompany::class, 'company_id');
    }

    /** 48 random characters; never derived from the database ID. */
    public static function newToken(): string
    {
        return Str::random(48);
    }

    public function isPreviewActive(): bool
    {
        return $this->preview_token !== null
            && $this->preview_revoked_at === null
            && ($this->preview_expires_at === null || $this->preview_expires_at->isFuture());
    }

    public function previewUrl(): ?string
    {
        return $this->preview_token ? route('outreach.preview', $this->preview_token) : null;
    }
}
