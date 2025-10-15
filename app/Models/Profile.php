<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    /** @use HasFactory<\Database\Factories\ProfileFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'bio', 
        'birth_date', 
        'gender'
    ];

    // Laravel actualizará automáticamente created_at y updated_at
    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
