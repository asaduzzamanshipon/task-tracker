@extends('layouts.app')
@section('title', 'My Tasks')

@section('content')
<div class="page-header">
    <div>
        <h1>My Tasks</h1>
        <p class="page-sub">{{ $tasks->total() }} task{{ $tasks->total() !== 1 ? 's' : '' }} found</p>
    </div>
    <a href="{{ route('tasks.create') }}" class="btn-primary">
        <i class="fas fa-plus"></i> New Task
    </a>
</div>

<!-- Search & Filter Bar -->
<form action="{{ route('tasks.index') }}" method="GET" class="filter-bar" id="filterForm">
    <div class="search-wrap">
        <i class="fas fa-search search-icon"></i>
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search tasks…" class="search-input" id="searchInput">
        @if(request('search'))
            <a href="{{ route('tasks.index', request()->except('search', 'page')) }}" class="clear-search">×</a>
        @endif
    </div>

    <select name="status" onchange="document.getElementById('filterForm').submit()">
        <option value="">All Statuses</option>
        @foreach(['pending','in_progress','completed'] as $s)
            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                {{ str_replace('_', ' ', ucwords($s)) }}
            </option>
        @endforeach
    </select>

    <select name="priority" onchange="document.getElementById('filterForm').submit()">
        <option value="">All Priorities</option>
        @foreach(['low','medium','high'] as $p)
            <option value="{{ $p }}" {{ request('priority') === $p ? 'selected' : '' }}>
                {{ ucfirst($p) }}
            </option>
        @endforeach
    </select>

    <select name="category" onchange="document.getElementById('filterForm').submit()">
        <option value="">All Categories</option>
        @foreach(['personal','work','study','health','other'] as $c)
            <option value="{{ $c }}" {{ request('category') === $c ? 'selected' : '' }}>
                {{ ucfirst($c) }}
            </option>
        @endforeach
    </select>

    <select name="sort_by" onchange="document.getElementById('filterForm').submit()">
        <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>Newest</option>
        <option value="due_date"   {{ request('sort_by') === 'due_date'   ? 'selected' : '' }}>Due Date</option>
        <option value="priority"   {{ request('sort_by') === 'priority'   ? 'selected' : '' }}>Priority</option>
        <option value="title"      {{ request('sort_by') === 'title'      ? 'selected' : '' }}>Title A–Z</option>
    </select>

    @if(request()->hasAny(['search','status','priority','category']))
        <a href="{{ route('tasks.index') }}" class="btn-ghost-sm">Clear Filters</a>
    @endif
</form>

<!-- Task List -->
<div class="task-list">
    @forelse($tasks as $task)
    <div class="task-card {{ $task->isCompleted() ? 'task-done' : '' }} {{ $task->isOverdue() ? 'task-overdue-card' : '' }}">
        <div class="task-card-left">
            <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="toggle-btn-lg" title="Toggle complete">
                    <i class="fas {{ $task->isCompleted() ? 'fa-check-circle' : 'fa-circle' }}"></i>
                </button>
            </form>
            <div class="task-card-body">
                <a href="{{ route('tasks.show', $task) }}" class="task-card-title">{{ $task->title }}</a>
                @if($task->description)
                    <p class="task-card-desc">{{ Str::limit($task->description, 80) }}</p>
                @endif
                <div class="task-card-meta">
                    <span class="badge {{ $task->priorityBadgeClass() }}">{{ ucfirst($task->priority) }}</span>
                    <span class="badge {{ $task->statusBadgeClass() }}">{{ str_replace('_', ' ', ucfirst($task->status)) }}</span>
                    <span class="badge badge-category">{{ ucfirst($task->category) }}</span>
                    @if($task->due_date)
                        <span class="due-date {{ $task->isOverdue() ? 'overdue' : '' }}">
                            <i class="fas fa-calendar-alt"></i>
                            {{ $task->due_date->format('d M Y') }}
                            @if($task->isOverdue()) <strong>(Overdue)</strong> @endif
                        </span>
                    @endif
                </div>
            </div>
        </div>
        <div class="task-card-actions">
            <a href="{{ route('tasks.show', $task) }}" class="btn-icon" title="View"><i class="fas fa-eye"></i></a>
            <a href="{{ route('tasks.edit', $task) }}" class="btn-icon" title="Edit"><i class="fas fa-pencil-alt"></i></a>
            <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-icon btn-delete" title="Delete"><i class="fas fa-trash"></i></button>
            </form>
        </div>
    </div>
    @empty
    <div class="empty-state">
        <div class="empty-icon">📋</div>
        <h3>No tasks found</h3>
        <p>{{ request()->hasAny(['search','status','priority','category']) ? 'Try adjusting your filters.' : 'Create your first task to get started!' }}</p>
        <a href="{{ route('tasks.create') }}" class="btn-primary">Create Task</a>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($tasks->hasPages())
<div class="pagination-wrap">
    {{ $tasks->links('partials.pagination') }}
</div>
@endif
@endsection

@push('scripts')
<script>
// Live search debounce
let timer;
document.getElementById('searchInput')?.addEventListener('input', function () {
    clearTimeout(timer);
    timer = setTimeout(() => document.getElementById('filterForm').submit(), 500);
});
</script>
@endpush
