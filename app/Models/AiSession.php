<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiSession extends Model
{
    /** @use HasFactory<\Database\Factories\AiSessionFactory> */
    use HasFactory;

    protected $table = 'ai_session';

    protected $fillable = [
        'user_id', 
        'intent', 
        'prompt', 
        'response', 
        'context'
    ];

    // Actualizará automáticamente created_at y updated_at
    public $timestamps = true;

    protected $casts = [
        'context' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
