<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasSlug
{
    /**
     * Boot the trait — auto-generate slug from title on create.
     */
    public static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            $slugColumn  = $model->slugColumn ?? 'slug';
            $sourceColumn = $model->slugSource ?? 'title';

            if (empty($model->{$slugColumn}) && !empty($model->{$sourceColumn})) {
                $model->{$slugColumn} = $model->generateUniqueSlug($model->{$sourceColumn});
            }
        });

        static::updating(function ($model) {
            $slugColumn  = $model->slugColumn ?? 'slug';
            $sourceColumn = $model->slugSource ?? 'title';

            // Regenerate slug if source changed and slug wasn't explicitly set
            if ($model->isDirty($sourceColumn) && !$model->isDirty($slugColumn)) {
                $model->{$slugColumn} = $model->generateUniqueSlug($model->{$sourceColumn});
            }
        });
    }

    /**
     * Generate a unique slug by appending a counter if needed.
     */
    public function generateUniqueSlug(string $value): string
    {
        $slugColumn = $this->slugColumn ?? 'slug';
        $base = Str::slug($value);
        $slug = $base;
        $counter = 1;

        while (static::where($slugColumn, $slug)
            ->when($this->exists, fn($q) => $q->where('id', '!=', $this->id))
            ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Get the route key for slug-based routing.
     */
    public function getRouteKeyName(): string
    {
        return $this->slugColumn ?? 'slug';
    }
}
