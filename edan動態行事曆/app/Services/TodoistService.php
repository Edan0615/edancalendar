<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class TodoistService
{
    protected $baseUrl = 'https://api.todoist.com/rest/v2/';
    protected $token;
    protected $client;

    public function __construct()
    {
        $this->token = config('services.todoist.key');
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->token,
                'Content-Type' => 'application/json',
            ]
        ]);
    }

    /**
     * Get tasks from Todoist
     */
    public function getTasks()
    {
        if (empty($this->token)) {
            return [];
        }

        try {
            $response = $this->client->get('tasks');
            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            Log::error('Todoist API Error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Create a new task in Todoist
     */
    public function createTask(array $data)
    {
        if (empty($this->token)) {
            Log::warning('Todoist API Key is missing. Task creation skipped.');
            return null;
        }

        try {
            $response = $this->client->post('tasks', [
                'json' => [
                    'content' => $data['title'],
                    'description' => $data['description'] ?? '',
                    'due_string' => $data['due'] ?? 'today',
                    'priority' => $data['priority'] ?? 1,
                ]
            ]);
            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            Log::error('Todoist Create Task Error: ' . $e->getMessage());
            return null;
        }
    }
}
