@extends('layouts.app')
@section('title', 'Welcome')

@section('content')
<div class="hero">
    <div class="hero-content">
        <div class="hero-badge">CSE 471 · Group Project</div>
        <h1 class="hero-title">Organise your work.<br><em>Ship it done.</em></h1>
        <p class="hero-sub">TaskFlow helps you track tasks, set priorities, and hit deadlines — all in one beautifully simple place.</p>
        <div class="hero-cta">
            <a href="{{ route('register') }}" class="btn-hero-primary">Get Started Free</a>
            <a href="{{ route('login') }}" class="btn-hero-ghost">Sign In</a>
        </div>
    </div>
    <div class="hero-visual">
        <div class="card-float card-1">
            <span class="dot dot-high"></span>
            <span>Fix login bug</span>
            <span class="badge-sm completed">Done</span>
        </div>
        <div class="card-float card-2">
            <span class="dot dot-medium"></span>
            <span>Update README</span>
            <span class="badge-sm progress">In Progress</span>
        </div>
        <div class="card-float card-3">
            <span class="dot dot-low"></span>
            <span>Write test cases</span>
            <span class="badge-sm pending">Pending</span>
        </div>
    </div>
</div>

<section class="features">
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">🎯</div>
            <h3>Priority Levels</h3>
            <p>Mark tasks as Low, Medium, or High priority so you always know what to tackle first.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🔍</div>
            <h3>Smart Filters</h3>
            <p>Filter by status, priority, or category and find exactly what you need instantly.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🔒</div>
            <h3>Secure & Private</h3>
            <p>Your tasks belong only to you. Hashed passwords, CSRF protection, and SQL-injection prevention built in.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📅</div>
            <h3>Due Dates & Overdue Alerts</h3>
            <p>Never miss a deadline again — overdue tasks are highlighted automatically on your dashboard.</p>
        </div>
    </div>
</section>
@endsection
