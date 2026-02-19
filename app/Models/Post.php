<?php

namespace App\Models;

use App\Traits\HasSlug;
use App\Traits\HasSeoMeta;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasSlug, HasSeoMeta, LogsActivity, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'body', 'excerpt', 'status', 'published_at',
        'author_id', 'category_id', 'featured_image_id',
        'is_featured', 'allow_comments', 'views',
    ];

    protected function casts(): array
    {
        return [
            'published_at'   => 'datetime',
            'is_featured'    => 'boolean',
            'allow_comments' => 'boolean',
        ];
    }

    // ── Relationships ─────────────────────────────────────────────

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function featuredImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'featured_image_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'post_tag');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->hasMany(Comment::class)->where('status', 'approved');
    }

    // ── Scopes ────────────────────────────────────────────────────

    /**
     * Show published posts.
     * A post is visible if status = published AND either:
     *   - published_at is null (published immediately without a date)
     *   - published_at is in the past (scheduled post whose time has come)
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->where(function ($q) {
                         $q->whereNull('published_at')
                           ->orWhere('published_at', '<=', now());
                     });
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // ── Methods ───────────────────────────────────────────────────

    public function incrementViews(): void
    {
        $this->increment('views');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published'
            && ($this->published_at === null || $this->published_at->isPast());
    }

    /**
     * SEO title — uses seoMeta if set, otherwise falls back to post title.
     */
    public function getSeoTitle(): string
    {
        return $this->seoMeta?->meta_title
            ?? $this->title . ' | AgriNova Enterprises';
    }

    /**
     * SEO description — uses seoMeta if set, otherwise falls back to excerpt.
     */
    public function getSeoDescription(): string
    {
        return $this->seoMeta?->meta_description
            ?? $this->excerpt
            ?? '';
    }
}