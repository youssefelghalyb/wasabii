<?php

namespace Modules\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Modules\Core\Enums\ServiceType;
use Modules\Core\Traits\HasSlug;

class ShowcaseProject extends Model
{
    use HasSlug;

    protected $fillable = [
        'title', 'slug', 'category', 'summary', 'description', 'client_name', 'scene', 'image_path',
        'url', 'tags', 'disclaimer', 'is_published', 'is_featured', 'position',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('position')->orderByDesc('id');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? Storage::disk('public')->url($this->image_path) : null;
    }

    public function categoryEnum(): ServiceType
    {
        return ServiceType::from($this->category);
    }
}
