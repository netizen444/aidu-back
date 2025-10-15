<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    /** @use HasFactory<\Database\Factories\AchievementFactory> */
    use HasFactory;

    protected $fillable = [
        'student_id', 
        'description', 
        'points', 
        'level', 
        'earned_at'
    ];

    // Laravel actualizará automáticamente created_at y updated_at
    public $timestamps = true;

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
