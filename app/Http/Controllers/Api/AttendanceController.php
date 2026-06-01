<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'activity_id' => 'required|exists:activities,id',
            'date' => 'required|date',
            'present' => 'boolean',
        ]);

        $attendance = Attendance::updateOrCreate(
            [
                'student_id' => $data['student_id'],
                'activity_id' => $data['activity_id'],
                'attendance_date' => $data['date'],
            ],
            [
                'status' => ($data['present'] ?? true) ? 'present' : 'absent',
            ]
        );

        return response()->json($attendance, 201);
    }

    public function byActivity($activity_id)
    {
        return Attendance::with('student')
            ->where('activity_id', $activity_id)
            ->latest()
            ->get();
    }
}