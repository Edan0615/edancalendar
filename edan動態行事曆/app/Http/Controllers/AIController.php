<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GroqAiService;

class AIController extends Controller
{
    protected $ai;

    public function __construct(GroqAiService $ai)
    {
        $this->ai = $ai;
    }

    public function chat(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string'
        ]);

        $response = $this->ai->chat($request->prompt);

        return response()->json([
            'answer' => $response
        ]);
    }
}
