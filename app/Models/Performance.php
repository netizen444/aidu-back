<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Performance extends Model
{
    /** @use HasFactory<\Database\Factories\PerformanceFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'group_id',
        'average_score',
        'participation',
        'motivation_index',
        'ai_feedback_summary',
        'update_by_ai',
    ];

    // Laravel actualizará automáticamente created_at y updated_at
    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
