@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')

    <!-- Page heading -->
    <h2>Edit Project</h2>

    <!-- Form for updating an existing project -->
    <form method="POST" action="/projects/{{ $project->pid }}">

        @csrf
        @method('PUT')

        <!-- Project title -->
        <label for="title">Project title:</label>

        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $project->title) }}"
            required
        >

        <br><br>


        <!-- Project start date -->
        <label for="start_date">Start date:</label>

        <input
            type="date"
            id="start_date"
            name="start_date"
            value="{{ old('start_date', $project->start_date) }}"
            required
        >

        <br><br>


        <!-- Project end date -->
        <label for="end_date">End date:</label>

        <input
            type="date"
            id="end_date"
            name="end_date"
            value="{{ old('end_date', $project->end_date) }}"
        >

        <br>


        <!-- Allow the user to indicate that the end date is unknown -->
        <label>
            <input
                type="checkbox"
                id="end_date_unknown"
                name="end_date_unknown"
                value="1"
                {{ old('end_date_unknown', $project->end_date === null) ? 'checked' : '' }}
            >

            End date is currently unknown
        </label>

        <br><br>


        <!-- Short project description -->
        <label for="short_description">
            Short description:
        </label>

        <textarea
            id="short_description"
            name="short_description"
            required
        >{{ old('short_description', $project->short_description) }}</textarea>

        <br><br>


        <!-- Select the project phase -->
        <label for="phase">Phase:</label>

        <select
            id="phase"
            name="phase"
            required
        >

            <option value="design"
                {{ old('phase', $project->phase) == 'design' ? 'selected' : '' }}>
                Design
            </option>

            <option value="development"
                {{ old('phase', $project->phase) == 'development' ? 'selected' : '' }}>
                Development
            </option>

            <option value="testing"
                {{ old('phase', $project->phase) == 'testing' ? 'selected' : '' }}>
                Testing
            </option>

            <option value="deployment"
                {{ old('phase', $project->phase) == 'deployment' ? 'selected' : '' }}>
                Deployment
            </option>

            <option value="complete"
                {{ old('phase', $project->phase) == 'complete' ? 'selected' : '' }}>
                Complete
            </option>

        </select>

        <br><br>


        <!-- Submit the updated project -->
        <button type="submit">
            Update Project
        </button>

    </form>


    <!-- Return to the project list -->
    <p>
        <a href="{{ url('/projects') }}">
            Back to projects
        </a>
    </p>


    <!-- JavaScript controls the end-date checkbox -->
    <script>

        const endDate = document.getElementById('end_date');

        const endDateUnknown =
            document.getElementById('end_date_unknown');


        // Enable or disable the end-date field
        // depending on whether the checkbox is selected.
        function updateEndDateField()
        {
            if (endDateUnknown.checked) {

                endDate.value = '';
                endDate.disabled = true;

            } else {

                endDate.disabled = false;

            }
        }


        // Run the function whenever the checkbox changes.
        endDateUnknown.addEventListener(
            'change',
            updateEndDateField
        );


        // Set the correct state when the page first loads.
        updateEndDateField();

    </script>

@endsection