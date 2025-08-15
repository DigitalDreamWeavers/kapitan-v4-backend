<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'data',
        'is_read',
        'sent_at',

        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'data' => 'json'
    ];

    public $types = [
        1 => 'info',
        2 => 'warning',
        3 => 'success',
        4 => 'error',
        5 => 'system',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function markAsRead()
    {
        $this->is_read = true;
        $this->read_at = now();
        $this->save();
    }

    public function markAsUnread()
    {
        $this->is_read = false;
        $this->read_at = null;
        $this->save();
    }

    public function scopeSent($query)
    {
        return $query->whereNotNull('sent_at');
    }
    
    public function scopeNotSent($query)
    {
        return $query->whereNull('sent_at');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }
}
