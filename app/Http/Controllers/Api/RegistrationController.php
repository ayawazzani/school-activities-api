<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Activity;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    // POST /api/registrations
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'activity_id' => 'required|exists:activities,id',
        ]);

        $exists = Registration::where('student_id', $validated['student_id'])
            ->where('activity_id', $validated['activity_id'])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Student already registered in this activity'
            ], 409);
        }

        $registration = Registration::create($validated);

        return response()->json([
            'message' => 'Student registered successfully',
            'data' => $registration
        ], 201);
    }

    // GET /api/activities/{id}/students
    public function activityStudents($id)
    {
        $activity = Activity::with('students')->findOrFail($id);

        return response()->json($activity->students);
    }
}