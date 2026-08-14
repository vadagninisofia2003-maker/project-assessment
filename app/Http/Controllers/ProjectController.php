<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    /**
     * Display all projects.
     *
     * Public users can view all projects.
     * Projects can also be searched by title or start date.
     */
    public function index(Request $request)
    {
        // Get the search value entered by the user.
        $search = $request->input('search');

        // Start a query for all projects.
        $query = Project::query();

        // If the user entered a search term,
        // search for it in the project title or start date.
        if ($search) {
            $query->where('title', 'like', '%' . $search . '%')
                ->orWhere('start_date', $search);
        }

        // Execute the query and retrieve the projects.
        $projects = $query->get();

        // Send the projects and search term to the projects view.
        return view('projects.index', compact('projects', 'search'));
    }


    /**
     * Display the details of one project.
     *
     * The project ID is taken from the URL.
     */
    public function show($pid)
    {
        // Find the project using its primary key.
        // If it does not exist, Laravel automatically returns a 404.
        $project = Project::findOrFail($pid);

        // Display the project details page.
        return view('projects.show', compact('project'));
    }


    /**
     * Display the form for creating a new project.
     *
     * Access to this page is protected by the auth middleware
     * in routes/web.php.
     */
    public function create()
    {
        return view('projects.create');
    }


    /**
     * Store a new project in the database.
     */
    public function store(Request $request)
    {
        // Validate all project information submitted by the user.
        $validated = $request->validate([
            'title' => 'required|string|max:30',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'short_description' => 'required|string|max:255',
            'phase' => 'required|in:design,development,testing,deployment,complete',
        ]);

        // If the user selected "End date is currently unknown",
        // store NULL instead of an end date.
        if ($request->boolean('end_date_unknown')) {
            $validated['end_date'] = null;
        }

        // Assign the project to the currently logged-in user.
        // The user does not choose the UID themselves.
        $validated['uid'] = auth()->id();

        // Create the project in the database.
        Project::create($validated);

        // Return to the project list with a success message.
        return redirect('/projects')->with(
            'success',
            'Project created successfully.'
        );
    }


    /**
     * Display the edit form for a project.
     */
    public function edit($pid)
    {
        // Find the project or return a 404 if it does not exist.
        $project = Project::findOrFail($pid);

        // Make sure the logged-in user owns this project.
        // Users must not be able to edit somebody else's project.
        if ($project->uid !== auth()->id()) {
            abort(403);
        }

        // Display the edit form.
        return view('projects.edit', compact('project'));
    }


    /**
     * Update an existing project.
     */
    public function update(Request $request, $pid)
    {
        // Find the project that the user wants to update.
        $project = Project::findOrFail($pid);

        // Check that the logged-in user owns the project.
        // This prevents users from modifying other users' projects.
        if ($project->uid !== auth()->id()) {
            abort(403);
        }

        // Validate the updated project information.
        $validated = $request->validate([
            'title' => 'required|string|max:30',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'short_description' => 'required|string|max:255',
            'phase' => 'required|in:design,development,testing,deployment,complete',
        ]);

        // If the user selected "End date is currently unknown",
        // remove the existing end date.
        if ($request->boolean('end_date_unknown')) {
            $validated['end_date'] = null;
        }

        // Update the project with the validated information.
        // The UID is not included, so the owner cannot be changed.
        $project->update($validated);

        // Return to the project list with a success message.
        return redirect('/projects')->with(
            'success',
            'Project updated successfully.'
        );
    }
}