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
        // Logic to communicate with Groq
    }
}
