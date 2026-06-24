@extends('layouts.app')
@section('title', 'Edit Task')

@section('content')
<div class="form-page">
    <div class="form-header">
        <a href="{{ route('tasks.show', $task) }}" class="back-link"><i class="fas fa-arrow-left"></i> Back to Task</a>
        <h1>Edit Task</h1>
    </div>

    <div class="form-card">
        <form action="{{ route('tasks.update', $task) }}" method="POST" novalidate>
            @csrf @method('PUT')
            @include('partials.task-form', ['task' => $task])
            <div class="form-actions">
                <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this task?')" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-danger">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
                <div style="display:flex;gap:0.75rem">
                    <a href="{{ route('tasks.show', $task) }}" class="btn-ghost">Cancel</a>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
