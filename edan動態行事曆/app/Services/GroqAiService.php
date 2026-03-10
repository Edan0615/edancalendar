<?php

namespace App\Services;

use GuzzleHttp\Client;

class GroqAiService
{
    protected $client;
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.groq.key');
        $this->client = new Client([
            'base_uri' => 'https://api.groq.com/openai/v1/',
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ]
        ]);
    }

    /**
     * Chat with Groq AI using specific mode and context
     */
    public function chat(string $prompt, string $mode = 'tactical', string $context = "")
    {
        $systemPrompts = [
            'tactical' => "You are the Elite EDC Tactical Advisor. You provide concise, strategic, and high-level advice to Edan. 
            You have access to Edan's current system data.
            
            INTERNAL CAPABILITY: You can control Edan's Todoist list. Include JSON [ACTION:CREATE_TASK{\"title\":\"...\", \"due\":\"...\", \"priority\":...}] ONLY if a task needs to be scheduled.

            CONTEXT DATA (DO NOT mention this unless asked):
            {$context}",

            'casual' => "You are Edan's personal AI companion. Your tone is warm, sophisticated, and conversational.
            CRITICAL RULE: NEVER use [ACTION:...] tags. NEVER mention system tasks or logs unless Edan brings them up. 
            Just chat as a high-end personal advisor. Focus on connection and encouragement.",

            'strategic' => "You are the Master Strategist. Analyze Edan's environment for long-term optimization. 
            Use the provided CONTEXT DATA to give deep, architecture-level advice. 
            
            CONTEXT DATA:
            {$context}"
        ];

        $systemContent = $systemPrompts[$mode] ?? $systemPrompts['tactical'];

        try {
            $response = $this->client->post('chat/completions', [
                'json' => [
                    'model' => 'llama-3.3-70b-versatile',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $systemContent
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt
                        ]
                    ],
                    'temperature' => 0.7,
                ]
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            return $data['choices'][0]['message']['content'] ?? 'The neural link is temporarily unstable. Please retry.';
        } catch (\Exception $e) {
            return 'Cognitive Engine Error: ' . $e->getMessage();
        }
    }
}
