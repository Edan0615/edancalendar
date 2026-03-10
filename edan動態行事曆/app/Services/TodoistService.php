<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class TodoistService
{
    protected $token;
    protected $client;

    public function __construct()
    {
        $this->token = config('services.todoist.key');
        $this->client = new \GuzzleHttp\Client([
            'headers' => [
                'Authorization' => 'Bearer ' . $this->token,
            ],
            'http_errors' => false,
        ]);
    }

    private function logInfo($msg)
    {
        Log::info("[TodoistService] " . $msg);
    }
    private function logError($msg)
    {
        Log::error("[TodoistService] " . $msg);
    }

    public function getSyncData()
    {
        if (empty($this->token))
            return [];

        // Try Sync v1 as suggested by the weird 410 error message
        $url = 'https://api.todoist.com/api/v1/sync';
        $this->logInfo("Attempting Sync v1: $url");

        try {
            $response = $this->client->post($url, [
                'form_params' => [
                    'sync_token' => '*',
                    'resource_types' => '["items", "projects", "sections"]'
                ]
            ]);

            $status = $response->getStatusCode();
            $body = $response->getBody()->getContents();

            if ($status === 200) {
                $this->logInfo("Sync v1 successful.");
                return json_decode($body, true);
            }

            $this->logError("Sync v1 failed with status $status. Body: " . substr($body, 0, 100));
        } catch (\Exception $e) {
            $this->logError("Sync v1 Exception: " . $e->getMessage());
        }
        return [];
    }

    public function getTasks()
    {
        if (empty($this->token))
            return [];

        // Try sync first for 'as many as possible'
        $sync = $this->getSyncData();
        if (!empty($sync['items'])) {
            $this->logInfo("Tasks fetched from Sync v1.");
            return $sync['items'];
        }

        // Fallback to individual v1 fetch
        $url = 'https://api.todoist.com/api/v1/tasks';
        $this->logInfo("Falling back to v1 tasks: $url");
        try {
            $response = $this->client->get($url);
            $status = $response->getStatusCode();
            $body = $response->getBody()->getContents();
            if ($status === 200) {
                $this->logInfo("Fallback v1 tasks successful.");
                $data = json_decode($body, true);
                return $data['results'] ?? $data;
            }
            $this->logError("Fallback v1 tasks failed with status $status. Body: " . substr($body, 0, 100));
        } catch (\Exception $e) {
            $this->logError("Fallback v1 tasks Exception: " . $e->getMessage());
        }
        return [];
    }

    public function getProjects()
    {
        if (empty($this->token))
            return [];

        $sync = $this->getSyncData();
        if (!empty($sync['projects'])) {
            $this->logInfo("Projects fetched from Sync v1.");
            return $sync['projects'];
        }

        $url = 'https://api.todoist.com/api/v1/projects';
        $this->logInfo("Falling back to v1 projects: $url");
        try {
            $response = $this->client->get($url);
            $status = $response->getStatusCode();
            $body = $response->getBody()->getContents();
            if ($status === 200) {
                $this->logInfo("Fallback v1 projects successful.");
                $data = json_decode($body, true);
                return $data['results'] ?? $data;
            }
            $this->logError("Fallback v1 projects failed with status $status. Body: " . substr($body, 0, 100));
        } catch (\Exception $e) {
            $this->logError("Fallback v1 projects Exception: " . $e->getMessage());
        }
        return [];
    }

    public function getSections()
    {
        if (empty($this->token))
            return [];

        $sync = $this->getSyncData();
        if (!empty($sync['sections'])) {
            $this->logInfo("Sections fetched from Sync v1.");
            return $sync['sections'];
        }

        $url = 'https://api.todoist.com/api/v1/sections';
        $this->logInfo("Falling back to v1 sections: $url");
        try {
            $response = $this->client->get($url);
            $status = $response->getStatusCode();
            $body = $response->getBody()->getContents();
            if ($status === 200) {
                $this->logInfo("Fallback v1 sections successful.");
                $data = json_decode($body, true);
                return $data['results'] ?? $data;
            }
            $this->logError("Fallback v1 sections failed with status $status. Body: " . substr($body, 0, 100));
        } catch (\Exception $e) {
            $this->logError("Fallback v1 sections Exception: " . $e->getMessage());
        }
        return [];
    }

    public function createTask(array $data)
    {
        if (empty($this->token))
            return null;
        try {
            $this->logInfo("Creating task via api/v1/tasks");
            $response = $this->client->post('https://api.todoist.com/api/v1/tasks', [
                'json' => array_filter([
                    'content' => $data['content'],
                    'description' => $data['description'] ?? '',
                    'priority' => (int) ($data['priority'] ?? 1),
                    'project_id' => $data['project_id'] ?? null,
                    'section_id' => $data['section_id'] ?? null,
                ])
            ]);
            $status = $response->getStatusCode();
            $body = $response->getBody()->getContents();
            if ($status === 200) {
                $this->logInfo("Task created successfully.");
                return json_decode($body, true);
            }
            $this->logError("Create task failed with status $status. Body: " . substr($body, 0, 100));
            return null;
        } catch (\Exception $e) {
            $this->logError("Create task Exception: " . $e->getMessage());
            return null;
        }
    }

    public function updateTask($id, array $data)
    {
        if (empty($this->token))
            return false;
        try {
            $this->logInfo("Updating task $id via api/v1/tasks");
            $response = $this->client->post('https://api.todoist.com/api/v1/tasks/' . $id, [
                'json' => array_intersect_key($data, array_flip(['content', 'description', 'priority']))
            ]);
            $status = $response->getStatusCode();
            if ($status === 200 || $status === 204) {
                $this->logInfo("Task $id updated successfully.");
                return true;
            }
            $body = $response->getBody()->getContents();
            $this->logError("Update task $id failed with status $status. Body: " . substr($body, 0, 100));
            return false;
        } catch (\Exception $e) {
            $this->logError("Update task $id Exception: " . $e->getMessage());
            return false;
        }
    }

    public function deleteTask($id)
    {
        if (empty($this->token))
            return false;
        try {
            $this->logInfo("Deleting task $id via api/v1/tasks");
            $response = $this->client->delete('https://api.todoist.com/api/v1/tasks/' . $id);
            $status = $response->getStatusCode();
            if ($status === 200 || $status === 204) {
                $this->logInfo("Task $id deleted successfully.");
                return true;
            }
            $body = $response->getBody()->getContents();
            $this->logError("Delete task $id failed with status $status. Body: " . substr($body, 0, 100));
            return false;
        } catch (\Exception $e) {
            $this->logError("Delete task $id Exception: " . $e->getMessage());
            return false;
        }
    }
}
