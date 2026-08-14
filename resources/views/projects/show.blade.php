@extends('layouts.app')

@section('title', $project->title)

@section('content')

    <!-- Display the project title -->
    <h2>{{ $project->title }}</h2>

    <div class="project-card">

        <!-- Project start date -->
        <p>
            <strong>Start date:</strong>
            {{ $project->start_date }}
        </p>


        <!-- Display the end date, or indicate that it is unknown -->
        <p>
            <strong>End date:</strong>

            @if ($project->end_date)
                {{ $project->end_date }}
            @else
                End date unknown
            @endif

        </p>


        <!-- Project description -->
        <p>
            <strong>Description:</strong>
            {{ $project->short_description }}
        </p>


        <!-- Current project phase -->
        <p>
            <strong>Phase:</strong>
            {{ $project->phase }}
        </p>


        <!-- Email address of the user who owns the project -->
        <p>
            <strong>Contact email:</strong>
            {{ $project->user->email }}
        </p>


        <!-- Only the owner can edit their project -->
        @if (auth()->check() && $project->uid === auth()->id())

            <p>
                <a href="{{ url('/projects/' . $project->pid . '/edit') }}">
                    Edit project
                </a>
            </p>

        @endif

    </div>


    <!-- Return to the list of all projects -->
    <a href="{{ url('/projects') }}">
        Back to projects
    </a>

@endsection