<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Task;
use App\Models\LifeGoal;
use App\Models\StudyLog;

class PageController extends Controller
{
    /**
     * The Command Center (Dashboard)
     */
    public function dashboard()
    {
        $tasks = Task::all();
        $goals = LifeGoal::all();
        $logs = StudyLog::latest()->take(5)->get();

        return view('pages.dashboard', compact('tasks', 'goals', 'logs'));
    }

    /**
     * The Student Hub
     */
    public function studentIndex()
    {
        $students = Student::all();
        return view('pages.students.index', compact('students'));
    }

    /**
     * Individual Student Workspace
     */
    public function studentShow($slug)
    {
        $student = Student::where('textbook_slug', $slug)->firstOrFail();
        return view('pages.students.show', compact('student'));
    }

    /**
     * Study & Vision Board
     */
    public function studyVision()
    {
        $logs = StudyLog::latest()->get();
        $goals = LifeGoal::all();
        return view('pages.study-vision', compact('logs', 'goals'));
    }
}
