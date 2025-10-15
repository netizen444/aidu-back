<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    /** @use HasFactory<\Database\Factories\GroupFactory> */
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'name',
        'subject',
        'description',
        'code',
        'start_date',
        'end_date',
        'status'
    ];

    // Laravel actualizará automáticamente created_at y updated_at
    public $timestamps = true;

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function students()
    {
        return $this->hasMany(StudentGroup::class);
    }

    public function performances()
    {
        return $this->hasMany(Performance::class);
    }

    public function grade_records()
    {
        return $this->hasMany(GradeRecord::class);
    }
}
