<?php

namespace Modules\Outreach\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyResearch extends Model
{
    protected $table = 'outreach_company_research';

    protected $fillable = ['company_id', 'result', 'completeness', 'sources', 'incomplete_reason', 'ai_provider', 'ai_model'];

    protected function casts(): array
    {
        return ['result' => 'array', 'sources' => 'array'];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(OutreachCompany::class, 'company_id');
    }
}
