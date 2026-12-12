<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Http\Requests\StoreExperienceRequest;
use App\Http\Requests\UpdateExperienceRequest;
use Inertia\Inertia;

class ExperienceController extends Controller
{
    // READ
    public function index()
    {
        return Inertia::render('admin/Experience', [
            'experiences' => Experience::orderBy('id')->get(),
        ]);
    }

    // CREATE
    public function store(StoreExperienceRequest $request)
    {
        Experience::create($request->validated());

        return back()->with(
            'success',
            'Experience added successfully.'
        );
    }

    // UPDATE
    public function update(
        UpdateExperienceRequest $request,
        Experience $experience
    ) {
        $experience->update($request->validated());

        return back()->with(
            'success',
            'Experience updated successfully.'
        );
    }

    // DELETE
    public function destroy(Experience $experience)
    {
        $experience->delete();

        return back()->with(
            'success',
            'Experience deleted successfully.'
        );
    }
}