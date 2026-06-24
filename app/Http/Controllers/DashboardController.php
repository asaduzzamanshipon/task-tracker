<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total'       => $user->tasks()->count(),
            'pending'     => $user->tasks()->where('status', 'pending')->count(),
            'in_progress' => $user->tasks()->where('status', 'in_progress')->count(),
            'completed'   => $user->tasks()->where('status', 'completed')->count(),
            'overdue'     => $user->tasks()
                                  ->whereNotNull('due_date')
                                  ->where('due_date', '<', now())
                                  ->where('status', '!=', 'completed')
                                  ->count(),
        ];

        $recentTasks = $user->tasks()
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get();

        $upcomingTasks = $user->tasks()
                              ->whereNotNull('due_date')
                              ->where('due_date', '>=', now())
                              ->where('status', '!=', 'completed')
                              ->orderBy('due_date')
                              ->limit(5)
                              ->get();

        $highPriorityTasks = $user->tasks()
                                  ->where('priority', 'high')
                                  ->where('status', '!=', 'completed')
                                  ->orderBy('due_date')
                                  ->limit(5)
                                  ->get();

        return view('dashboard', compact('stats', 'recentTasks', 'upcomingTasks', 'highPriorityTasks'));
    }
}
