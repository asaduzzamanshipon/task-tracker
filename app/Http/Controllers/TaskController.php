<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // ----------------------------------------------------------------
    // Validation rules (shared)
    // ----------------------------------------------------------------

    private function validationRules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'priority'    => ['required', 'in:low,medium,high'],
            'status'      => ['required', 'in:pending,in_progress,completed'],
            'due_date'    => ['nullable', 'date', 'after_or_equal:today'],
            'category'    => ['required', 'in:personal,work,study,health,other'],
        ];
    }

    // ----------------------------------------------------------------
    // Index – list with search/filter
    // ----------------------------------------------------------------

    public function index(Request $request)
    {
        $query = auth()->user()->tasks()->latest();

        // Search
        if ($search = $request->input('search')) {
            $query->search($search);
        }

        // Filters
        $query->byStatus($request->input('status'))
              ->byPriority($request->input('priority'))
              ->byCategory($request->input('category'));

        // Sorting
        $sortBy  = $request->input('sort_by', 'created_at');
        $sortDir = $request->input('sort_dir', 'desc');
        $allowed = ['created_at', 'due_date', 'priority', 'title', 'status'];
        if (in_array($sortBy, $allowed)) {
            $query->orderBy($sortBy, $sortDir === 'asc' ? 'asc' : 'desc');
        }

        $tasks = $query->paginate(10)->withQueryString();

        return view('tasks.index', compact('tasks'));
    }

    // ----------------------------------------------------------------
    // Create
    // ----------------------------------------------------------------

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules());
        $validated['user_id'] = auth()->id();

        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    // ----------------------------------------------------------------
    // Show
    // ----------------------------------------------------------------

    public function show(Task $task)
    {
        $this->authorize('view', $task);
        return view('tasks.show', compact('task'));
    }

    // ----------------------------------------------------------------
    // Edit / Update
    // ----------------------------------------------------------------

    public function edit(Task $task)
    {
        $this->authorize('update', $task);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        // For update, relax due_date rule so past dates already saved don't break editing
        $rules              = $this->validationRules();
        $rules['due_date']  = ['nullable', 'date'];

        $validated = $request->validate($rules);
        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }

    // ----------------------------------------------------------------
    // Delete
    // ----------------------------------------------------------------

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }

    // ----------------------------------------------------------------
    // Toggle status (quick action)
    // ----------------------------------------------------------------

    public function toggle(Task $task)
    {
        $this->authorize('update', $task);

        $task->status = $task->status === 'completed' ? 'pending' : 'completed';
        $task->save();

        return back()->with('success', 'Task status updated!');
    }

    // ----------------------------------------------------------------
    // AJAX Search (returns JSON)
    // ----------------------------------------------------------------

    public function search(Request $request)
    {
        $term = $request->input('q', '');

        $tasks = auth()->user()
                       ->tasks()
                       ->search($term)
                       ->limit(10)
                       ->get(['id', 'title', 'status', 'priority']);

        return response()->json($tasks);
    }
}
