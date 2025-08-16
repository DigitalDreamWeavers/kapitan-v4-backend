<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'path',
        'read_at',
        'sent_at',

        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public $types = [
        1 => 'info',
        2 => 'warning',
        3 => 'success',
        4 => 'error',
        5 => 'system',
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    public function scopeRead($query)
    {
        return $query->whereNotNull('read_at');
    }

    public function markAsRead()
    {
        $this->read_at = now();
        $this->save();
    }

    public function markAsUnread()
    {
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
