<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class PageController extends Controller
{
    public function dashboard()
    {
        return view('pages.dashboard');
    }

    public function studentIndex()
    {
        return view('pages.students.index');
    }

    public function studentShow($slug)
    {
        $student = Student::where('textbook_slug', $slug)->firstOrFail();
        return view('pages.students.show', compact('student'));
    }

    public function studyVision()
    {
        return view('pages.study-vision');
    }
}
