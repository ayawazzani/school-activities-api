<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Student;
use App\Models\Coach;

class DashboardController extends Controller
{
    public function stats()
    {
        return response()->json([
            'total_activities' => Activity::count(),
            'total_students' => Student::count(),
            'total_coaches' => Coach::count(),
            'upcoming_events' => Activity::count(),
        ]);
    }
}