<?php

namespace App\Services;

use App\Models\StudentGroup;
use Illuminate\Database\Eloquent\Collection;

interface StudentGroupService
{
    public function getByGroup(int $groupId): Collection;
    public function getByStudent(int $studentId): Collection;
    public function store(array $data): StudentGroup;
    public function updateStatus(StudentGroup $studentGroup, string $status): StudentGroup;
    public function delete(StudentGroup $studentGroup): bool;
}
