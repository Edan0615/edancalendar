<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Task;
use App\Models\LifeGoal;
use App\Models\StudyLog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EdanEliteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create a Primary Elite User
        $user = User::updateOrCreate(
            ['email' => 'edan@example.com'],
            [
                'name' => 'Master Edan',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Sample Students (Mastery Program)
        Student::create([
            'name' => 'Demo Student Alpha',
            'classroom_id' => 'ELITE-2024-001',
            'textbook_slug' => 'neuroscience-101',
            'notes' => 'High focus on cognitive mapping and synaptic plasticity studies.'
        ]);

        Student::create([
            'name' => 'Project Gamma Lead',
            'classroom_id' => 'ARCH-2024-042',
            'textbook_slug' => 'advanced-laravel',
            'notes' => 'Currently mastering the Service Layer pattern and Event-driven architecture.'
        ]);

        // 3. Todoist Tasks (Queued for Greatness)
        Task::create([
            'title' => 'Refine EDC Core Engine',
            'todoist_id' => 'task_1',
            'category' => 'Development',
            'weight' => 10,
            'completed' => false
        ]);

        Task::create([
            'title' => 'Neuro-cognitive Research Session',
            'todoist_id' => 'task_2',
            'category' => 'Academic',
            'weight' => 8,
            'completed' => false
        ]);

        Task::create([
            'title' => 'Review Vision Matrix 2026',
            'todoist_id' => 'task_3',
            'category' => 'Strategy',
            'weight' => 5,
            'completed' => false
        ]);

        // 4. Life Goals (Vision Board)
        LifeGoal::create([
            'title' => 'Master Computational Neuroscience',
            'type' => 'medium',
            'progress' => 45,
            'description' => 'Bridge the gap between biological intelligence and synthetic architecture.'
        ]);

        LifeGoal::create([
            'title' => 'Launch EDC Ecosystem',
            'type' => 'short',
            'progress' => 15,
            'description' => 'The ultimate tool for elite personal management and cognitive scaling.'
        ]);

        // 5. Recent Study Logs (The Ledger)
        StudyLog::create([
            'date' => now(),
            'subject' => 'Synaptic Plasticity',
            'location' => 'Digital Library Room A',
            'content' => 'Deep dive into LTP/LTD mechanisms and their impact on long-term memory formation.',
            'hours' => 3.5
        ]);

        StudyLog::create([
            'date' => now()->subDay(),
            'subject' => 'Laravel Service Layers',
            'location' => 'Terminal 01',
            'content' => 'Decoupling business logic from controllers for true elite-level maintenance.',
            'hours' => 2.0
        ]);
    }
}
