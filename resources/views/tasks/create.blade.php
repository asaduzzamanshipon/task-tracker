@extends('layouts.app')
@section('title', 'New Task')

@section('content')
<div class="form-page">
    <div class="form-header">
        <a href="{{ route('tasks.index') }}" class="back-link"><i class="fas fa-arrow-left"></i> Back to Tasks</a>
        <h1>Create New Task</h1>
    </div>

    <div class="form-card">
        <form action="{{ route('tasks.store') }}" method="POST" novalidate>
            @csrf
            @include('partials.task-form')
            <div class="form-actions">
                <a href="{{ route('tasks.index') }}" class="btn-ghost">Cancel</a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-plus"></i> Create Task
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
