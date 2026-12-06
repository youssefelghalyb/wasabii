<?php

namespace Modules\Outreach\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Outreach\Enums\CampaignStatus;

class OutreachCampaign extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'name', 'description', 'status', 'previous_status', 'auto_send', 'preview_days', 'status_message'];

    protected function casts(): array
    {
        return ['status' => CampaignStatus::class, 'auto_send' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function companies(): HasMany
    {
        return $this->hasMany(OutreachCompany::class, 'campaign_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(OutreachLog::class, 'campaign_id')->latest('id');
    }

    /** @return array{total:int, researched:int, pages:int, emails:int, sent:int, failed:int} */
    public function progress(): array
    {
        $c = $this->companies();

        return [
            'total' => (clone $c)->count(),
            'researched' => (clone $c)->where('research_status', 'completed')->count(),
            'pages' => (clone $c)->where('landing_status', 'completed')->count(),
            'emails' => (clone $c)->whereIn('email_status', ['draft', 'approved', 'sending', 'sent', 'rejected'])->count(),
            'sent' => (clone $c)->where('email_status', 'sent')->count(),
            'failed' => (clone $c)->where(fn ($q) => $q->where('research_status', 'failed')->orWhere('landing_status', 'failed')->orWhere('email_status', 'failed'))->count(),
        ];
    }
}
