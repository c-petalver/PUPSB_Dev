@extends('layouts.app')

@section('title', 'University Page') 

@section('content')
<div class="container">
    <h1>Welcome to the University Page</h1>
    <p>This page contains information about the university.</p>

   
    <div class="card">
        <h2>University Overview</h2>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur sit amet eros vitae tortor euismod vulputate.</p>
    </div>

    <div class="card">
        <h2>Departments</h2>
        <ul>
            <li>Department of Computer Science</li>
            <li>Department of Engineering</li>
            <li>Department of Business Administration</li>
        </ul>
    </div>
</div>
@endsection
