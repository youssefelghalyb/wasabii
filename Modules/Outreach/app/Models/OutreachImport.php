<?php

namespace Modules\Outreach\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OutreachImport extends Model
{
    protected $fillable = ['user_id', 'campaign_id', 'original_filename', 'status', 'total_rows', 'valid_rows', 'invalid_rows', 'duplicate_rows'];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(OutreachCampaign::class, 'campaign_id');
    }

    public function rows(): HasMany
    {
        return $this->hasMany(OutreachImportRow::class, 'import_id')->orderBy('row_number');
    }
}
