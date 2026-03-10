<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Task;
use App\Models\LifeGoal;
use Illuminate\Support\Facades\Log;
use App\Models\StudyLog;

class PageController extends Controller
{
    protected $todoist;

    public function __construct(\App\Services\TodoistService $todoist)
    {
        $this->todoist = $todoist;
    }

    /**
     * The Command Center (Dashboard)
     */
    public function dashboard()
    {
        $tasks = Task::all(); // Local tasks backup
        $goals = LifeGoal::all();
        $logs = StudyLog::latest()->take(5)->get();

        return view('pages.dashboard', compact('tasks', 'goals', 'logs'));
    }

    /**
     * Fetch Todoist data for Vue integration
     */
    public function getTodoistTasks()
    {
        $tasksData = $this->todoist->getTasks();
        if (count($tasksData) > 0) {
            Log::info('Todoist Task Fetch Count: ' . count($tasksData) . ' at ' . now()->toDateTimeString());
            Log::info('Todoist Task Sample Keys: ' . implode(', ', array_keys($tasksData[0])));
        } else {
            Log::info('Todoist Task Fetch Count: 0 at ' . now()->toDateTimeString());
        }
        $projectsData = $this->todoist->getProjects();
        $sectionsData = $this->todoist->getSections();

        $projectMap = collect($projectsData)->pluck('name', 'id')->toArray();
        $sectionMap = collect($sectionsData)->pluck('name', 'id')->toArray();

        // Map data to the format expected by the frontend
        $todoistTasks = collect($tasksData)->map(function ($task) use ($projectMap, $sectionMap) {
            return [
                'id' => $task['id'],
                'content' => $task['content'],
                'description' => $task['description'] ?? '',
                'priority' => $task['priority'] ?? 1,
                'project_id' => $task['project_id'],
                'section_id' => $task['section_id'] ?? null,
                'project_name' => $projectMap[$task['project_id']] ?? 'Inbox',
                'section_name' => $sectionMap[$task['section_id'] ?? ''] ?? 'General',
                'due' => isset($task['due']) ? [
                    'date' => $task['due']['date'],
                    'string' => $task['due']['string'] ?? $task['due']['date']
                ] : null
            ];
        })->filter(function ($task) {
            // Only show non-completed tasks
            return !($task['checked'] ?? false);
        });

        // Group by project name, then by section name
        $tasksByProject = $todoistTasks->groupBy('project_name')->map(function ($projectTasks) {
            return $projectTasks->groupBy('section_name');
        });

        return response()->json([
            'tasks' => $todoistTasks->values(),
            'projects' => $tasksByProject,
            'projectMap' => $projectMap,
            'rawProjects' => $projectsData,
            'sections' => $sectionsData
        ]);
    }

    public function storeTodoistTask(Request $request)
    {
        $result = $this->todoist->createTask($request->all());
        return response()->json($result);
    }

    public function updateTodoistTask(Request $request, $id)
    {
        $success = $this->todoist->updateTask($id, $request->all());
        return response()->json(['success' => $success]);
    }

    public function deleteTodoistTask($id)
    {
        $success = $this->todoist->deleteTask($id);
        return response()->json(['success' => $success]);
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
