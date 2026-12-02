@extends('layouts.app')

@section('title', 'Weekleaf')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Nairobi</p>
        <h1>Weekleaf</h1>
        <p>Weekleaf places personal work on a named day and a time of day, not a shared team board.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Plan</a>
        </div>
        <ul><li><strong>Task</strong> — stored on each Personal Task Planner record.</li><li><strong>Weekday</strong> — stored on each Personal Task Planner record.</li><li><strong>Daypart</strong> — stored on each Personal Task Planner record.</li><li><strong>Planned</strong> — stored on each Personal Task Planner record.</li><li><strong>Detail</strong> — stored on each Personal Task Planner record.</li></ul>
    </div>
</section>
@endsection
