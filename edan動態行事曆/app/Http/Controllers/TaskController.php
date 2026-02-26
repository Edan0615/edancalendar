<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TodoistService;
use App\Models\Task;

class TaskController extends Controller
{
    protected $todoist;

    public function __construct(TodoistService $todoist)
    {
        $this->todoist = $todoist;
    }

    public function index()
    {
        // Try to sync with Todoist or return cached tasks
        // For now, return JSON from local DB
        $tasks = Task::all();
        return response()->json($tasks);
    }
}
