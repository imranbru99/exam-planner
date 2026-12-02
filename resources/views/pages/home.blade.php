@extends('layouts.app')

@section('title', 'Examdate')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Auckland</p>
        <h1>Examdate</h1>
        <p>Examdate names an exam, the date, the topics left, and a calm flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Exams</a>
        </div>
        <ul><li><strong>Exam</strong> — stored on each Exam Planner record.</li><li><strong>Date</strong> — stored on each Exam Planner record.</li><li><strong>Topics left</strong> — stored on each Exam Planner record.</li><li><strong>Plan feels calm</strong> — stored on each Exam Planner record.</li></ul>
    </div>
</section>
@endsection
