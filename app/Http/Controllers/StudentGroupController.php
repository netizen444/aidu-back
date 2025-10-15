<?php

namespace App\Http\Controllers;

use App\Models\StudentGroup;
use App\Services\StudentGroupService;
use App\Http\Requests\StoreStudentGroupRequest;
use App\Http\Requests\UpdateStudentGroupRequest;
use Illuminate\Http\Request;

class StudentGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    protected StudentGroupService $studentGroupService;

    public function __construct(StudentGroupService $studentGroupService)
    {
        $this->studentGroupService = $studentGroupService;
    }

    public function indexByGroup($group_id)
    {
        $students = $this->studentGroupService->getByGroup($group_id);
        return response()->json($students);
    }

    public function indexByStudent($student_id)
    {
        $groups = $this->studentGroupService->getByStudent($student_id);
        return response()->json($groups);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'group_id' => 'required|exists:groups,id',
        ]);

        try {
            $studentGroup = $this->studentGroupService->store($request->all());
            return response()->json([
                'message' => 'Estudiante asignado correctamente al grupo.',
                'data' => $studentGroup,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 409);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(StudentGroup $studentGroup)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StudentGroup $studentGroup)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,inactive',
        ]);

        $studentGroup = StudentGroup::findOrFail($id);
        $updated = $this->studentGroupService->updateStatus($studentGroup, $request->status);

        return response()->json([
            'message' => 'Estado actualizado correctamente.',
            'data' => $updated,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $studentGroup = StudentGroup::findOrFail($id);
        $this->studentGroupService->delete($studentGroup);

        return response()->json(['message' => 'Estudiante removido del grupo.']);
    }
}
