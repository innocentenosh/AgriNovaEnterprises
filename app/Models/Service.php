<?php
// ============================================================
// IMPORTANT: Split this file into individual model files.
// Each class below should be its own file as indicated.
// ============================================================

// ── FILE: app/Models/Service.php ─────────────────────────────
namespace App\Models;

use App\Traits\HasSlug;
use App\Traits\HasSeoMeta;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasSlug, HasSeoMeta, LogsActivity, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'short_description', 'description', 'icon',
        'featured_image_id', 'category_id', 'sort_order', 'is_active', 'is_featured',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'is_featured' => 'boolean'];
    }

    public function featuredImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'featured_image_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive($query) { return $query->where('is_active', true); }
    public function scopeFeatured($query) { return $query->where('is_featured', true); }
    public function scopeOrdered($query) { return $query->orderBy('sort_order'); }
}
