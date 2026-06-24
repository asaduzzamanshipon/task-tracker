<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo user
        $user = User::create([
            'name'     => 'Demo User',
            'email'    => 'demo@example.com',
            'password' => Hash::make('password'),
        ]);

        // Sample tasks
        $tasks = [
            ['title' => 'Complete CSE 471 Project',          'description' => 'Finish the full-stack Laravel Task Tracker.', 'priority' => 'high',   'status' => 'in_progress', 'due_date' => now()->addDays(7),  'category' => 'study'],
            ['title' => 'Review Lecture Notes',              'description' => 'Go through weeks 9–12 slides.',               'priority' => 'medium', 'status' => 'pending',     'due_date' => now()->addDays(3),  'category' => 'study'],
            ['title' => 'Buy Groceries',                     'description' => 'Rice, eggs, vegetables, yoghurt.',            'priority' => 'low',    'status' => 'pending',     'due_date' => now()->addDay(),    'category' => 'personal'],
            ['title' => 'Morning Run',                       'description' => '5 km around the campus track.',               'priority' => 'low',    'status' => 'completed',   'due_date' => now(),              'category' => 'health'],
            ['title' => 'Submit Assignment 2',               'description' => 'Upload PDF to LMS before midnight.',          'priority' => 'high',   'status' => 'pending',     'due_date' => now()->addDays(2),  'category' => 'study'],
            ['title' => 'Team Meeting – Sprint Planning',    'description' => 'Zoom call at 10 AM.',                         'priority' => 'medium', 'status' => 'completed',   'due_date' => now()->subDay(),    'category' => 'work'],
            ['title' => 'Update LinkedIn Profile',           'description' => 'Add new projects and skills.',                'priority' => 'low',    'status' => 'pending',     'due_date' => null,               'category' => 'personal'],
            ['title' => 'Fix Login Bug',                     'description' => 'Session not persisting on mobile browser.',  'priority' => 'high',   'status' => 'in_progress', 'due_date' => now()->addDays(1),  'category' => 'work'],
        ];

        foreach ($tasks as $task) {
            Task::create(array_merge($task, ['user_id' => $user->id]));
        }
    }
}
