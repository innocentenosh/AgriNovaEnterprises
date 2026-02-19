<?php

namespace App\Models;

use App\Traits\HasSlug;
use App\Traits\HasSeoMeta;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasSlug, HasSeoMeta, LogsActivity, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'short_description', 'description', 'client',
        'location', 'funder', 'start_date', 'end_date', 'status',
        'featured_image_id', 'category_id', 'impact_metrics',
        'is_featured', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'start_date'     => 'date',
            'end_date'       => 'date',
            'impact_metrics' => 'array',
            'is_featured'    => 'boolean',
        ];
    }

    public function featuredImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'featured_image_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'project_tag');
    }

    public function scopeFeatured($query) { return $query->where('is_featured', true); }
    public function scopeOngoing($query) { return $query->where('status', 'ongoing'); }
    public function scopeCompleted($query) { return $query->where('status', 'completed'); }

    public function isOngoing(): bool { return $this->status === 'ongoing'; }
    public function isCompleted(): bool { return $this->status === 'completed'; }
}
