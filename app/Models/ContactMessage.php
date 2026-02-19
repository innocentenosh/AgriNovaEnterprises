<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'subject', 'message',
        'ip_address', 'user_agent', 'status',
        'read_at', 'replied_at', 'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'read_at'    => 'datetime',
            'replied_at' => 'datetime',
        ];
    }

    public function scopeUnread($query) { return $query->where('status', 'unread'); }
    public function scopeSpam($query)   { return $query->where('status', 'spam'); }

    public function markAsRead(): void
    {
        $this->update(['status' => 'read', 'read_at' => now()]);
    }

    public function markAsReplied(): void
    {
        $this->update(['status' => 'replied', 'replied_at' => now()]);
    }
}
