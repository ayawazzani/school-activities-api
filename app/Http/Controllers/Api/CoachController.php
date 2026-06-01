<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use Illuminate\Http\Request;

class CoachController extends Controller
{
    /**
     * GET /api/coaches
     */
    public function index()
    {
        return Coach::latest()->get();
    }
    public function show(Coach $coach)
    {
        return response()->json($coach);
    }

    /**
     * POST /api/coaches
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'nullable|email|unique:coaches,email',
            'phone'      => 'nullable|string|max:30',
            'speciality' => 'nullable|string|max:255',
        ]);

        $coach = Coach::create($validated);

        return response()->json($coach, 201);
    }

    /**
     * PUT /api/coaches/{coach}
     */
    public function update(Request $request, Coach $coach)
    {
        $validated = $request->validate([
            'first_name' => 'sometimes|required|string|max:255',
            'last_name'  => 'sometimes|required|string|max:255',
            'email'      => 'nullable|email|unique:coaches,email,' . $coach->id,
            'phone'      => 'nullable|string|max:30',
            'speciality' => 'nullable|string|max:255',
        ]);

        $coach->update($validated);

        return response()->json($coach);
    }

    /**
     * DELETE /api/coaches/{coach}
     */
    public function destroy(Coach $coach)
    {
        $coach->delete();

        return response()->json([
            'message' => 'Coach deleted successfully'
        ]);
    }
}