<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradeRecord extends Model
{
    /** @use HasFactory<\Database\Factories\GradeRecordFactory> */
    use HasFactory;

    protected $fillable = [
        'student_id',
        'teacher_id',
        'group_id',
        'score',
        'category',
        'comment',
        'evaluated_at'
    ];

    // Laravel actualizará automáticamente created_at y updated_at
    public $timestamps = true;

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
