<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;
use App\Http\Requests\StoreAchievementRequest;
use App\Http\Requests\UpdateAchievementRequest;
use App\Services\AchievementService;

class AchievementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected AchievementService $achievementService;

    public function __construct(AchievementService $achievementService)
    {
        $this->achievementService = $achievementService;
    }

    public function index()
    {
        $achievements = $this->achievementService->getAll();
        return response()->json($achievements);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAchievementRequest $request)
    {
        $achievement = $this->achievementService->store($request->validated());
        return response()->json([
            'message' => 'Logro creado correctamente',
            'data' => $achievement
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Achievement $achievement)
    {
        return response()->json(['data' => $achievement]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Achievement $achievement)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAchievementRequest $request, Achievement $achievement)
    {
        $achievement = $this->achievementService->update($achievement, $request->validated());
        return response()->json([
            'message' => 'Logro actualizado correctamente',
            'data' => $achievement
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Achievement $achievement)
    {
        $this->achievementService->delete($achievement);
        return response()->json(['message' => 'Logro eliminado correctamente']);
    }
}
