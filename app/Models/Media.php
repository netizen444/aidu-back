<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    /** @use HasFactory<\Database\Factories\MediaFactory> */
    use HasFactory;

    protected $fillable = [
        'path',
        'filename',
        'mime_type',
        'type',
        'size',
        'alt_text',
        'uploaded_by_user_id',
        'attachable_id',
        'attachable_type'
    ];

    // Laravel actualizará automáticamente created_at y updated_at
    public $timestamps = true;

    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id');
    }

    public function attachable()
    {
        return $this->morphTo();
    }
}
