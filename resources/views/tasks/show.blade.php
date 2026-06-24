@extends('layouts.app')
@section('title', $task->title)

@section('content')
<div class="form-page">
    <div class="form-header">
        <a href="{{ route('tasks.index') }}" class="back-link"><i class="fas fa-arrow-left"></i> Back to Tasks</a>
        <div style="display:flex;align-items:center;gap:1rem">
            <h1>{{ $task->title }}</h1>
            @if($task->isOverdue())
                <span class="badge badge-high">Overdue</span>
            @endif
        </div>
    </div>

    <div class="form-card">
        <!-- Badges row -->
        <div class="detail-badges">
            <span class="badge {{ $task->priorityBadgeClass() }}">
                <i class="fas fa-flag"></i> {{ ucfirst($task->priority) }} Priority
            </span>
            <span class="badge {{ $task->statusBadgeClass() }}">
                <i class="fas fa-dot-circle"></i> {{ str_replace('_', ' ', ucfirst($task->status)) }}
            </span>
            <span class="badge badge-category">
                <i class="fas fa-tag"></i> {{ ucfirst($task->category) }}
            </span>
        </div>

        @if($task->description)
        <div class="detail-description">
            <h3>Description</h3>
            <p>{{ $task->description }}</p>
        </div>
        @endif

        <!-- Meta info -->
        <div class="detail-meta">
            @if($task->due_date)
            <div class="meta-row {{ $task->isOverdue() ? 'overdue' : '' }}">
                <i class="fas fa-calendar-alt"></i>
                <span>Due: <strong>{{ $task->due_date->format('d F Y') }}</strong>
                    @if($task->isOverdue()) — <em>Overdue by {{ $task->due_date->diffForHumans() }}</em> @endif
                </span>
            </div>
            @endif
            <div class="meta-row">
                <i class="fas fa-clock"></i>
                <span>Created: {{ $task->created_at->format('d F Y, g:i A') }}</span>
            </div>
            <div class="meta-row">
                <i class="fas fa-edit"></i>
                <span>Last updated: {{ $task->updated_at->diffForHumans() }}</span>
            </div>
        </div>

        <!-- Actions -->
        <div class="form-actions">
            <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                  onsubmit="return confirm('Delete this task permanently?')" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn-danger"><i class="fas fa-trash"></i> Delete</button>
            </form>
            <div style="display:flex;gap:0.75rem">
                <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-ghost">
                        <i class="fas {{ $task->isCompleted() ? 'fa-undo' : 'fa-check' }}"></i>
                        {{ $task->isCompleted() ? 'Mark Pending' : 'Mark Complete' }}
                    </button>
                </form>
                <a href="{{ route('tasks.edit', $task) }}" class="btn-primary">
                    <i class="fas fa-pencil-alt"></i> Edit
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
