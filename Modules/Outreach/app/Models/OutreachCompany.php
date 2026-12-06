<?php

namespace Modules\Outreach\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Outreach\Enums\EmailStatus;
use Modules\Outreach\Enums\StageStatus;

class OutreachCompany extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'campaign_id', 'name', 'website', 'domain', 'industry', 'country', 'notes',
        'import_status', 'research_status', 'landing_status', 'email_status', 'failure_message', 'failed_stage',
    ];

    protected function casts(): array
    {
        return [
            'import_status' => StageStatus::class,
            'research_status' => StageStatus::class,
            'landing_status' => StageStatus::class,
            'email_status' => EmailStatus::class,
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(OutreachCampaign::class, 'campaign_id');
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(OutreachContact::class, 'company_id');
    }

    public function primaryContact(): HasOne
    {
        return $this->hasOne(OutreachContact::class, 'company_id')->orderByDesc('is_primary')->orderBy('id');
    }

    public function research(): HasOne
    {
        return $this->hasOne(CompanyResearch::class, 'company_id');
    }

    public function landingPage(): HasOne
    {
        return $this->hasOne(GeneratedLandingPage::class, 'company_id');
    }

    public function email(): HasOne
    {
        return $this->hasOne(OutreachEmail::class, 'company_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(OutreachLog::class, 'company_id')->latest('id');
    }

    public function log(string $stage, string $message, string $level = 'info'): void
    {
        OutreachLog::create(['campaign_id' => $this->campaign_id, 'company_id' => $this->id, 'stage' => $stage, 'level' => $level, 'message' => mb_substr($message, 0, 1000)]);
    }

    public function markFailed(string $stage, string $message): void
    {
        $column = ['research' => 'research_status', 'landing' => 'landing_status', 'email' => 'email_status'][$stage] ?? null;
        $this->forceFill(array_filter([
            $column => $stage === 'email' ? EmailStatus::Failed : StageStatus::Failed,
            'failure_message' => mb_substr($message, 0, 1000),
            'failed_stage' => $stage,
        ]))->save();
        $this->log($stage, $message, 'error');
    }
}
