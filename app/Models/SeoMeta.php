<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SeoMeta extends Model
{
    protected $table = 'seo_meta';

    protected $fillable = [
        'seoable_type', 'seoable_id', 'page_key',
        'meta_title', 'meta_description', 'meta_keywords',
        'og_title', 'og_description', 'og_image_id',
        'twitter_card', 'canonical_url', 'robots', 'structured_data',
    ];

    protected function casts(): array
    {
        return ['structured_data' => 'array'];
    }

    public function seoable(): MorphTo
    {
        return $this->morphTo();
    }

    public function ogImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'og_image_id');
    }

    /**
     * Find SEO meta for a static page by key.
     */
    public static function forPage(string $key): ?self
    {
        return static::where('page_key', $key)->first();
    }
}
