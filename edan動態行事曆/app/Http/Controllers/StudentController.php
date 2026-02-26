<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function ajaxIndex()
    {
        $students = Student::all();
        return response()->json($students);
    }
}
