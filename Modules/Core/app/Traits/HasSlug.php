<?php

namespace Modules\Core\Traits;

use Illuminate\Support\Str;

/**
 * Generates a unique slug from a source attribute when a model is created.
 */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if (blank($model->slug)) {
                $model->slug = $model->makeUniqueSlug($model->{$model->slugSource()});
            }
        });
    }

    public function slugSource(): string
    {
        return 'title';
    }

    public function makeUniqueSlug(string $value): string
    {
        $base = Str::slug($value) ?: Str::random(8);
        $slug = $base;
        $i = 2;

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
