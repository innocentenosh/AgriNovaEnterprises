<?php

namespace App\Traits;

use App\Models\SeoMeta;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HasSeoMeta
{
    public function seoMeta(): MorphOne
    {
        return $this->morphOne(SeoMeta::class, 'seoable');
    }

    /**
     * Get the resolved SEO title — model meta > site default.
     */
    public function getSeoTitle(): string
    {
        $meta = $this->seoMeta;

        if ($meta?->meta_title) {
            return $meta->meta_title;
        }

        $siteName = \App\Models\Setting::get('site.name', 'AgriNova Enterprises');

        // Attempt to get a 'title' or 'name' property from the model
        $modelTitle = $this->title ?? $this->name ?? '';

        return $modelTitle ? "{$modelTitle} | {$siteName}" : $siteName;
    }

    public function getSeoDescription(): string
    {
        $meta = $this->seoMeta;

        if ($meta?->meta_description) {
            return $meta->meta_description;
        }

        // Fallback to excerpt or short_description
        return $this->excerpt ?? $this->short_description ?? '';
    }

    public function getSeoImage(): ?string
    {
        $meta = $this->seoMeta;

        if ($meta?->ogImage) {
            return $meta->ogImage->url;
        }

        // Fallback to model's own featured image
        return $this->featuredImage?->url ?? null;
    }
}
