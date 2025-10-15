<?php

namespace App\Services\Impl;

use App\Models\StudentGroup;
use App\Models\Group;
use App\Models\User;
use App\Services\StudentGroupService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class StudentGroupServiceImpl implements StudentGroupService
{
    public function getByGroup(int $groupId): Collection
    {
        return StudentGroup::with('student:id,name,email')
            ->where('group_id', $groupId)
            ->get();
    }

    public function getByStudent(int $studentId): Collection
    {
        return StudentGroup::with('group:id,name,subject')
            ->where('student_id', $studentId)
            ->get();
    }

    public function store(array $data): StudentGroup
    {
        return DB::transaction(function () use ($data) {
            $exists = StudentGroup::where('student_id', $data['student_id'])
                ->where('group_id', $data['group_id'])
                ->exists();

            if ($exists) {
                throw new Exception('El estudiante ya pertenece a este grupo.');
            }

            return StudentGroup::create([
                'student_id' => $data['student_id'],
                'group_id' => $data['group_id'],
                'joined_at' => now(),
                'status' => 'active',
            ]);
        });
    }

    public function updateStatus(StudentGroup $studentGroup, string $status): StudentGroup
    {
        return DB::transaction(function () use ($studentGroup, $status) {
            $studentGroup->update(['status' => $status]);
            return $studentGroup;
        });
    }

    public function delete(StudentGroup $studentGroup): bool
    {
        return DB::transaction(function () use ($studentGroup) {
            return $studentGroup->delete();
        });
    }
}
