<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function index()
    {
        return Inertia::render('projects/Index', [
            'projects' => Project::latest()->get(),
        ]);
    }

    public function store(StoreProjectRequest $request)
    {
        $data = $request->validated();

        $path = $request->file('image')
            ->store('projects', 'public');

        $data['image'] = '/storage/' . $path;

        Project::create($data);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project added successfully.');
    }

    public function update(
        UpdateProjectRequest $request,
        Project $project
    ) {
        $data = $request->validated();

        $oldImage = $project->image;

        unset($data['image']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')
                ->store('projects', 'public');

            $data['image'] = '/storage/' . $path;
        }

        $project->update($data);

        if ($request->hasFile('image')) {
            $this->deleteUploadedImage($oldImage);
        }

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $image = $project->image;

        $project->delete();

        $this->deleteUploadedImage($image);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    private function deleteUploadedImage(?string $image): void
    {
        if ($image && str_starts_with($image, '/storage/projects/')) {
            $path = substr($image, strlen('/storage/'));

            Storage::disk('public')->delete($path);
        }
    }
}