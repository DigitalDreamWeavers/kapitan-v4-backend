<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatAISession extends Model
{
    protected $fillable = ['session_id', 'state'];

    protected $table = 'chat_ai_sessions'; 
    protected $casts = [
        'state' => 'array', 
    ];
}
