<?php

namespace App\Services;

class TodoistService
{
    protected $baseUrl = 'https://api.todoist.com/rest/v2/';
    protected $token;

    public function __construct()
    {
        $this->token = config('services.todoist.token');
    }

    /**
     * Get tasks for a specific category
     */
    public function getTasks(string $category = 'all')
    {
        // Logic to fetch from Todoist REST API
    }
}
