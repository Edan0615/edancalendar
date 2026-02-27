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
     * Chat with Groq AI
     */
    public function chat(string $prompt)
    {
        try {
            $response = $this->client->post('chat/completions', [
                'json' => [
                    'model' => 'llama-3.3-70b-versatile',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are the Elite EDC Cognitive Advisor. You provide concise, strategic, and high-level advice to Edan, a master achiever. Use a sophisticated, slightly futuristic, and highly encouraging tone. Focus on productivity, neuroscience, and architecture.'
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
