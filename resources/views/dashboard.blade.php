@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1>Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ explode(' ', auth()->user()->name)[0] }} 👋</h1>
        <p class="page-sub">Here's what's on your plate today.</p>
    </div>
    <a href="{{ route('tasks.create') }}" class="btn-primary">
        <i class="fas fa-plus"></i> New Task
    </a>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card stat-total">
        <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
        <div class="stat-info">
            <span class="stat-value">{{ $stats['total'] }}</span>
            <span class="stat-label">Total Tasks</span>
        </div>
    </div>
    <div class="stat-card stat-pending">
        <div class="stat-icon"><i class="fas fa-clock"></i></div>
        <div class="stat-info">
            <span class="stat-value">{{ $stats['pending'] }}</span>
            <span class="stat-label">Pending</span>
        </div>
    </div>
    <div class="stat-card stat-progress">
        <div class="stat-icon"><i class="fas fa-spinner"></i></div>
        <div class="stat-info">
            <span class="stat-value">{{ $stats['in_progress'] }}</span>
            <span class="stat-label">In Progress</span>
        </div>
    </div>
    <div class="stat-card stat-done">
        <div class="stat-icon"><i class="fas fa-check-double"></i></div>
        <div class="stat-info">
            <span class="stat-value">{{ $stats['completed'] }}</span>
            <span class="stat-label">Completed</span>
        </div>
    </div>
    @if($stats['overdue'] > 0)
    <div class="stat-card stat-overdue">
        <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
        <div class="stat-info">
            <span class="stat-value">{{ $stats['overdue'] }}</span>
            <span class="stat-label">Overdue</span>
        </div>
    </div>
    @endif
</div>

<!-- Progress Bar -->
@if($stats['total'] > 0)
<div class="progress-section">
    <div class="progress-bar-wrap">
        <div class="progress-bar" style="width: {{ round(($stats['completed'] / $stats['total']) * 100) }}%"></div>
    </div>
    <span class="progress-label">{{ round(($stats['completed'] / $stats['total']) * 100) }}% complete</span>
</div>
@endif

<!-- Three columns -->
<div class="dash-grid">
    <!-- Recent Tasks -->
    <div class="dash-section">
        <div class="section-header">
            <h2>Recent Tasks</h2>
            <a href="{{ route('tasks.index') }}">View all →</a>
        </div>
        @forelse($recentTasks as $task)
            @include('partials.task-row', ['task' => $task])
        @empty
            <p class="empty-hint">No tasks yet. <a href="{{ route('tasks.create') }}">Create one!</a></p>
        @endforelse
    </div>

    <!-- Upcoming Deadlines -->
    <div class="dash-section">
        <div class="section-header">
            <h2><i class="fas fa-calendar-alt"></i> Upcoming Deadlines</h2>
        </div>
        @forelse($upcomingTasks as $task)
            @include('partials.task-row', ['task' => $task, 'showDue' => true])
        @empty
            <p class="empty-hint">No upcoming deadlines.</p>
        @endforelse
    </div>

    <!-- High Priority -->
    <div class="dash-section">
        <div class="section-header">
            <h2><i class="fas fa-fire"></i> High Priority</h2>
        </div>
        @forelse($highPriorityTasks as $task)
            @include('partials.task-row', ['task' => $task])
        @empty
            <p class="empty-hint">No high-priority tasks. Nice work!</p>
        @endforelse
    </div>
</div>
@endsection
