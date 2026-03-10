<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GroqAiService;
use App\Services\TodoistService;

class AIController extends Controller
{
    protected $ai;
    protected $todoist;

    public function __construct(GroqAiService $ai, TodoistService $todoist)
    {
        $this->ai = $ai;
        $this->todoist = $todoist;
    }

    public function chat(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string',
            'mode' => 'nullable|string'
        ]);

        $mode = $request->input('mode', 'tactical');

        // --- 注入系統數據作為背景 (Context Injection) ---
        $context = "";
        if ($mode !== 'casual') {
            $recentTasks = \App\Models\Task::latest()->take(5)->pluck('title')->implode(', ');
            $recentLogs = \App\Models\StudyLog::latest()->take(3)->get()->map(function ($log) {
                return "[{$log->subject}: {$log->content}]";
            })->implode(' ');

            $context = "EDAN'S CURRENT STATUS:
            - Recent Tasks in Queue: {$recentTasks}
            - Latest Study Activity: {$recentLogs}
            - Current Date: " . now()->toFormattedDateString() . "
            Use this data ONLY if relevant to the user's request.";
        }

        $rawResponse = $this->ai->chat($request->prompt, $mode, $context);
        $cleanResponse = $rawResponse;
        $actionTaken = null;

        // Pattern matching for [ACTION:CREATE_TASK{...}]
        // 只有在非 Casual 模式下才處理 Action
        if ($mode !== 'casual' && preg_match('/\[ACTION:CREATE_TASK(.*?)\]/s', $rawResponse, $matches)) {
            $jsonParams = $matches[1];
            $params = json_decode($jsonParams, true);

            if ($params) {
                $task = $this->todoist->createTask([
                    'title' => $params['title'] ?? 'New Mission',
                    'due' => $params['due'] ?? 'today',
                    'priority' => $params['priority'] ?? 1,
                    'description' => 'Deployed via AI Strategic Advisory'
                ]);

                if ($task) {
                    $actionTaken = "Mission Synchronized: " . ($params['title'] ?? 'New Task');
                    $cleanResponse = trim(str_replace($matches[0], '', $rawResponse));
                }
            }
        }

        return response()->json([
            'answer' => $cleanResponse,
            'action' => $actionTaken
        ]);
    }
}
