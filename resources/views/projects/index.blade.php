@extends('layouts.app')

@section('title', 'All Projects')

@section('content')

    <h2>All Projects</h2>

    <!-- Search projects by title or start date -->
    <form method="GET" action="{{ route('projects.index') }}">

        <label for="search">
            Search by title or start date:
        </label>

        <input
            type="text"
            id="search"
            name="search"
            placeholder="Enter a title or date"
            value="{{ $search ?? '' }}"
        >

        <button type="submit">Search</button>

        <a href="{{ route('projects.index') }}">Clear</a>

    </form>


    <!-- Display projects if any exist -->
    @if ($projects->count() > 0)

        @foreach ($projects as $project)

            <div class="project-card">

                <!-- Project title -->
                <h3>{{ $project->title }}</h3>

                <!-- Project start date -->
                <p>
                    <strong>Start date:</strong>
                    {{ $project->start_date }}
                </p>

                <!-- Short project description -->
                <p>
                    {{ $project->short_description }}
                </p>

                <!-- Link to the project details page -->
                <a href="{{ url('/projects/' . $project->pid) }}">
                    View project
                </a>

                <!-- Only the owner can edit their project -->
                @if (auth()->check() && $project->uid === auth()->id())

                    |

                    <a href="{{ url('/projects/' . $project->pid . '/edit') }}">
                        Edit project
                    </a>

                @endif

            </div>

        @endforeach

    @else

        <!-- Message shown when no projects match the search -->
        <p>No projects available.</p>

    @endif

@endsection