<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiTip extends Model
{
    /** @use HasFactory<\Database\Factories\AiTipFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'type', 
        'content', 
        'confidence', 
        'read_at'
    ];

    // Laravel actualizará automáticamente created_at y updated_at
    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
