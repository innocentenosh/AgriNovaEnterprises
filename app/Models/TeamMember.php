<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeamMember extends Model
{
    use LogsActivity;

    protected $fillable = [
        'name', 'position', 'department', 'bio', 'photo_id',
        'email', 'phone', 'linkedin', 'twitter',
        'is_active', 'show_on_website', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'show_on_website' => 'boolean'];
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'photo_id');
    }

    public function scopeActive($query) { return $query->where('is_active', true); }
    public function scopeVisible($query) { return $query->where('show_on_website', true); }
    public function scopeOrdered($query) { return $query->orderBy('sort_order'); }
}
