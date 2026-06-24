<div class="task-row {{ $task->isCompleted() ? 'task-done' : '' }} {{ $task->isOverdue() ? 'task-overdue' : '' }}">
    <div class="task-row-left">
        <form action="{{ route('tasks.toggle', $task) }}" method="POST" style="display:inline">
            @csrf @method('PATCH')
            <button type="submit" class="toggle-btn" title="Toggle complete">
                <i class="fas {{ $task->isCompleted() ? 'fa-check-circle' : 'fa-circle' }}"></i>
            </button>
        </form>
        <div class="task-row-info">
            <a href="{{ route('tasks.show', $task) }}" class="task-row-title">{{ $task->title }}</a>
            <div class="task-row-meta">
                <span class="badge {{ $task->priorityBadgeClass() }}">{{ ucfirst($task->priority) }}</span>
                <span class="badge {{ $task->statusBadgeClass() }}">{{ str_replace('_', ' ', ucfirst($task->status)) }}</span>
                @if(isset($showDue) && $task->due_date)
                    <span class="due-date {{ $task->isOverdue() ? 'overdue' : '' }}">
                        <i class="fas fa-calendar"></i> {{ $task->due_date->format('d M') }}
                    </span>
                @endif
            </div>
        </div>
    </div>
    <a href="{{ route('tasks.edit', $task) }}" class="btn-icon" title="Edit">
        <i class="fas fa-pencil-alt"></i>
    </a>
</div>
