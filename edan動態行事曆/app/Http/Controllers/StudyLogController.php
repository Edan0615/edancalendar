<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudyLog;

class StudyLogController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'subject' => 'required|string',
            'location' => 'nullable|string',
            'content' => 'nullable|string',
            'hours' => 'required|numeric',
        ]);

        $log = StudyLog::create($validated);

        return response()->json([
            'message' => 'Study log saved successfully',
            'data' => $log
        ]);
    }
}
