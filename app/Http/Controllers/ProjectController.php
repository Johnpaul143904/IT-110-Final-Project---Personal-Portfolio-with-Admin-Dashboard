<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    //Display all projects in the admin dashboard
    public function index(): Response{
        return Inertia::render('projects/Index', [
            'projects' => Project::latest()->get(),
        ]);
    }

    //add a new project 
    public function store(StoreProjectRequest $request):RedirectResponse{
        Project::create($request->validated());

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project created successfully.');
    }

    //update an existing project
    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse{
        
        $project->update($request->validated());

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project updated successfully.');
    }

    //delete a project
    public function destroy(Project $project): RedirectResponse{
        
        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }

}
